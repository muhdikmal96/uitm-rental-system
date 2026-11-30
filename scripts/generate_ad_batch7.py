"""Generate AD022 Business Activity Diagram (.drawio) for BAD-BATCH-07.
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


def build_ad022():
    """UC022 Update Matching Priorities (Student)."""
    mx, r = new_diagram(
        "ad022-update-matching-priorities",
        "AD022 Update Matching Priorities",
        "AD022: Update Matching Priorities",
        "Update Matching Priorities",
        "Student",
        974,
        886,
    )

    # Actor lane (lane_actor: x=0..370, center=185)
    add_cell(r, "n_start", "", S_START, parent="lane_actor", vertex=True, x=169, y=38, w=32, h=32)
    add_cell(
        r, "a_nav",
        "With Lifestyle Profile Completed,\nOpen Priority Weights Tab",
        S_ACT, parent="lane_actor", vertex=True, x=60, y=88, w=250, h=50,
    )
    add_cell(
        r, "a_action",
        "Choose Priority Action\n(Adjust Weights or Reset to Equal)",
        S_ACT, parent="lane_actor", vertex=True, x=60, y=184, w=250, h=48,
    )
    add_cell(
        r, "a_adjust",
        "Adjust Weights on 1-3 Scale Across\n8 Dimensions & Click 'Update Weights'",
        S_ACT, parent="lane_actor", vertex=True, x=60, y=280, w=250, h=52,
    )

    # System lane (lane_sys: x=370..940 in frame; local x=0..570)
    add_cell(
        r, "s_display",
        "Retrieve Existing Priority Weights &\nDisplay Controls for All 8 Dimensions\n(Low = 1, Medium = 2, High = 3)",
        S_ACT, parent="lane_sys", vertex=True, x=30, y=82, w=260, h=62,
    )
    add_cell(
        r, "d_reset",
        "Reset to Equal\nWeights?",
        S_DEC, parent="lane_sys", vertex=True, x=85, y=172, w=150, h=72,
    )
    add_cell(
        r, "s_reset",
        "Set All 8 Dimensions to\nDefault Weight of 1",
        S_ACT, parent="lane_sys", vertex=True, x=310, y=182, w=210, h=52,
    )
    add_cell(
        r, "s_capture",
        "Capture Adjusted Weight Values (1-3)\n& Validate Weight Inputs",
        S_ACT, parent="lane_sys", vertex=True, x=35, y=282, w=250, h=48,
    )
    add_cell(
        r, "d_valid",
        "All Weights Within\nValid Range (1-3)?",
        S_DEC, parent="lane_sys", vertex=True, x=75, y=362, w=170, h=76,
    )
    add_cell(
        r, "s_err_range",
        "Display Validation Warning for\nWeight Outside Scale (1-3)",
        S_ACT, parent="lane_sys", vertex=True, x=310, y=373, w=210, h=54,
    )
    add_cell(r, "wp_save", "", S_WP, parent="lane_sys", vertex=True, x=150, y=462, w=20, h=20)
    add_cell(
        r, "s_save",
        "Save Customized Weight Vector\nin the System",
        S_ACT, parent="lane_sys", vertex=True, x=35, y=506, w=250, h=48,
    )
    add_cell(
        r, "s_recal",
        "Recalibrate Compatibility Scores\nAgainst Potential Housemate Profiles",
        S_ACT, parent="lane_sys", vertex=True, x=35, y=580, w=250, h=48,
    )
    add_cell(
        r, "s_confirm",
        "Display Confirmation:\n'Priority weights updated successfully.\nCompatibility scores refreshed.'",
        S_ACT, parent="lane_sys", vertex=True, x=35, y=654, w=250, h=58,
    )
    add_cell(r, "wp_end", "", S_WP, parent="lane_sys", vertex=True, x=150, y=750, w=20, h=20)
    add_cell(r, "n_end", "", S_END, parent="lane_sys", vertex=True, x=144, y=788, w=32, h=32)

    # Edges (parent="frame")
    add_cell(r, "e1", "", S_EDGE, parent="frame", edge=True, source="n_start", target="a_nav")
    add_cell(r, "e2", "", S_EDGE + "exitX=1;exitY=0.5;entryX=0;entryY=0.5;", parent="frame", edge=True, source="a_nav", target="s_display")
    add_cell(r, "e3", "", S_EDGE + "exitX=0.5;exitY=1;entryX=0.5;entryY=0;", parent="frame", edge=True, source="s_display", target="a_action", points=[(530, 196), (185, 196)])
    add_cell(r, "e4", "", S_EDGE + "exitX=1;exitY=0.5;entryX=0;entryY=0.5;", parent="frame", edge=True, source="a_action", target="d_reset")

    # A1: Reset to Equal Weights -> sets all dimensions to 1 -> joins valid update outcome
    add_cell(r, "e5", "Yes", S_EDGE + "exitX=1;exitY=0.5;entryX=0;entryY=0.5;", parent="frame", edge=True, source="d_reset", target="s_reset")
    add_cell(r, "e6", "", S_LINE + "exitX=1;exitY=0.5;", parent="frame", edge=True, source="s_reset", target="wp_save", points=[(926, 240), (926, 504)])

    # Normal: Adjust weights on 1-3 scale & validate
    add_cell(r, "e7", "No", S_EDGE + "exitX=0.5;exitY=1;entryX=0.5;entryY=0;", parent="frame", edge=True, source="d_reset", target="a_adjust", points=[(530, 294), (185, 294)])
    add_cell(r, "e8", "", S_EDGE + "exitX=1;exitY=0.5;entryX=0;entryY=0.5;", parent="frame", edge=True, source="a_adjust", target="s_capture")
    add_cell(r, "e9", "", S_EDGE, parent="frame", edge=True, source="s_capture", target="d_valid")

    # E3.1: Invalid weight range
    add_cell(r, "e10", "No", S_EDGE + "exitX=1;exitY=0.5;entryX=0;entryY=0.5;", parent="frame", edge=True, source="d_valid", target="s_err_range")
    add_cell(r, "e11", "", S_LINE + "exitX=1;exitY=0.5;", parent="frame", edge=True, source="s_err_range", target="wp_end", points=[(908, 432), (908, 792)])

    # Valid path: Save, recalibrate, confirm
    add_cell(r, "e12", "Yes", S_LINE + "fontSize=10;fontFamily=Arial;fontColor=#000000;labelBackgroundColor=#FFFFFF;", parent="frame", edge=True, source="d_valid", target="wp_save")
    add_cell(r, "e13", "", S_EDGE, parent="frame", edge=True, source="wp_save", target="s_save")
    add_cell(r, "e14", "", S_EDGE, parent="frame", edge=True, source="s_save", target="s_recal")
    add_cell(r, "e15", "", S_EDGE, parent="frame", edge=True, source="s_recal", target="s_confirm")
    add_cell(r, "e16", "", S_LINE, parent="frame", edge=True, source="s_confirm", target="wp_end")
    add_cell(r, "e17", "", S_EDGE, parent="frame", edge=True, source="wp_end", target="n_end")

    return mx, "AD022_Update_Matching_Priorities.drawio"


def main(out_dir="docs/diagrams/AD"):
    mx, fname = build_ad022()
    validate_all_pages(mx, fname)
    out_path = write_drawio(mx, fname, out_dir=out_dir)
    print(f"Generated and validated {out_path}")


if __name__ == "__main__":
    main()
