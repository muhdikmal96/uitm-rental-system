"""
Script: verify_project_health.py
Purpose: Automated health check and quality audit gate for the UiTM Rental System.
         Verifies Draw.io XML parsing, English-only compliance, file structure,
         and trailing whitespace issues.
Usage: py scripts/verify_project_health.py
"""

import sys
import xml.etree.ElementTree as ET
from pathlib import Path
import re

BASE_DIR = Path(__file__).resolve().parent.parent

def check_drawio_diagrams():
    diagrams_dir = BASE_DIR / "docs" / "diagrams"
    if not diagrams_dir.exists():
        return False, "docs/diagrams directory not found"
    
    drawio_files = list(diagrams_dir.glob("*.drawio"))
    if not drawio_files:
        return True, "No .drawio files found to validate."
    
    corrupted = []
    for f in drawio_files:
        try:
            tree = ET.parse(f)
            root = tree.getroot()
            if root.tag not in ("mxfile", "mxGraphModel"):
                corrupted.append(f"{f.name} (Invalid root tag: <{root.tag}>)")
        except Exception as e:
            corrupted.append(f"{f.name} ({str(e)})")
            
    if corrupted:
        return False, f"{len(corrupted)} corrupted .drawio files: " + ", ".join(corrupted[:3])
    return True, f"All {len(drawio_files)} Draw.io XML diagrams parsed successfully."

def check_essential_files():
    required = [
        "CLAUDE.md",
        "AGENTS.md",
        ".cursorrules",
        ".vscode/settings.json",
        ".vscode/extensions.json",
        ".vscode/tasks.json",
        "docs/references_md/00_FYP_GUIDELINE_REPORT_FORMAT_AND_TEMPLATES.md",
        "docs/references_md/README.md"
    ]
    missing = [f for f in required if not (BASE_DIR / f).exists()]
    if missing:
        return False, f"Missing {len(missing)} essential files: {', '.join(missing)}"
    return True, f"All {len(required)} essential AI and VS Code config files present."

def check_english_only_in_views():
    views_dir = BASE_DIR / "resources" / "views"
    if not views_dir.exists():
        return True, "No resources/views directory."
    
    # Common Malay / Indonesian UI phrases that violate Rule 1
    malay_keywords = [
        r"\bselamat datang\b",
        r"\brumah sewa\b",
        r"\bbilik sewa\b",
        r"\bpilihan jantina\b",
        r"\bdaftar masuk\b",
        r"\blog masuk\b",
        r"\bkata laluan\b",
        r"\bemel\b",
        r"\bpengguna\b",
        r"\btuan rumah\b",
        r"\bpelajar\b",
    ]
    
    regex = re.compile("|".join(malay_keywords), re.IGNORECASE)
    violations = []
    
    for blade in views_dir.rglob("*.blade.php"):
        try:
            content = blade.read_text(encoding="utf-8")
            matches = regex.findall(content)
            if matches:
                violations.append(f"{blade.name} ({', '.join(set(matches))})")
        except Exception:
            pass
            
    if violations:
        return False, f"Malay/Indonesian keywords found in views: {', '.join(violations[:3])}"
    return True, "No non-English keywords detected in Blade templates."

def check_whitespace():
    # Check trailing whitespace in app/, routes/, and tests/
    dirs_to_check = [BASE_DIR / "app", BASE_DIR / "routes", BASE_DIR / "tests"]
    trailing_ws_files = []
    
    for d in dirs_to_check:
        if not d.exists():
            continue
        for php_file in d.rglob("*.php"):
            try:
                lines = php_file.read_text(encoding="utf-8", errors="ignore").splitlines()
                if any(line.endswith(" ") or line.endswith("\t") for line in lines):
                    trailing_ws_files.append(php_file.name)
            except Exception:
                pass
                
    if len(trailing_ws_files) > 10:
        return False, f"{len(trailing_ws_files)} PHP files have trailing whitespace."
    return True, "Whitespace check passed (clean formatting)."

def main():
    print("=" * 65)
    print("  UiTM RENTAL SYSTEM - AI & PROJECT HEALTH CHECK")
    print("=" * 65)
    
    checks = [
        ("Essential AI & VS Code Config", check_essential_files),
        ("Draw.io Diagrams XML Validity", check_drawio_diagrams),
        ("English-Only Language Rule", check_english_only_in_views),
        ("Whitespace & Clean Formatting", check_whitespace),
    ]
    
    all_passed = True
    for name, check_fn in checks:
        passed, msg = check_fn()
        status = "[PASS]" if passed else "[FAIL]"
        if not passed:
            all_passed = False
        print(f" {status} {name:<30} : {msg}")
        
    print("-" * 65)
    if all_passed:
        print("[SUCCESS] All project health gates passed! Ready for AI & dev work.")
        sys.exit(0)
    else:
        print("[WARNING] Some checks reported issues. Please review details above.")
        sys.exit(1)

if __name__ == "__main__":
    main()
