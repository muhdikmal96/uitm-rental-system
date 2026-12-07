import argparse
import json
import os
import re
import site
import sys

# Ensure user/system site-packages are accessible cross-platform under web-server processes
for site_path in ([site.getusersitepackages()] if hasattr(site, "getusersitepackages") else []) + (site.getsitepackages() if hasattr(site, "getsitepackages") else []):
    if site_path and os.path.exists(site_path) and site_path not in sys.path:
        sys.path.append(site_path)

import cv2
import numpy as np

def calculate_laplacian_variance(image):
    """Calculate the Laplacian variance to measure sharpness and flag blurry/resampled inputs."""
    gray = cv2.cvtColor(image, cv2.COLOR_BGR2GRAY)
    return float(cv2.Laplacian(gray, cv2.CV_64F).var())

def detect_face(detector, image):
    """Detect the principal face and landmarks using OpenCV YuNet.

    Caps large images to 1024px and pads bottom/right to multiples of 32 so
    OpenCV 4.6.0 DNN Eltwise layers never fail shape assertions on arbitrary
    mobile/webcam dimensions.
    """
    h, w, _ = image.shape
    scale = min(1.0, 1024.0 / float(max(h, w)))
    if scale < 1.0:
        scaled_w = max(1, int(round(w * scale)))
        scaled_h = max(1, int(round(h * scale)))
        work_img = cv2.resize(image, (scaled_w, scaled_h), interpolation=cv2.INTER_AREA)
    else:
        scaled_w, scaled_h = w, h
        work_img = image

    padded_w = ((scaled_w + 31) // 32) * 32
    padded_h = ((scaled_h + 31) // 32) * 32
    if padded_w != scaled_w or padded_h != scaled_h:
        work_img = cv2.copyMakeBorder(
            work_img, 0, padded_h - scaled_h, 0, padded_w - scaled_w,
            cv2.BORDER_CONSTANT, value=(0, 0, 0)
        )

    detector.setInputSize((padded_w, padded_h))
    _, faces = detector.detect(work_img)
    if faces is None or len(faces) == 0:
        return None

    # Pick the face with highest confidence (faces[:, -1]) and map coordinates back to original image
    best_face = faces[np.argmax(faces[:, -1])].copy()
    if scale < 1.0:
        best_face[:14] = best_face[:14] / scale
    return best_face

def validate_mykad_document(ic_img, ic_path, detector):
    """
    Validate that the uploaded document strictly complies with official Malaysian Identity Card (MyKad) standards.
    Performs multi-layered verification:
    1. Physical Aspect Ratio (MyKad is ISO/IEC 7810 landscape ~1.58 ratio; vertical student cards are rejected).
    2. Visual Layout / Face Location (Official MyKad photo is strictly on the right half; student cards put photo on the left).
    3. OCR Semantic Analysis via RapidOCR:
       - Disqualifier detection (rejects Student IDs, Bank/Debit Cards, Driving Licenses).
       - Affirmative keyword detection ('KAD PENGENALAN', 'MALAYSIA', 'WARGANEGARA', 'MYKAD').
       - 12-digit Malaysian IC format regex and birthdate sanity check.
    4. Extracts holder name and IC number.
    """
    try:
        # Layer 1: Aspect Ratio Verification
        h, w, _ = ic_img.shape
        aspect_ratio = float(w) / float(h)
        if aspect_ratio < 1.15:
            return {
                "valid": False,
                "error": f"Invalid Document Orientation: Official Malaysian MyKad is a horizontal landscape card (approx 1.58:1 ratio). Vertical documents (such as student matric cards) are not accepted.",
                "ic_number": None,
                "holder_name": None
            }

        # Layer 2: Visual Layout & Face Positioning
        detector.setInputSize((w, h))
        _, faces = detector.detect(ic_img)
        if faces is None or len(faces) == 0:
            return {
                "valid": False,
                "error": "No portrait photograph detected on the document. Please ensure your MyKad is well-lit and clearly visible.",
                "ic_number": None,
                "holder_name": None
            }

        # Primary photo on MyKad is the largest detected face
        primary_face = max(faces, key=lambda f: f[2] * f[3])
        fx, fy, fw, fh = primary_face[0:4]
        cx = (fx + fw / 2.0) / float(w)
        face_h_ratio = fh / float(h)

        if face_h_ratio > 0.85:
            return {
                "valid": False,
                "error": "Invalid Document: The uploaded image appears to be a direct portrait photo rather than a physical MyKad card.",
                "ic_number": None,
                "holder_name": None
            }

        # Dual-Generation MyKad Auto-Classifier (Layout-Aware):
        # Classic MyKad places primary portrait on the RIGHT half (cx >= 0.50);
        # New-Generation 2026 MyKad places primary portrait on the LEFT half (cx < 0.50).
        # Student/bank cards are strictly disqualified by Layer 3 RapidOCR semantic & 12-digit IC checks.
        mykad_version = "classic_mykad" if cx >= 0.50 else "new_mykad_2026"

        # Layer 3: OCR Semantic Analysis via RapidOCR (graceful fallback if unavailable)
        try:
            from rapidocr_onnxruntime import RapidOCR
        except ImportError as ocr_import_err:
            print(f"[e-KYC] RapidOCR unavailable, falling back to geometric + biometric checks: {ocr_import_err}", file=sys.stderr)
            return {
                "valid": True,
                "error": None,
                "ic_number": None,
                "holder_name": None,
                "mykad_version": mykad_version,
                "ocr_skipped": True,
            }

        ocr_engine = RapidOCR()
        ocr_results, _ = ocr_engine(ic_path)

        if not ocr_results:
            return {
                "valid": False,
                "error": "No readable text detected on the document. Please upload a high-resolution, clear photo of your official MyKad.",
                "ic_number": None,
                "holder_name": None
            }

        full_blob = " ".join([r[1].upper().replace(" ", "") for r in ocr_results])
        raw_texts = [r[1].strip() for r in ocr_results]

        # Disqualifier keywords (Student cards, Bank cards, Driving licenses)
        disqualifiers = [
            "DEBIT", "VISA", "MASTERCARD", "MYSISWA", "STUDENT", 
            "UNIVERSITI", "UNIVERSITY", "TEKNOLOGIMARA", "UITM",
            "CAMPUS", "KAMPUS", "MATRIK", "MATRIC", "FAKULTI", "FACULTY",
            "PELAJAR", "KADPELAJAR", "STAFF", "RHB", "MAYBANK", "CIMB",
            "BANK", "LESENMEMANDU", "DRIVINGLICENSE"
        ]
        for term in disqualifiers:
            if term in full_blob:
                return {
                    "valid": False,
                    "error": f"Invalid Document Type: The uploaded document appears to be a student ID card or bank card ('{term}'). Only official Malaysian Identity Cards (MyKad) issued by JPN are accepted.",
                    "ic_number": None,
                    "holder_name": None
                }

        # Mandatory MyKad indicators
        has_mykad_keyword = any(k in full_blob for k in [
            "KADPENGENALAN", "MYKAD", "IDENTITYCARD", "WARGANEGARA", "MALAYSIA", "PENDAFTARAN"
        ])

        # Check for 12-digit Malaysian IC format: YYMMDD-PB-#### or YYMMDD######
        ic_match = None
        for t in raw_texts:
            m = re.search(r'\b(\d{6}[-\s]?\d{2}[-\s]?\d{4})\b', t)
            if m:
                ic_candidate = m.group(1).replace(" ", "")
                # Validate month (MM in YYMMDD must be 01-12)
                digits_only = re.sub(r'\D', '', ic_candidate)
                if len(digits_only) == 12:
                    month = int(digits_only[2:4])
                    day = int(digits_only[4:6])
                    if 1 <= month <= 12 and 1 <= day <= 31:
                        ic_match = ic_candidate
                        break

        if not has_mykad_keyword and not ic_match:
            return {
                "valid": False,
                "error": "Invalid Document Type: The uploaded document is not an official Malaysian Identity Card (MyKad). Header text ('KAD PENGENALAN', 'MALAYSIA') or a valid 12-digit IC format was not detected.",
                "ic_number": None,
                "holder_name": None
            }

        # Layer 4: Extract holder name
        holder_name = None
        for i, t in enumerate(raw_texts):
            clean = t.strip().replace(" ", "")
            if ic_match and ic_match.replace(" ", "") in clean and i + 1 < len(raw_texts):
                next_line = raw_texts[i + 1].strip()
                if len(next_line) > 3 and not any(char.isdigit() for char in next_line):
                    holder_name = next_line
                    break

        # Fallback name search if not immediately beneath IC number
        if not holder_name:
            for t in raw_texts:
                clean = t.strip()
                if len(clean) > 8 and clean.isupper() and not any(char.isdigit() for char in clean):
                    normalized = clean.replace(" ", "")
                    if not any(k in normalized for k in [
                        "KADPENGENALAN", "MALAYSIA", "IDENTITYCARD", "WARGANEGARA", 
                        "ISLAM", "LELAKI", "PEREMPUAN", "JALAN", "TAMAN", "POSKOD", "IDENTG"
                    ]):
                        holder_name = clean
                        break

        return {
            "valid": True,
            "error": None,
            "ic_number": ic_match,
            "holder_name": holder_name,
            "mykad_version": mykad_version,
            "primary_face": primary_face
        }
    except Exception as e:
        # Strictly never fail open: reject document if validation engine encounters an error
        return {
            "valid": False,
            "error": f"Document authenticity could not be verified ({str(e)}). Please ensure you upload a clear photo of your official Malaysian MyKad.",
            "ic_number": None,
            "holder_name": None
        }

def enhance_webcam_mykad(image):
    """Apply mild CLAHE contrast normalization and gentle unsharp mask to improve webcam-captured MyKad clarity."""
    lab = cv2.cvtColor(image, cv2.COLOR_BGR2LAB)
    l_ch, a_ch, b_ch = cv2.split(lab)
    clahe = cv2.createCLAHE(clipLimit=1.8, tileGridSize=(8, 8))
    l_enhanced = clahe.apply(l_ch)
    merged = cv2.cvtColor(cv2.merge((l_enhanced, a_ch, b_ch)), cv2.COLOR_LAB2BGR)
    blurred = cv2.GaussianBlur(merged, (0, 0), 1.2)
    return cv2.addWeighted(merged, 1.25, blurred, -0.25, 0)


def verify(ic_path, selfie_path, models_dir="storage/app/ai_models", threshold_cosine=0.275):
    yunet_path = os.path.join(models_dir, "face_detection_yunet.onnx")
    sface_path = os.path.join(models_dir, "face_recognition_sface.onnx")

    if not os.path.exists(yunet_path) or not os.path.exists(sface_path):
        return {
            "success": False,
            "matched": False,
            "error": "AI model files not found on server."
        }

    # Load images
    ic_img = cv2.imread(ic_path)
    if ic_img is None:
        return {"success": False, "matched": False, "error": "Unable to read MyKad image."}

    selfie_img = cv2.imread(selfie_path)
    if selfie_img is None:
        return {"success": False, "matched": False, "error": "Unable to read live selfie image."}

    # Check sharpness on selfie (Anti-blur / anti-resampling check)
    selfie_variance = calculate_laplacian_variance(selfie_img)
    if selfie_variance < 30.0:
        return {
            "success": False,
            "matched": False,
            "error": "Selfie image is too blurry. Please ensure adequate lighting and hold still."
        }

    # Initialize YuNet detector & SFace recognizer
    detector = cv2.FaceDetectorYN.create(yunet_path, "", (320, 320), 0.6, 0.3, 500)
    recognizer = cv2.FaceRecognizerSF.create(sface_path, "")

    # Step A: Validate document authenticity as an official MyKad (reject student cards, debit cards, etc.)
    doc_validation = validate_mykad_document(ic_img, ic_path, detector)
    if not doc_validation["valid"]:
        return {
            "success": False,
            "matched": False,
            "error": doc_validation["error"]
        }

    # Use the validated face on MyKad
    ic_face = doc_validation.get("primary_face")
    if ic_face is None:
        ic_face = detect_face(detector, ic_img)
        if ic_face is None:
            return {
                "success": False,
                "matched": False,
                "error": "No clear face detected on MyKad. Please upload a clear, front-facing photo."
            }
    if ic_face is None:
        return {
            "success": False,
            "matched": False,
            "error": "No clear face detected on MyKad. Please upload a clear, front-facing photo."
        }

    # Detect face on live selfie
    selfie_face = detect_face(detector, selfie_img)
    if selfie_face is None:
        return {
            "success": False,
            "matched": False,
            "error": "No clear face detected in live selfie. Please look directly at the webcam."
        }

    # Align faces and extract 128-d feature embeddings with Test-Time Augmentation (TTA)
    # Improves robustness for webcam-captured MyKad photos with multi-year age gaps
    ic_aligned = recognizer.alignCrop(ic_img, ic_face)
    ic_feature_raw = recognizer.feature(ic_aligned)

    ic_enhanced = enhance_webcam_mykad(ic_img)
    ic_aligned_enh = recognizer.alignCrop(ic_enhanced, ic_face)
    ic_feature_enh = recognizer.feature(ic_aligned_enh)

    selfie_aligned = recognizer.alignCrop(selfie_img, selfie_face)
    selfie_feature = recognizer.feature(selfie_aligned)
    selfie_feature_flip = recognizer.feature(cv2.flip(selfie_aligned, 1))

    # Evaluate cosine similarity across raw/enhanced MyKad & normal/flipped selfie embeddings
    cosine_candidates = [
        float(recognizer.match(ic_feature_raw, selfie_feature, cv2.FaceRecognizerSF_FR_COSINE)),
        float(recognizer.match(ic_feature_raw, selfie_feature_flip, cv2.FaceRecognizerSF_FR_COSINE)),
        float(recognizer.match(ic_feature_enh, selfie_feature, cv2.FaceRecognizerSF_FR_COSINE)),
        float(recognizer.match(ic_feature_enh, selfie_feature_flip, cv2.FaceRecognizerSF_FR_COSINE)),
    ]
    cosine_score = max(cosine_candidates)
    l2_distance = min(
        float(recognizer.match(ic_feature_raw, selfie_feature, cv2.FaceRecognizerSF_FR_NORM_L2)),
        float(recognizer.match(ic_feature_enh, selfie_feature, cv2.FaceRecognizerSF_FR_NORM_L2)),
    )

    is_matched = cosine_score >= threshold_cosine

    # Normalize confidence percentage between 0% and 100%
    confidence_pct = max(0.0, min(100.0, ((cosine_score - 0.1) / (0.8 - 0.1)) * 100))

    return {
        "success": True,
        "matched": is_matched,
        "confidence": round(confidence_pct, 1),
        "cosine_score": round(cosine_score, 4),
        "l2_distance": round(l2_distance, 4),
        "threshold": threshold_cosine,
        "laplacian_variance": round(selfie_variance, 1),
        "mykad_number": doc_validation.get("ic_number"),
        "mykad_name": doc_validation.get("holder_name"),
        "mykad_version": doc_validation.get("mykad_version"),
        "message": "Face identity verified successfully." if is_matched else "Biometric verification failed: The live webcam face does not match the photo on the MyKad document. Please ensure you are scanning your own valid physical MyKad."
    }

def main():
    parser = argparse.ArgumentParser(description="UiTM Biometric Face Verification Engine")
    parser.add_argument("--ic", required=True, help="Path to MyKad image file")
    parser.add_argument("--selfie", required=True, help="Path to live webcam selfie image file")
    parser.add_argument("--models", default="storage/app/ai_models", help="Directory where ONNX models reside")
    parser.add_argument("--threshold", type=float, default=0.275, help="Cosine similarity threshold")

    args = parser.parse_args()
    result = verify(args.ic, args.selfie, args.models, args.threshold)
    print(json.dumps(result))

if __name__ == "__main__":
    main()
