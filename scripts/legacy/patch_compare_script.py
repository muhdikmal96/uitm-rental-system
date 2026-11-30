with open('scripts/compare_md_docx.py', 'r', encoding='utf-8') as f:
    text = f.read()

# 1. Update CANONICAL_39_ORDER to include UC027
text = text.replace("'UC025', 'UC026'", "'UC025', 'UC026', 'UC027'")

# 2. Update Check 1
text = text.replace("Check 1: Parsed {len(md_specs)}/39", "Check 1: Parsed {len(md_specs)}/40")

# 3. Update Check 2 (84 -> 86)
text = text.replace("if total_tables != 84:", "if total_tables != 86:")
text = text.replace("DOCX total tables expected 84, got {total_tables}", "DOCX total tables expected 86, got {total_tables}")

# 4. Update Check 3 (39 -> 40)
text = text.replace("if len(spec_pairs) != 39:", "if len(spec_pairs) != 40:")
text = text.replace("DOCX specification table pairs expected 39, got {len(spec_pairs)}", "DOCX specification table pairs expected 40, got {len(spec_pairs)}")

# 5. Update Check 5
text = text.replace("All 39 specifications match field-for-field", "All 40 specifications match field-for-field")

# 6. Update Check 8d
text = text.replace("All 39 specifications verified in TOC field result", "All 40 specifications verified in TOC field result")

# 7. Update Check 9c (26 -> 27)
text = text.replace("if len(lvl2_titles) != 26:", "if len(lvl2_titles) != 27:")
text = text.replace("Level 2 parent headings count expected 26, got {len(lvl2_titles)}", "Level 2 parent headings count expected 27, got {len(lvl2_titles)}")
text = text.replace("Exactly 26 Level 2 parent specification headings", "Exactly 27 Level 2 parent specification headings")

# 8. Update Check 9e
text = text.replace("all 39 specification headings in canonical order", "all 40 specification headings in canonical order")

# 9. Update Check 10 (26 -> 27)
text = text.replace("if len(ellipses) != 26:", "if len(ellipses) != 27:")
text = text.replace("Master diagram ellipses expected 26, got {len(ellipses)}", "Master diagram ellipses expected 27, got {len(ellipses)}")

with open('scripts/compare_md_docx.py', 'w', encoding='utf-8') as f:
    f.write(text)

print('Successfully updated scripts/compare_md_docx.py!')
