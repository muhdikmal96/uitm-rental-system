"""Generate AD023 Business Activity Diagram (.drawio) for BAD-BATCH-08.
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


def build_ad023():
    """UC023 View Compatible Housemates (Student)."""
    mx, r = new_diagram(
        "ad023-view-compatible-housemates",
        "AD023 View Compatible Housemates",
        "AD023: View Compatible Housemates",
        "View Compatible Housemates",
        "Student",
        1202,
        1114,
    )

    # Actor lane (lane_actor: x=0..370, center=185)
    add_cell(r, "n_start", "", S_START, parent="lane_actor", vertex=True, x=169, y=38, w=32, h=32)
    add_cell(
        r, "a_nav",
        "Navigate to 'Find Housemates' &\nRequest Housemate Recommendations",
        S_ACT, parent="lane_actor", vertex=True, x=60, y=88, w=250, h=52,
    )
    add_cell(
        r, "a_filter",
        "Apply Faculty or Study Year\nFilter",
        S_ACT, parent="lane_actor", vertex=True, x=60, y=442, w=250, h=52,
    )
    add_cell(
        r, "a_browse",
        "Browse Ranked Profiles &\nSelect a Profile Card",
        S_ACT, parent="lane_actor", vertex=True, x=60, y=892, w=250, h=48,
    )

    # System lane (lane_sys: x=370..940 in frame; local x=0..570)
    add_cell(
        r, "s_check",
        "Identify Student Gender & Check\nLifestyle Profile Status",
        S_ACT, parent="lane_sys", vertex=True, x=35, y=88, w=250, h=52,
    )
    add_cell(
        r, "d_profile",
        "Lifestyle Profile\nCompleted?",
        S_DEC, parent="lane_sys", vertex=True, x=75, y=166, w=170, h=76,
    )
    add_cell(
        r, "s_err_profile",
        "Redirect to Lifestyle Preferences:\n'Please complete your lifestyle profile\nto unlock housemate recommendations.'",
        S_ACT, parent="lane_sys", vertex=True, x=305, y=170, w=220, h=68,
    )
    add_cell(
        r, "s_weights",
        "Retrieve Active Lifestyle\nPreferences & Priority Weights",
        S_ACT, parent="lane_sys", vertex=True, x=35, y=268, w=250, h=48,
    )
    add_cell(
        r, "s_score",
        "Filter Same-Gender Pool, Exclude\nOccupied Housemates & Own Account,\nScore 8 Dimensions (Weighted Model)",
        S_ACT, parent="lane_sys", vertex=True, x=25, y=342, w=270, h=62,
    )
    add_cell(
        r, "d_filter",
        "Apply Faculty or\nStudy Year Filter?",
        S_DEC, parent="lane_sys", vertex=True, x=75, y=430, w=170, h=76,
    )
    add_cell(
        r, "s_narrow",
        "Narrow Compatible Housemate List\nby Faculty / Study Year",
        S_ACT, parent="lane_sys", vertex=True, x=35, y=522, w=250, h=48,
    )
    add_cell(r, "wp_rank", "", S_WP, parent="lane_sys", vertex=True, x=150, y=590, w=20, h=20)
    add_cell(
        r, "s_rank",
        "Rank Candidates in Descending\nOrder of Overall Match Percentage",
        S_ACT, parent="lane_sys", vertex=True, x=35, y=630, w=250, h=48,
    )
    add_cell(
        r, "d_candidates",
        "Compatible Candidates\nExist in Pool?",
        S_DEC, parent="lane_sys", vertex=True, x=75, y=704, w=170, h=76,
    )
    add_cell(
        r, "s_err_empty",
        "Display: 'No compatible housemates\nfound at this time. Check back later.'",
        S_ACT, parent="lane_sys", vertex=True, x=305, y=710, w=220, h=64,
    )
    add_cell(
        r, "s_cards",
        "Display Ranked Candidate Cards\n(Match Score Badge, Program,\nTop Common Habits, Bio)",
        S_ACT, parent="lane_sys", vertex=True, x=30, y=806, w=260, h=56,
    )
    add_cell(
        r, "s_breakdown",
        "Display Side-by-Side Compatibility\nBreakdown & Provide 'Send Message'",
        S_ACT, parent="lane_sys", vertex=True, x=30, y=890, w=260, h=52,
    )
    add_cell(r, "wp_end", "", S_WP, parent="lane_sys", vertex=True, x=150, y=978, w=20, h=20)
    add_cell(r, "n_end", "", S_END, parent="lane_sys", vertex=True, x=144, y=1016, w=32, h=32)

    # Edges (parent="frame")
    add_cell(r, "e1", "", S_EDGE, parent="frame", edge=True, source="n_start", target="a_nav")
    add_cell(r, "e2", "", S_EDGE + "exitX=1;exitY=0.5;entryX=0;entryY=0.5;", parent="frame", edge=True, source="a_nav", target="s_check")
    add_cell(r, "e3", "", S_EDGE, parent="frame", edge=True, source="s_check", target="d_profile")

    # E1.1: Incomplete lifestyle profile -> redirect to UC021 before retrieval
    add_cell(r, "e4", "No", S_EDGE + "exitX=1;exitY=0.5;entryX=0;entryY=0.5;", parent="frame", edge=True, source="d_profile", target="s_err_profile")
    add_cell(r, "e5", "", S_LINE + "exitX=1;exitY=0.5;", parent="frame", edge=True, source="s_err_profile", target="wp_end", points=[(920, 236), (920, 1020)])

    # Normal: Retrieve preferences & weights, filter & score 8 dimensions
    add_cell(r, "e6", "Yes", S_EDGE, parent="frame", edge=True, source="d_profile", target="s_weights")
    add_cell(r, "e7", "", S_EDGE, parent="frame", edge=True, source="s_weights", target="s_score")
    add_cell(r, "e8", "", S_EDGE, parent="frame", edge=True, source="s_score", target="d_filter")

    # A1: Filter by faculty or study year before ranking
    add_cell(r, "e9", "Yes", S_EDGE + "exitX=0;exitY=0.5;entryX=1;entryY=0.5;", parent="frame", edge=True, source="d_filter", target="a_filter")
    add_cell(r, "e10", "", S_EDGE + "exitX=0.5;exitY=1;entryX=0;entryY=0.5;", parent="frame", edge=True, source="a_filter", target="s_narrow", points=[(185, 578)])
    add_cell(r, "e11", "", S_LINE, parent="frame", edge=True, source="s_narrow", target="wp_rank")

    # No filter: Proceed directly to ranking
    add_cell(r, "e12", "No", S_LINE + "fontSize=10;fontFamily=Arial;fontColor=#000000;labelBackgroundColor=#FFFFFF;exitX=1;exitY=0.5;entryX=1;entryY=0.5;", parent="frame", edge=True, source="d_filter", target="wp_rank", points=[(680, 500), (680, 632)])

    # Ranking & E2.4 check
    add_cell(r, "e13", "", S_EDGE, parent="frame", edge=True, source="wp_rank", target="s_rank")
    add_cell(r, "e14", "", S_EDGE, parent="frame", edge=True, source="s_rank", target="d_candidates")

    # E2.4: No compatible candidates
    add_cell(r, "e15", "No", S_EDGE + "exitX=1;exitY=0.5;entryX=0;entryY=0.5;", parent="frame", edge=True, source="d_candidates", target="s_err_empty")
    add_cell(r, "e16", "", S_LINE + "exitX=1;exitY=0.5;", parent="frame", edge=True, source="s_err_empty", target="wp_end", points=[(920, 774), (920, 1020)])

    # Normal: Display cards, select card, display breakdown + Send Message
    add_cell(r, "e17", "Yes", S_EDGE, parent="frame", edge=True, source="d_candidates", target="s_cards")
    add_cell(r, "e18", "", S_EDGE + "exitX=0.5;exitY=1;entryX=0.5;entryY=0;", parent="frame", edge=True, source="s_cards", target="a_browse", points=[(530, 908), (185, 908)])
    add_cell(r, "e19", "", S_EDGE + "exitX=1;exitY=0.5;entryX=0;entryY=0.5;", parent="frame", edge=True, source="a_browse", target="s_breakdown")
    add_cell(r, "e20", "", S_LINE, parent="frame", edge=True, source="s_breakdown", target="wp_end")
    add_cell(r, "e21", "", S_EDGE, parent="frame", edge=True, source="wp_end", target="n_end")

    return mx, "AD023_View_Compatible_Housemates.drawio"


def main(out_dir="docs/diagrams/AD"):
    mx, fname = build_ad023()
    validate_all_pages(mx, fname)
    out_path = write_drawio(mx, fname, out_dir=out_dir)
    print(f"Generated and validated {out_path}")


if __name__ == "__main__":
    main()
