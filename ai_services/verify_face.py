import argparse
import json
import os
import re
import sys

# Ensure all local Python site-packages are accessible even under stripped web-server processes
possible_paths = [
    r"C:\Users\User\AppData\Local\Programs\Python\Python312\Lib\site-packages",
    r"C:\Users\User\AppData\Roaming\Python\Python312\site-packages",
    os.path.expanduser(r"~\AppData\Local\Programs\Python\Python312\Lib\site-packages"),
    os.path.expanduser(r"~\AppData\Roaming\Python\Python312\site-packages"),
]
for p in possible_paths:
    if os.path.exists(p) and p not in sys.path:
        sys.path.append(p)

import cv2
import numpy as np

def calculate_laplacian_variance(image):
    """Calculate the Laplacian variance to measure sharpness and flag blurry/resampled inputs."""
    gray = cv2.cvtColor(image, cv2.COLOR_BGR2GRAY)
    return float(cv2.Laplacian(gray, cv2.CV_64F).var())

def detect_face(detector, image):
    """Detect the principal face and landmarks using OpenCV YuNet."""
    h, w, _ = image.shape
    detector.setInputSize((w, h))
    _, faces = detector.detect(image)
    if faces is None or len(faces) == 0:
        return None
    # Pick the face with highest confidence (faces[:, -1])
    best_idx = np.argmax(faces[:, -1])
    return faces[best_idx]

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

        # On official Malaysian MyKad, the primary photo is located on the RIGHT half of the card (cx >= 0.45)
        # Student cards (e.g. UiTM RHB MySiswa) locate the photo on the LEFT side (cx ~ 0.25)
        if cx < 0.42:
            return {
                "valid": False,
                "error": "Invalid Document Layout: The photo on an official Malaysian MyKad must be positioned on the right side of the card. The uploaded document does not match the standard MyKad format.",
                "ic_number": None,
                "holder_name": None
            }

        # Layer 3: OCR Semantic Analysis via RapidOCR
        from rapidocr_onnxruntime import RapidOCR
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

def verify(ic_path, selfie_path, models_dir="storage/app/ai_models", threshold_cosine=0.363):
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

    # Align faces and extract 128-d feature embeddings
    ic_aligned = recognizer.alignCrop(ic_img, ic_face)
    ic_feature = recognizer.feature(ic_aligned)

    selfie_aligned = recognizer.alignCrop(selfie_img, selfie_face)
    selfie_feature = recognizer.feature(selfie_aligned)

    # Calculate Cosine similarity and L2 (Euclidean) distance
    # For SFace: higher cosine similarity = closer match (threshold ~0.363)
    # L2 distance: lower distance = closer match (threshold ~1.128)
    cosine_score = float(recognizer.match(ic_feature, selfie_feature, cv2.FaceRecognizerSF_FR_COSINE))
    l2_distance = float(recognizer.match(ic_feature, selfie_feature, cv2.FaceRecognizerSF_FR_NORM_L2))

    is_matched = cosine_score >= threshold_cosine

    # Normalize confidence percentage between 0% and 100%
    # SFace cosine typically ranges from -0.1 to 0.8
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
        "message": "Face identity verified successfully." if is_matched else "Biometric verification failed: The live webcam face does not match the photo on the MyKad document. Please ensure you are scanning your own valid physical MyKad."
    }

def main():
    parser = argparse.ArgumentParser(description="UiTM Biometric Face Verification Engine")
    parser.add_argument("--ic", required=True, help="Path to MyKad image file")
    parser.add_argument("--selfie", required=True, help="Path to live webcam selfie image file")
    parser.add_argument("--models", default="storage/app/ai_models", help="Directory where ONNX models reside")
    parser.add_argument("--threshold", type=float, default=0.363, help="Cosine similarity threshold")

    args = parser.parse_args()
    result = verify(args.ic, args.selfie, args.models, args.threshold)
    print(json.dumps(result))

if __name__ == "__main__":
    main()
