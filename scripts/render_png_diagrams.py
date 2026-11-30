import subprocess
import os

DRAWIO_EXE = r"C:\Program Files\draw.io\draw.io.exe"

def render_native(drawio_path, png_path, scale=2):
    if not os.path.exists(DRAWIO_EXE):
        raise FileNotFoundError(f"draw.io CLI executable not found at {DRAWIO_EXE}")
    
    cmd = [DRAWIO_EXE, "-x", "-f", "png", "-s", str(scale), "-o", png_path, drawio_path]
    print(f"Rendering {drawio_path} -> {png_path} using native draw.io.exe (scale {scale})...")
    res = subprocess.run(cmd, capture_output=True)
    if res.returncode == 0 and os.path.exists(png_path):
        print(f"SUCCESS: Rendered {png_path} ({os.path.getsize(png_path)} bytes)!")
    else:
        print(f"ERROR rendering {drawio_path}: returncode {res.returncode}")

def main():
    render_native(r"docs\diagrams\uitm_use_case.drawio", r"docs\diagrams\uitm_use_case.png")
    render_native(r"docs\diagrams\domain_class_diagram.drawio", r"docs\diagrams\domain_class_diagram.png")

if __name__ == '__main__':
    main()
