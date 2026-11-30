"""Generate AD021 Business Activity Diagram (.drawio) for BAD-BATCH-06.
Reuses core helpers and styles from scripts/generate_ad_batch1.py and
validators/writer from scripts/generate_ad_batch2.py.
"""

import os
import sys

# Allow importing from scripts/ or repo root
sys.path.insert(0, os.path.dirname(os.path.dirname(os.path.abspath(__file__))))

from scripts.generate_ad_batch1 import (
    S_ACT,
    S_DEC,
    S_EDGE,
    S_END,
    S_LINE,
    S_START,
    S_WP,
    add_cell,
    new_diagram,
)
from scripts.generate_ad_batch2 import validate_all_pages, write_drawio


def build_ad021():
    """UC021 Set Lifestyle Preferences (Student)."""
    mx, r = new_diagram(
        "ad021-set-lifestyle-preferences",
        "AD021 Set Lifestyle Preferences",
        "AD021: Set Lifestyle Preferences",
        "Set Lifestyle Preferences",
        "Student",
        862,
        774,
    )

    # Actor lane (lane_actor: x=0..370, center=185)
    add_cell(r, "n_start", "", S_START, parent="lane_actor", vertex=True, x=169, y=38, w=32, h=32)
    add_cell(
        r, "a_nav",
        "Authenticate Active Account &\nOpen Lifestyle Profile Section\non Student Portal",
        S_ACT, parent="lane_actor", vertex=True, x=60, y=90, w=250, h=54,
    )
    add_cell(
        r, "a_select",
        "Select Options Across All 8\nDimensions & Submit\n'Save Lifestyle Profile'",
        S_ACT, parent="lane_actor", vertex=True, x=60, y=194, w=250, h=54,
    )

    # System lane (lane_sys: x=370..940 in frame; local x=0..570)
    add_cell(
        r, "s_display",
        "Display the Eight Lifestyle Questions\nand Response Options",
        S_ACT, parent="lane_sys", vertex=True, x=35, y=91, w=250, h=52,
    )
    add_cell(
        r, "s_capture",
        "Capture Selected Options &\nValidate All 8 Dimensions Answered",
        S_ACT, parent="lane_sys", vertex=True, x=35, y=197, w=250, h=48,
    )
    add_cell(
        r, "d_complete",
        "All 8 Required\nDimensions Answered?",
        S_DEC, parent="lane_sys", vertex=True, x=75, y=278, w=170, h=78,
    )
    add_cell(
        r, "s_err_incomplete",
        "Highlight Missing Questions:\n'Please complete all lifestyle\ndimensions.'",
        S_ACT, parent="lane_sys", vertex=True, x=305, y=290, w=225, h=54,
    )
    add_cell(
        r, "s_store",
        "Store Lifestyle Preference Record &\nInitialize Baseline Profile",
        S_ACT, parent="lane_sys", vertex=True, x=35, y=388, w=250, h=48,
    )
    add_cell(
        r, "s_recalc",
        "Recalculate Housemate Matching\nCompatibility Cache",
        S_ACT, parent="lane_sys", vertex=True, x=35, y=462, w=250, h=48,
    )
    add_cell(
        r, "s_confirm",
        "Display Confirmation:\n'Lifestyle profile saved successfully.'",
        S_ACT, parent="lane_sys", vertex=True, x=35, y=536, w=250, h=48,
    )
    add_cell(r, "wp_end", "", S_WP, parent="lane_sys", vertex=True, x=150, y=640, w=20, h=20)
    add_cell(r, "n_end", "", S_END, parent="lane_sys", vertex=True, x=144, y=676, w=32, h=32)

    # Edges (parent="frame")
    add_cell(r, "e1", "", S_EDGE, parent="frame", edge=True, source="n_start", target="a_nav")
    add_cell(r, "e2", "", S_EDGE + "exitX=1;exitY=0.5;entryX=0;entryY=0.5;", parent="frame", edge=True, source="a_nav", target="s_display")
    add_cell(r, "e3", "", S_EDGE + "exitX=0.5;exitY=1;entryX=0.5;entryY=0;", parent="frame", edge=True, source="s_display", target="a_select", points=[(530, 208), (185, 208)])
    add_cell(r, "e4", "", S_EDGE + "exitX=1;exitY=0.5;entryX=0;entryY=0.5;", parent="frame", edge=True, source="a_select", target="s_capture")
    add_cell(r, "e5", "", S_EDGE, parent="frame", edge=True, source="s_capture", target="d_complete")

    # E3.1: Incomplete questionnaire
    add_cell(r, "e6", "No", S_EDGE + "exitX=1;exitY=0.5;entryX=0;entryY=0.5;", parent="frame", edge=True, source="d_complete", target="s_err_incomplete")
    add_cell(r, "e7", "", S_LINE + "exitX=1;exitY=0.5;", parent="frame", edge=True, source="s_err_incomplete", target="wp_end", points=[(920, 349), (920, 682)])

    # Normal: Store, initialize baseline, recalculate compatibility cache, confirm
    add_cell(r, "e8", "Yes", S_EDGE, parent="frame", edge=True, source="d_complete", target="s_store")
    add_cell(r, "e9", "", S_EDGE, parent="frame", edge=True, source="s_store", target="s_recalc")
    add_cell(r, "e10", "", S_EDGE, parent="frame", edge=True, source="s_recalc", target="s_confirm")
    add_cell(r, "e11", "", S_LINE, parent="frame", edge=True, source="s_confirm", target="wp_end")
    add_cell(r, "e12", "", S_EDGE, parent="frame", edge=True, source="wp_end", target="n_end")

    return mx, "AD021_Set_Lifestyle_Preferences.drawio"


def main(out_dir="docs/diagrams/AD"):
    mx, fname = build_ad021()
    validate_all_pages(mx, fname)
    out_path = write_drawio(mx, fname, out_dir=out_dir)
    print(f"Generated and validated {out_path}")


if __name__ == "__main__":
    main()
