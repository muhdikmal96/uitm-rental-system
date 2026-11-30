import os
import glob
import xml.etree.ElementTree as ET

def verify_all_drawio():
    drawio_files = glob.glob('docs/diagrams/**/*.drawio', recursive=True)
    drawio_files.extend(glob.glob('docs/diagrams/*.drawio'))
    drawio_files = list(set(drawio_files))
    
    print(f"Total .drawio files found: {len(drawio_files)}")
    errors = 0
    for fpath in sorted(drawio_files):
        try:
            tree = ET.parse(fpath)
            root = tree.getroot()
            diagrams = root.findall('diagram')
            print(f"[OK] {fpath} (diagrams: {len(diagrams)})")
        except Exception as e:
            print(f"[FAIL] {fpath}: {e}")
            errors += 1
            
    if errors == 0:
        print("\nALL DRAWIO XML FILES ARE 100% VALID!")
    else:
        print(f"\n{errors} FILES FAILED PARSING!")

if __name__ == '__main__':
    verify_all_drawio()
