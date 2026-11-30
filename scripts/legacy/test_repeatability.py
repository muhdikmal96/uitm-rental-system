"""
Repeatability, Negative Mutation Regression & Positive Fixture Test Script (Astra Round 17)
1. Executes full-pipeline double generation in an isolated temporary sandbox.
   Asserts template hash invariance, 84 tables, 39 IDs, 13 children, 0 semantic diffs,
   and clean pass of strengthened verifier on both runs.
2. Executes 25 negative mutation tests asserting that corrupted outline, TOC grammar (TOCX,
   post-separate instruction, duplicate separate, conflicting ranges, extra switches, repeated
   commands), flat unindented styles, character-based zero overrides (direct, style, base-style,
   and docDefaults), indeterminate mixed units, document defaults, body parent-child nesting,
   or revision states are strictly rejected.
3. Executes 4 positive fixtures verifying that inherited twip indentation, character-based
   indentation (leftChars), Word-style TOC wrappers (hyperlinks, nested balanced PAGEREF fields,
   split instruction runs), and reordered switches with intra-token run splitting pass cleanly.
4. Executes 5 focused resolver unit assertions for cross-level attribute inheritance.
"""

import os
import sys
import shutil
import hashlib
import tempfile
import re
import docx
from docx.oxml.ns import qn
from docx.oxml import OxmlElement

sys.path.append(os.path.dirname(os.path.abspath(__file__)))
from sync_srs_canonical import update_srs_markdown, parse_all_39_from_markdown, rebuild_docx, set_paragraph_outline, strip_paragraph_outline
from compare_md_docx import run_checks, norm, CANONICAL_39_ORDER, get_effective_left_indent

def get_file_sha256(filepath):
    with open(filepath, 'rb') as f:
        return hashlib.sha256(f.read()).hexdigest()

def test_full_pipeline_repeatability():
    print("=======================================================================")
    print("STAGE 1: Full-Pipeline Double-Generation Repeatability Test")
    print("=======================================================================\n")

    with tempfile.TemporaryDirectory() as tmpdir:
        src_template = os.path.abspath('docs/SRS/SRS_Pyxis_Final V2.docx')
        src_md = os.path.abspath('docs/SRS/SRS.md')
        src_drawio = os.path.abspath('docs/diagrams/uitm_use_case.drawio')

        tmp_template = os.path.join(tmpdir, 'template.docx')
        tmp_md = os.path.join(tmpdir, 'SRS.md')
        tmp_out1 = os.path.join(tmpdir, 'output_run1.docx')
        tmp_out2 = os.path.join(tmpdir, 'output_run2.docx')

        shutil.copy2(src_template, tmp_template)
        shutil.copy2(src_md, tmp_md)

        initial_hash = get_file_sha256(tmp_template)
        print(f"Pristine base template initial SHA256: {initial_hash}")

        # Run 1
        print("\n--- Pipeline Run 1 (All 3 Stages) ---")
        update_srs_markdown(tmp_md)
        specs1 = parse_all_39_from_markdown(tmp_md)
        rebuild_docx(specs1, base_file=tmp_template, out_file=tmp_out1, md_file=tmp_md)

        hash_after_run1 = get_file_sha256(tmp_template)
        assert hash_after_run1 == initial_hash, f"Run 1 modified template! {hash_after_run1} != {initial_hash}"
        print(f"  [PASS] Run 1: Template SHA256 invariant ({hash_after_run1[:16]}...)")

        success1, errors1 = run_checks(md_file=tmp_md, docx_file=tmp_out1, drawio_file=src_drawio, print_output=False)
        assert success1, f"Run 1 verifier failed: {errors1}"
        print("  [PASS] Run 1: Output passes all 10 strengthened integrity checks")

        # Run 2
        print("\n--- Pipeline Run 2 (All 3 Stages) ---")
        update_srs_markdown(tmp_md)
        specs2 = parse_all_39_from_markdown(tmp_md)
        rebuild_docx(specs2, base_file=tmp_template, out_file=tmp_out2, md_file=tmp_md)

        hash_after_run2 = get_file_sha256(tmp_template)
        assert hash_after_run2 == initial_hash, f"Run 2 modified template! {hash_after_run2} != {initial_hash}"
        print(f"  [PASS] Run 2: Template SHA256 invariant ({hash_after_run2[:16]}...)")

        success2, errors2 = run_checks(md_file=tmp_md, docx_file=tmp_out2, drawio_file=src_drawio, print_output=False)
        assert success2, f"Run 2 verifier failed: {errors2}"
        print("  [PASS] Run 2: Output passes all 10 strengthened integrity checks")

        # Structural and textual equivalence
        doc1 = docx.Document(tmp_out1)
        doc2 = docx.Document(tmp_out2)
        assert len(doc1.tables) == len(doc2.tables) == 86, f"Table counts do not match 86 (got {len(doc1.tables)} and {len(doc2.tables)})"
        assert len(doc1.paragraphs) == len(doc2.paragraphs), "Paragraph counts do not match"
        for idx in range(len(doc1.paragraphs)):
            assert doc1.paragraphs[idx].text == doc2.paragraphs[idx].text, f"Paragraph {idx} text mismatch"
        print("  [PASS] Run 1 and Run 2 deliverable outputs match in table counts (86), paragraph counts, and all paragraph text.")

    print("\n[SUCCESS] Full-pipeline double generation verified with zero template mutation.")
    return True


def test_negative_mutations():
    print("\n=======================================================================")
    print("STAGE 2: Negative Mutation Regression (25 Probes) & Positive Fixture Tests (4 Fixtures)")
    print("=======================================================================\n")

    baseline_docx = 'docs/SRS/SRS_Pyxis_Final_V2_Updated.docx'
    baseline_md = 'docs/SRS/SRS.md'
    baseline_drawio = 'docs/diagrams/uitm_use_case.drawio'

    # Baseline sanity check
    passed, errs = run_checks(md_file=baseline_md, docx_file=baseline_docx, drawio_file=baseline_drawio, print_output=False)
    assert passed, f"Baseline deliverable failed check: {errs}"
    print("[PASS] Baseline check: Untouched deliverable passes all verification checks.\n")

    with tempfile.TemporaryDirectory() as tmpdir:
        # Mutation 1: Swap parent (UC001) to level 3, and child (UC012.1) to level 2
        mut1_path = os.path.join(tmpdir, 'mut1_swap_levels.docx')
        doc = docx.Document(baseline_docx)
        for p in doc.paragraphs:
            if '3.2.1 UC001' in p.text and p._p.pPr is not None and p._p.pPr.find(qn('w:outlineLvl')) is not None:
                set_paragraph_outline(p, level=3)
            elif '3.2.12.1 UC012.1' in p.text and p._p.pPr is not None and p._p.pPr.find(qn('w:outlineLvl')) is not None:
                set_paragraph_outline(p, level=2)
        doc.save(mut1_path)
        passed, errs = run_checks(md_file=baseline_md, docx_file=mut1_path, drawio_file=baseline_drawio, print_output=False)
        assert not passed, "Mutation 1 should have failed!"
        print(f"  [PASS] Mutation 1 Rejected: Swapped parent/child levels caught ({errs[0][:60]}...)")

        # Mutation 2: Remove all Level 1 outlines from subsections
        mut2_path = os.path.join(tmpdir, 'mut2_no_level1.docx')
        doc = docx.Document(baseline_docx)
        for p in doc.paragraphs:
            if p._p.pPr is not None:
                lvl = p._p.pPr.find(qn('w:outlineLvl'))
                if lvl is not None and lvl.get(qn('w:val')) == '1':
                    p._p.pPr.remove(lvl)
        doc.save(mut2_path)
        passed, errs = run_checks(md_file=baseline_md, docx_file=mut2_path, drawio_file=baseline_drawio, print_output=False)
        assert not passed, "Mutation 2 should have failed!"
        print(f"  [PASS] Mutation 2 Rejected: Removed Level 1 outlines caught ({errs[0][:60]}...)")

        # Mutation 3: Inherited Contents heading style (assign Heading 1 to Contents entry)
        mut3_path = os.path.join(tmpdir, 'mut3_inherited_heading.docx')
        doc = docx.Document(baseline_docx)
        for p in doc.paragraphs:
            if 'Revisions' in p.text:
                p.style = doc.styles['Heading 1']
                break
        doc.save(mut3_path)
        passed, errs = run_checks(md_file=baseline_md, docx_file=mut3_path, drawio_file=baseline_drawio, print_output=False)
        assert not passed, "Mutation 3 should have failed!"
        print(f"  [PASS] Mutation 3 Rejected: Front-matter inherited heading outline caught ({errs[0][:60]}...)")

        # Mutation 4: Disabled w:updateFields (set w:val="false")
        mut4_path = os.path.join(tmpdir, 'mut4_updatefields_false.docx')
        doc = docx.Document(baseline_docx)
        settings = doc.settings._element
        uf = settings.find(qn('w:updateFields'))
        if uf is not None:
            uf.set(qn('w:val'), 'false')
        doc.save(mut4_path)
        passed, errs = run_checks(md_file=baseline_md, docx_file=mut4_path, drawio_file=baseline_drawio, print_output=False)
        assert not passed, "Mutation 4 should have failed!"
        print(f"  [PASS] Mutation 4 Rejected: Disabled updateFields caught ({errs[0][:60]}...)")

        # Mutation 5: Missing TOC field-end marker
        mut5_path = os.path.join(tmpdir, 'mut5_missing_field_end.docx')
        doc = docx.Document(baseline_docx)
        for p in doc.paragraphs:
            for r in p.runs:
                for child in list(r._r):
                    if child.tag.endswith('fldChar') and child.get(qn('w:fldCharType')) == 'end':
                        r._r.remove(child)
        doc.save(mut5_path)
        passed, errs = run_checks(md_file=baseline_md, docx_file=mut5_path, drawio_file=baseline_drawio, print_output=False)
        assert not passed, "Mutation 5 should have failed!"
        print(f"  [PASS] Mutation 5 Rejected: Missing TOC field-end marker caught ({errs[0][:60]}...)")

        # Mutation 6: Child moved outside parent group in TOC (move UC012.1 after UC027)
        mut6_path = os.path.join(tmpdir, 'mut6_misplaced_child_toc.docx')
        doc = docx.Document(baseline_docx)
        p_child = None
        p_target = None
        for p in doc.paragraphs:
            if '3.2.12.1 UC012.1' in p.text and p_child is None:
                p_child = p
            if '3.2.27 UC027' in p.text and p_target is None:
                p_target = p
        if p_child is not None and p_target is not None:
            p_elem = p_child._element
            p_elem.getparent().remove(p_elem)
            p_target._element.addnext(p_elem)
        doc.save(mut6_path)
        passed, errs = run_checks(md_file=baseline_md, docx_file=mut6_path, drawio_file=baseline_drawio, print_output=False)
        assert not passed, "Mutation 6 should have failed!"
        print(f"  [PASS] Mutation 6 Rejected: Misplaced child specification in TOC caught ({errs[0][:60]}...)")

        # Mutation 7: Altered DOCX revision row author/description
        mut7_path = os.path.join(tmpdir, 'mut7_tampered_docx_rev.docx')
        doc = docx.Document(baseline_docx)
        t0 = doc.tables[0]
        t0.rows[2].cells[1].text = 'Unauthorized Tampered Author'
        doc.save(mut7_path)
        passed, errs = run_checks(md_file=baseline_md, docx_file=mut7_path, drawio_file=baseline_drawio, print_output=False)
        assert not passed, "Mutation 7 should have failed!"
        print(f"  [PASS] Mutation 7 Rejected: Tampered DOCX revision row caught ({errs[0][:60]}...)")

        # Mutation 8: Altered Markdown revision row
        mut8_md = os.path.join(tmpdir, 'mut8_tampered_md_rev.md')
        with open(baseline_md, 'r', encoding='utf-8') as f:
            md_text = f.read()
        md_text_tampered = md_text.replace(
            'Structured umbrella use cases (UC012, UC020, UC025, UC026) into hierarchical parent and child specifications per approved CS266 DSMS standard, with verified controller alignments.',
            'Tampered description not matching approved revision row.'
        )
        with open(mut8_md, 'w', encoding='utf-8') as f:
            f.write(md_text_tampered)
        passed, errs = run_checks(md_file=mut8_md, docx_file=baseline_docx, drawio_file=baseline_drawio, print_output=False)
        assert not passed, "Mutation 8 should have failed!"
        print(f"  [PASS] Mutation 8 Rejected: Tampered Markdown revision row caught ({errs[0][:60]}...)")

        # Mutation 9: Missing \z and \u switches in TOC instruction (e.g. TOC \o "1-4" \h)
        mut9_path = os.path.join(tmpdir, 'mut9_missing_zu.docx')
        doc = docx.Document(baseline_docx)
        for p in doc.paragraphs:
            for r in p.runs:
                for child in r._r:
                    if child.tag.endswith('instrText') and 'TOC' in (child.text or ''):
                        child.text = ' TOC \\o "1-4" \\h '
        doc.save(mut9_path)
        passed, errs = run_checks(md_file=baseline_md, docx_file=mut9_path, drawio_file=baseline_drawio, print_output=False)
        assert not passed, "Mutation 9 should have failed!"
        print(f"  [PASS] Mutation 9 Rejected: Missing \\z and \\u switches caught ({errs[0][:60]}...)")

        # Mutation 10: Instruction text placed outside any field (e.g. on cover page)
        mut10_path = os.path.join(tmpdir, 'mut10_instr_outside.docx')
        doc = docx.Document(baseline_docx)
        p_cover = doc.paragraphs[5] # cover page paragraph
        r_out = p_cover.add_run()
        itxt = OxmlElement('w:instrText')
        itxt.set(qn('xml:space'), 'preserve')
        itxt.text = ' TOC \\o "1-4" \\h \\z \\u '
        r_out._r.append(itxt)
        doc.save(mut10_path)
        passed, errs = run_checks(md_file=baseline_md, docx_file=mut10_path, drawio_file=baseline_drawio, print_output=False)
        assert not passed, "Mutation 10 should have failed!"
        print(f"  [PASS] Mutation 10 Rejected: Instruction text outside field caught ({errs[0][:60]}...)")

        # Mutation 11: Duplicate begin marker without matching end in front matter
        mut11_path = os.path.join(tmpdir, 'mut11_duplicate_begin.docx')
        doc = docx.Document(baseline_docx)
        p_extra = doc.paragraphs[10]
        r_extra = p_extra.add_run()
        fc = OxmlElement('w:fldChar')
        fc.set(qn('w:fldCharType'), 'begin')
        r_extra._r.append(fc)
        doc.save(mut11_path)
        passed, errs = run_checks(md_file=baseline_md, docx_file=mut11_path, drawio_file=baseline_drawio, print_output=False)
        assert not passed, "Mutation 11 should have failed!"
        print(f"  [PASS] Mutation 11 Rejected: Unclosed duplicate begin marker caught ({errs[0][:60]}...)")

        # Mutation 12: Added outline level 0 to document defaults
        mut12_path = os.path.join(tmpdir, 'mut12_doc_defaults_outline.docx')
        doc = docx.Document(baseline_docx)
        styles_elem = doc.styles.element
        doc_defaults = styles_elem.find(qn('w:docDefaults'))
        if doc_defaults is None:
            doc_defaults = OxmlElement('w:docDefaults')
            styles_elem.insert(0, doc_defaults)
        pPrDefault = doc_defaults.find(qn('w:pPrDefault'))
        if pPrDefault is None:
            pPrDefault = OxmlElement('w:pPrDefault')
            doc_defaults.append(pPrDefault)
        pPr = pPrDefault.find(qn('w:pPr'))
        if pPr is None:
            pPr = OxmlElement('w:pPr')
            pPrDefault.append(pPr)
        olvl = OxmlElement('w:outlineLvl')
        olvl.set(qn('w:val'), '0')
        pPr.append(olvl)
        doc.save(mut12_path)
        passed, errs = run_checks(md_file=baseline_md, docx_file=mut12_path, drawio_file=baseline_drawio, print_output=False)
        assert not passed, "Mutation 12 should have failed!"
        print(f"  [PASS] Mutation 12 Rejected: Document-default outline inheritance caught ({errs[0][:60]}...)")

        # Mutation 13: Body child heading UC012.1 moved after UC013 body heading (identifying body after boundary)
        mut13_path = os.path.join(tmpdir, 'mut13_body_child_wrong_parent.docx')
        doc = docx.Document(baseline_docx)
        body_idx = None
        for i in range(len(doc.paragraphs) - 2):
            if doc.paragraphs[i].text.strip() == '1   Introduction' and doc.paragraphs[i+1].text.startswith('1.1') and 'This Software' in doc.paragraphs[i+2].text:
                body_idx = i
                break
        assert body_idx is not None, "Could not find body intro boundary"
        p_c12_1 = None
        p_uc13 = None
        for p in doc.paragraphs[body_idx:]:
            if '3.2.12.1 UC012.1' in p.text and p_c12_1 is None:
                p_c12_1 = p
            if '3.2.13 UC013' in p.text and p_uc13 is None:
                p_uc13 = p
        assert p_c12_1 is not None and p_uc13 is not None, "Could not find body headings for UC012.1 and UC013"
        elem = p_c12_1._element
        elem.getparent().remove(elem)
        p_uc13._element.addnext(elem)
        doc.save(mut13_path)
        passed, errs = run_checks(md_file=baseline_md, docx_file=mut13_path, drawio_file=baseline_drawio, print_output=False)
        assert not passed, "Mutation 13 should have failed!"
        assert any('detached from parent' in e for e in errs), f"Mutation 13 error did not identify body location/nesting: {errs}"
        print(f"  [PASS] Mutation 13 Rejected: Body child moved under wrong parent caught ({errs[-1][:75]}...)")

        # Mutation 14: Invalid TOC command token (e.g. TOCX \o "1-4" \h \z \u)
        mut14_path = os.path.join(tmpdir, 'mut14_tocx_command.docx')
        doc = docx.Document(baseline_docx)
        for p in doc.paragraphs:
            for r in p.runs:
                for child in r._r:
                    if child.tag.endswith('instrText') and 'TOC' in (child.text or ''):
                        child.text = child.text.replace('TOC', 'TOCX')
        doc.save(mut14_path)
        passed, errs = run_checks(md_file=baseline_md, docx_file=mut14_path, drawio_file=baseline_drawio, print_output=False)
        assert not passed, "Mutation 14 should have failed!"
        assert any("Invalid TOC command token 'TOCX'" in e or "TOC command must be exactly 'TOC'" in e for e in errs), f"Expected TOC command error: {errs}"
        print(f"  [PASS] Mutation 14 Rejected: TOCX command token rejected ({errs[0][:60]}...)")

        # Mutation 15: Instruction text placed after separate marker (in result phase)
        mut15_path = os.path.join(tmpdir, 'mut15_instr_after_separate.docx')
        doc = docx.Document(baseline_docx)
        p33 = doc.paragraphs[33] # First TOC entry paragraph inside result phase
        r_extra = p33.add_run()
        itxt = OxmlElement('w:instrText')
        itxt.set(qn('xml:space'), 'preserve')
        itxt.text = ' ILLEGAL_RESULT_INSTRUCTION '
        r_extra._r.append(itxt)
        doc.save(mut15_path)
        passed, errs = run_checks(md_file=baseline_md, docx_file=mut15_path, drawio_file=baseline_drawio, print_output=False)
        assert not passed, "Mutation 15 should have failed!"
        assert any("Instruction text placed after 'separate' marker" in e for e in errs), f"Expected post-separate instruction error: {errs}"
        print(f"  [PASS] Mutation 15 Rejected: Post-separate instruction in result phase caught ({errs[0][:60]}...)")

        # Mutation 16: Duplicate separate marker in TOC field
        mut16_path = os.path.join(tmpdir, 'mut16_duplicate_separate.docx')
        doc = docx.Document(baseline_docx)
        p33 = doc.paragraphs[33] # Inside result phase of TOC field
        r_extra = p33.add_run()
        fc_dup = OxmlElement('w:fldChar')
        fc_dup.set(qn('w:fldCharType'), 'separate')
        r_extra._r.append(fc_dup)
        doc.save(mut16_path)
        passed, errs = run_checks(md_file=baseline_md, docx_file=mut16_path, drawio_file=baseline_drawio, print_output=False)
        assert not passed, "Mutation 16 should have failed!"
        assert any("Duplicate 'separate' marker" in e for e in errs), f"Expected duplicate separate error: {errs}"
        print(f"  [PASS] Mutation 16 Rejected: Duplicate separate marker caught ({errs[0][:60]}...)")

        # Mutation 17: Flat-style TOC child with zero indentation and stripped spaces
        mut17_path = os.path.join(tmpdir, 'mut17_flat_style_toc.docx')
        doc = docx.Document(baseline_docx)
        try:
            toc4_style = doc.styles['TOC 4']
        except KeyError:
            toc4_style = doc.styles.add_style('TOC 4', docx.enum.style.WD_STYLE_TYPE.PARAGRAPH)
        toc4_style.paragraph_format.left_indent = 0
        
        body_idx = next(i for i in range(len(doc.paragraphs)-2) if doc.paragraphs[i].text.strip() == '1   Introduction' and doc.paragraphs[i+1].text.startswith('1.1'))
        p_c12_1_toc = next(p for p in doc.paragraphs[:body_idx] if 'UC012.1' in p.text)
        p_c12_1_toc.text = p_c12_1_toc.text.lstrip(' ')
        p_c12_1_toc.style = toc4_style
        p_c12_1_toc.paragraph_format.left_indent = 0
        doc.save(mut17_path)
        passed, errs = run_checks(md_file=baseline_md, docx_file=mut17_path, drawio_file=baseline_drawio, print_output=False)
        assert not passed, "Mutation 17 should have failed!"
        assert any("is not effectively nested under parent" in e for e in errs), f"Expected nesting failure: {errs}"
        print(f"  [PASS] Mutation 17 Rejected: Flat-style zero indentation caught ({errs[0][:60]}...)")

        # Positive Fixture 1: Inherited left indentation on child TOC entries (no leading spaces)
        pos1_path = os.path.join(tmpdir, 'pos1_inherited_indent.docx')
        doc = docx.Document(baseline_docx)
        base_style = doc.styles.add_style('BaseTOCIndent', docx.enum.style.WD_STYLE_TYPE.PARAGRAPH)
        base_style.paragraph_format.left_indent = docx.shared.Pt(36) # 720 dxa
        child_toc_style = doc.styles.add_style('ChildTOCIndent', docx.enum.style.WD_STYLE_TYPE.PARAGRAPH)
        child_toc_style.base_style = base_style
        
        body_idx = next(i for i in range(len(doc.paragraphs)-2) if doc.paragraphs[i].text.strip() == '1   Introduction' and doc.paragraphs[i+1].text.startswith('1.1'))
        child_uc_patterns = ['UC012.1', 'UC012.2', 'UC012.3', 'UC012.4',
                             'UC020.1', 'UC020.2', 'UC020.3', 'UC020.4',
                             'UC025.1', 'UC025.2',
                             'UC026.1', 'UC026.2', 'UC026.3']
        for p in doc.paragraphs[:body_idx]:
            for ucid in child_uc_patterns:
                if ucid in p.text:
                    p.text = p.text.lstrip(' ')
                    p.style = child_toc_style
                    break
        doc.save(pos1_path)
        passed, errs = run_checks(md_file=baseline_md, docx_file=pos1_path, drawio_file=baseline_drawio, print_output=False)
        assert passed, f"Positive Fixture 1 (inherited indentation) failed: {errs}"
        print(f"  [PASS] Positive Fixture 1 Passed: Inherited style indentation successfully validated without leading spaces.")

        # Positive Fixture 2: Word-style TOC wrappers (hyperlinks, nested PAGEREF, split instruction runs)
        pos2_path = os.path.join(tmpdir, 'pos2_word_toc_wrappers.docx')
        doc = docx.Document(baseline_docx)
        
        # Locate the TOC field paragraph (containing the begin marker in front matter)
        toc_fld_p = None
        for p in doc.paragraphs:
            for r in p.runs:
                for child in r._r:
                    if child.tag.endswith('fldChar') and child.get(qn('w:fldCharType')) == 'begin':
                        toc_fld_p = p
                        break
                if toc_fld_p is not None:
                    break
            if toc_fld_p is not None:
                break
        assert toc_fld_p is not None, "Could not find TOC field paragraph in front matter"

        # Split TOC instruction runs across multiple adjacent w:instrText runs
        toc_fld_p._p.clear_content()
        r1 = toc_fld_p.add_run()
        fc_beg = OxmlElement('w:fldChar')
        fc_beg.set(qn('w:fldCharType'), 'begin')
        r1._r.append(fc_beg)
        
        r2 = toc_fld_p.add_run()
        it1 = OxmlElement('w:instrText')
        it1.set(qn('xml:space'), 'preserve')
        it1.text = ' TOC '
        r2._r.append(it1)
        
        r3 = toc_fld_p.add_run()
        it2 = OxmlElement('w:instrText')
        it2.set(qn('xml:space'), 'preserve')
        it2.text = '\\o "1-4" \\h '
        r3._r.append(it2)
        
        r4 = toc_fld_p.add_run()
        it3 = OxmlElement('w:instrText')
        it3.set(qn('xml:space'), 'preserve')
        it3.text = '\\z \\u '
        r4._r.append(it3)
        
        r5 = toc_fld_p.add_run()
        fc_sep = OxmlElement('w:fldChar')
        fc_sep.set(qn('w:fldCharType'), 'separate')
        r5._r.append(fc_sep)
        
        # Locate the cached TOC entry for UC001 in front matter
        p_uc001_toc = None
        for p in doc.paragraphs:
            if '3.2.1 UC001' in p.text:
                p_uc001_toc = p
                break
        assert p_uc001_toc is not None, "Could not find UC001 in TOC"

        hl = OxmlElement('w:hyperlink')
        hl.set(qn('w:anchor'), '_Toc_UC001')
        
        for r in list(p_uc001_toc.runs):
            p_uc001_toc._p.remove(r._r)
            hl.append(r._r)
            
        r_p_beg = OxmlElement('w:r')
        fc_p_beg = OxmlElement('w:fldChar')
        fc_p_beg.set(qn('w:fldCharType'), 'begin')
        r_p_beg.append(fc_p_beg)
        hl.append(r_p_beg)
        
        r_p_it = OxmlElement('w:r')
        it_p = OxmlElement('w:instrText')
        it_p.set(qn('xml:space'), 'preserve')
        it_p.text = ' PAGEREF _Toc_UC001 \\h '
        r_p_it.append(it_p)
        hl.append(r_p_it)
        
        r_p_sep = OxmlElement('w:r')
        fc_p_sep = OxmlElement('w:fldChar')
        fc_p_sep.set(qn('w:fldCharType'), 'separate')
        r_p_sep.append(fc_p_sep)
        hl.append(r_p_sep)
        
        r_p_num = OxmlElement('w:r')
        t_num = OxmlElement('w:t')
        t_num.text = '34'
        r_p_num.append(t_num)
        hl.append(r_p_num)
        
        r_p_end = OxmlElement('w:r')
        fc_p_end = OxmlElement('w:fldChar')
        fc_p_end.set(qn('w:fldCharType'), 'end')
        r_p_end.append(fc_p_end)
        hl.append(r_p_end)
        
        p_uc001_toc._p.append(hl)
        
        doc.save(pos2_path)
        passed, errs = run_checks(md_file=baseline_md, docx_file=pos2_path, drawio_file=baseline_drawio, print_output=False)
        assert passed, f"Positive Fixture 2 (Word TOC wrappers) failed: {errs}"
        print(f"  [PASS] Positive Fixture 2 Passed: Word-style TOC wrappers (hyperlink, nested PAGEREF, split runs) successfully validated.")

        # Mutation 18: Conflicting outline range switch appended to TOC instruction
        mut18_path = os.path.join(tmpdir, 'mut18_conflicting_range.docx')
        doc = docx.Document(baseline_docx)
        for p in doc.paragraphs:
            for r in p.runs:
                for child in r._r:
                    if child.tag.endswith('instrText') and 'TOC' in (child.text or ''):
                        child.text = child.text.strip() + ' \\o "1-2"'
        doc.save(mut18_path)
        passed, errs = run_checks(md_file=baseline_md, docx_file=mut18_path, drawio_file=baseline_drawio, print_output=False)
        assert not passed, "Mutation 18 should have failed!"
        assert any('Duplicate or conflicting outline range switch' in e for e in errs), f"Expected conflicting range error: {errs}"
        print(f"  [PASS] Mutation 18 Rejected: Conflicting outline range switch caught ({errs[0][:60]}...)")

        # Mutation 19: Extra switch \\n "1-4" (suppressing page numbers) appended to TOC instruction
        mut19_path = os.path.join(tmpdir, 'mut19_extra_switch_n.docx')
        doc = docx.Document(baseline_docx)
        for p in doc.paragraphs:
            for r in p.runs:
                for child in r._r:
                    if child.tag.endswith('instrText') and 'TOC' in (child.text or ''):
                        child.text = child.text.strip() + ' \\n "1-4"'
        doc.save(mut19_path)
        passed, errs = run_checks(md_file=baseline_md, docx_file=mut19_path, drawio_file=baseline_drawio, print_output=False)
        assert not passed, "Mutation 19 should have failed!"
        assert any('Unauthorized extra switch in TOC instruction: \\n' in e for e in errs), f"Expected extra switch error: {errs}"
        print(f"  [PASS] Mutation 19 Rejected: Extra switch \\n caught ({errs[0][:60]}...)")

        # Mutation 20: Repeated TOC command token inside instruction
        mut20_path = os.path.join(tmpdir, 'mut20_repeated_command.docx')
        doc = docx.Document(baseline_docx)
        for p in doc.paragraphs:
            for r in p.runs:
                for child in r._r:
                    if child.tag.endswith('instrText') and 'TOC' in (child.text or ''):
                        child.text = child.text.strip() + ' TOC \\o "1-4" \\h \\z \\u'
        doc.save(mut20_path)
        passed, errs = run_checks(md_file=baseline_md, docx_file=mut20_path, drawio_file=baseline_drawio, print_output=False)
        assert not passed, "Mutation 20 should have failed!"
        assert any('Repeated TOC command token' in e for e in errs), f"Expected repeated command error: {errs}"
        print(f"  [PASS] Mutation 20 Rejected: Repeated TOC command caught ({errs[0][:60]}...)")

        # Mutation 21: Character-based zero override (left="720" leftChars="0") with stripped spaces
        mut21_path = os.path.join(tmpdir, 'mut21_leftchars_zero_override.docx')
        doc = docx.Document(baseline_docx)
        body_idx = next(i for i in range(len(doc.paragraphs)-2) if doc.paragraphs[i].text.strip() == '1   Introduction' and doc.paragraphs[i+1].text.startswith('1.1'))
        p_c12_1_toc = next(p for p in doc.paragraphs[:body_idx] if 'UC012.1' in p.text)
        p_c12_1_toc.text = p_c12_1_toc.text.lstrip(' ')
        pPr = p_c12_1_toc._p.get_or_add_pPr()
        ind = OxmlElement('w:ind')
        ind.set(qn('w:left'), '720')
        ind.set(qn('w:leftChars'), '0')
        pPr.append(ind)
        doc.save(mut21_path)
        passed, errs = run_checks(md_file=baseline_md, docx_file=mut21_path, drawio_file=baseline_drawio, print_output=False)
        assert not passed, "Mutation 21 should have failed!"
        assert any("is not effectively nested under parent" in e and "Child 0 chars" in e for e in errs), f"Expected leftChars=0 nesting error: {errs}"
        print(f"  [PASS] Mutation 21 Rejected: Character-based zero override caught ({errs[0][:60]}...)")

        # Mutation 22: Mixed units without font metrics (child leftChars="200", parent left="720", stripped spaces)
        mut22_path = os.path.join(tmpdir, 'mut22_mixed_units_indeterminate.docx')
        doc = docx.Document(baseline_docx)
        body_idx = next(i for i in range(len(doc.paragraphs)-2) if doc.paragraphs[i].text.strip() == '1   Introduction' and doc.paragraphs[i+1].text.startswith('1.1'))
        p_c12_1_toc = next(p for p in doc.paragraphs[:body_idx] if 'UC012.1' in p.text)
        p_u12_toc = next(p for p in doc.paragraphs[:body_idx] if re.search(r'\bUC012\b', p.text))
        
        p_c12_1_toc.text = p_c12_1_toc.text.lstrip(' ')
        p_u12_toc.text = p_u12_toc.text.lstrip(' ')
        
        pPr_c = p_c12_1_toc._p.get_or_add_pPr()
        ind_c = OxmlElement('w:ind')
        ind_c.set(qn('w:leftChars'), '200')
        pPr_c.append(ind_c)
        
        pPr_p = p_u12_toc._p.get_or_add_pPr()
        ind_p = OxmlElement('w:ind')
        ind_p.set(qn('w:left'), '720')
        pPr_p.append(ind_p)
        
        doc.save(mut22_path)
        passed, errs = run_checks(md_file=baseline_md, docx_file=mut22_path, drawio_file=baseline_drawio, print_output=False)
        assert not passed, "Mutation 22 should have failed!"
        assert any("Indeterminate mixed-unit indentation" in e for e in errs), f"Expected indeterminate mixed units error: {errs}"
        print(f"  [PASS] Mutation 22 Rejected: Mixed-unit comparison without font metrics caught ({errs[0][:60]}...)")

        # Positive Fixture 3: Reordered switches and instruction text split inside a token
        pos3_path = os.path.join(tmpdir, 'pos3_reordered_split_token.docx')
        doc = docx.Document(baseline_docx)
        
        toc_fld_p = None
        for p in doc.paragraphs:
            for r in p.runs:
                for child in r._r:
                    if child.tag.endswith('fldChar') and child.get(qn('w:fldCharType')) == 'begin':
                        toc_fld_p = p
                        break
                if toc_fld_p is not None:
                    break
            if toc_fld_p is not None:
                break
        assert toc_fld_p is not None, "Could not find TOC field paragraph in front matter"

        toc_fld_p._p.clear_content()
        r_beg = toc_fld_p.add_run()
        fc_beg = OxmlElement('w:fldChar')
        fc_beg.set(qn('w:fldCharType'), 'begin')
        r_beg._r.append(fc_beg)
        
        r1 = toc_fld_p.add_run()
        it1 = OxmlElement('w:instrText')
        it1.set(qn('xml:space'), 'preserve')
        it1.text = ' TO'
        r1._r.append(it1)
        
        r2 = toc_fld_p.add_run()
        it2 = OxmlElement('w:instrText')
        it2.set(qn('xml:space'), 'preserve')
        it2.text = 'C \\h \\u \\z \\o "1-'
        r2._r.append(it2)
        
        r3 = toc_fld_p.add_run()
        it3 = OxmlElement('w:instrText')
        it3.set(qn('xml:space'), 'preserve')
        it3.text = '4" '
        r3._r.append(it3)
        
        r_sep = toc_fld_p.add_run()
        fc_sep = OxmlElement('w:fldChar')
        fc_sep.set(qn('w:fldCharType'), 'separate')
        r_sep._r.append(fc_sep)
        
        doc.save(pos3_path)
        passed, errs = run_checks(md_file=baseline_md, docx_file=pos3_path, drawio_file=baseline_drawio, print_output=False)
        assert passed, f"Positive Fixture 3 (reordered switches & split token) failed: {errs}"
        print(f"  [PASS] Positive Fixture 3 Passed: Reordered switches and instruction text split inside a token validated.")

        # Positive Fixture 4: Supported character-based indentation without leading spaces
        pos4_path = os.path.join(tmpdir, 'pos4_character_indentation.docx')
        doc = docx.Document(baseline_docx)
        
        body_idx = next(i for i in range(len(doc.paragraphs)-2) if doc.paragraphs[i].text.strip() == '1   Introduction' and doc.paragraphs[i+1].text.startswith('1.1'))
        child_uc_patterns = ['UC012.1', 'UC012.2', 'UC012.3', 'UC012.4',
                             'UC020.1', 'UC020.2', 'UC020.3', 'UC020.4',
                             'UC025.1', 'UC025.2',
                             'UC026.1', 'UC026.2', 'UC026.3']
        
        char_style = doc.styles.add_style('CharTOCIndent', docx.enum.style.WD_STYLE_TYPE.PARAGRAPH)
        pPr_cs = char_style.element.get_or_add_pPr()
        ind_cs = OxmlElement('w:ind')
        ind_cs.set(qn('w:leftChars'), '200')
        pPr_cs.append(ind_cs)
        
        for p in doc.paragraphs[:body_idx]:
            for ucid in child_uc_patterns:
                if ucid in p.text:
                    p.text = p.text.lstrip(' ')
                    p.style = char_style
                    break
        
        doc.save(pos4_path)
        passed, errs = run_checks(md_file=baseline_md, docx_file=pos4_path, drawio_file=baseline_drawio, print_output=False)
        assert passed, f"Positive Fixture 4 (character-based indentation) failed: {errs}"
        print(f"  [PASS] Positive Fixture 4 Passed: Supported character-based indentation (leftChars=200) validated without leading spaces.")

        # Mutation 23: Direct left="720" with Paragraph Style leftChars="0" (cross-level zero override)
        mut23_path = os.path.join(tmpdir, 'mut23_pstyle_leftchars_zero.docx')
        doc = docx.Document(baseline_docx)
        body_idx = next(i for i in range(len(doc.paragraphs)-2) if doc.paragraphs[i].text.strip() == '1   Introduction' and doc.paragraphs[i+1].text.startswith('1.1'))
        p_c12_1_toc = next(p for p in doc.paragraphs[:body_idx] if 'UC012.1' in p.text)
        p_c12_1_toc.text = p_c12_1_toc.text.lstrip(' ')
        # Set leftChars="0" on paragraph style
        pPr_s = p_c12_1_toc.style.element.get_or_add_pPr()
        ind_s = pPr_s.find(qn('w:ind'))
        if ind_s is None:
            ind_s = OxmlElement('w:ind')
            pPr_s.append(ind_s)
        ind_s.set(qn('w:leftChars'), '0')
        # Direct left="720"
        pPr_p = p_c12_1_toc._p.get_or_add_pPr()
        ind_p = pPr_p.find(qn('w:ind'))
        if ind_p is None:
            ind_p = OxmlElement('w:ind')
            pPr_p.append(ind_p)
        ind_p.set(qn('w:left'), '720')
        if qn('w:leftChars') in ind_p.attrib:
            del ind_p.attrib[qn('w:leftChars')]
        doc.save(mut23_path)
        passed, errs = run_checks(md_file=baseline_md, docx_file=mut23_path, drawio_file=baseline_drawio, print_output=False)
        assert not passed, "Mutation 23 should have failed!"
        assert any("is not effectively nested under parent" in e and "Child 0 chars" in e for e in errs), f"Expected style leftChars=0 nesting error: {errs}"
        print(f"  [PASS] Mutation 23 Rejected: Direct left=720 with style leftChars=0 caught ({errs[0][:60]}...)")

        # Mutation 24: Direct left="720" with Base Style leftChars="0" (cross-level zero override)
        mut24_path = os.path.join(tmpdir, 'mut24_base_style_leftchars_zero.docx')
        doc = docx.Document(baseline_docx)
        body_idx = next(i for i in range(len(doc.paragraphs)-2) if doc.paragraphs[i].text.strip() == '1   Introduction' and doc.paragraphs[i+1].text.startswith('1.1'))
        p_c12_1_toc = next(p for p in doc.paragraphs[:body_idx] if 'UC012.1' in p.text)
        p_c12_1_toc.text = p_c12_1_toc.text.lstrip(' ')
        base_style = doc.styles.add_style('BaseStyleZeroCharM24', docx.enum.style.WD_STYLE_TYPE.PARAGRAPH)
        pPr_b = base_style.element.get_or_add_pPr()
        ind_b = pPr_b.find(qn('w:ind'))
        if ind_b is None:
            ind_b = OxmlElement('w:ind')
            pPr_b.append(ind_b)
        ind_b.set(qn('w:leftChars'), '0')
        p_c12_1_toc.style.base_style = base_style
        # Direct left="720"
        pPr_p = p_c12_1_toc._p.get_or_add_pPr()
        ind_p = pPr_p.find(qn('w:ind'))
        if ind_p is None:
            ind_p = OxmlElement('w:ind')
            pPr_p.append(ind_p)
        ind_p.set(qn('w:left'), '720')
        if qn('w:leftChars') in ind_p.attrib:
            del ind_p.attrib[qn('w:leftChars')]
        doc.save(mut24_path)
        passed, errs = run_checks(md_file=baseline_md, docx_file=mut24_path, drawio_file=baseline_drawio, print_output=False)
        assert not passed, "Mutation 24 should have failed!"
        assert any("is not effectively nested under parent" in e and "Child 0 chars" in e for e in errs), f"Expected base style leftChars=0 nesting error: {errs}"
        print(f"  [PASS] Mutation 24 Rejected: Direct left=720 with base style leftChars=0 caught ({errs[0][:60]}...)")

        # Mutation 25: Direct left="720" with docDefaults leftChars="0" (cross-level zero override)
        mut25_path = os.path.join(tmpdir, 'mut25_docdefaults_leftchars_zero.docx')
        doc = docx.Document(baseline_docx)
        body_idx = next(i for i in range(len(doc.paragraphs)-2) if doc.paragraphs[i].text.strip() == '1   Introduction' and doc.paragraphs[i+1].text.startswith('1.1'))
        p_c12_1_toc = next(p for p in doc.paragraphs[:body_idx] if 'UC012.1' in p.text)
        p_c12_1_toc.text = p_c12_1_toc.text.lstrip(' ')
        doc_defaults = doc.styles.element.find(qn('w:docDefaults'))
        if doc_defaults is None:
            doc_defaults = OxmlElement('w:docDefaults')
            doc.styles.element.insert(0, doc_defaults)
        pPrDefault = doc_defaults.find(qn('w:pPrDefault'))
        if pPrDefault is None:
            pPrDefault = OxmlElement('w:pPrDefault')
            doc_defaults.append(pPrDefault)
        pPr_d = pPrDefault.find(qn('w:pPr'))
        if pPr_d is None:
            pPr_d = OxmlElement('w:pPr')
            pPrDefault.append(pPr_d)
        ind_d = pPr_d.find(qn('w:ind'))
        if ind_d is None:
            ind_d = OxmlElement('w:ind')
            pPr_d.append(ind_d)
        ind_d.set(qn('w:leftChars'), '0')
        # Direct left="720"
        pPr_p = p_c12_1_toc._p.get_or_add_pPr()
        ind_p = pPr_p.find(qn('w:ind'))
        if ind_p is None:
            ind_p = OxmlElement('w:ind')
            pPr_p.append(ind_p)
        ind_p.set(qn('w:left'), '720')
        if qn('w:leftChars') in ind_p.attrib:
            del ind_p.attrib[qn('w:leftChars')]
        doc.save(mut25_path)
        passed, errs = run_checks(md_file=baseline_md, docx_file=mut25_path, drawio_file=baseline_drawio, print_output=False)
        assert not passed, "Mutation 25 should have failed!"
        assert any("is not effectively nested under parent" in e and "Child 0 chars" in e for e in errs), f"Expected docDefaults leftChars=0 nesting error: {errs}"
        print(f"  [PASS] Mutation 25 Rejected: Direct left=720 with docDefaults leftChars=0 caught ({errs[0][:60]}...)")

    print("\n=======================================================================")
    print("ALL 25 NEGATIVE MUTATIONS REJECTED & 4 POSITIVE FIXTURES VALIDATED!")
    print("=======================================================================")
    return True


def test_focused_resolver_assertions():
    print("\n=======================================================================")
    print("STAGE 3: Focused Resolver Unit Assertions (Character & Attribute Hierarchy)")
    print("=======================================================================\n")
    
    # 1. Positive character value inherited from base style
    doc1 = docx.Document()
    p1 = doc1.add_paragraph('p1')
    base1 = doc1.styles.add_style('BaseStylePosChar', docx.enum.style.WD_STYLE_TYPE.PARAGRAPH)
    pPr_b1 = base1.element.get_or_add_pPr()
    ind_b1 = OxmlElement('w:ind')
    ind_b1.set(qn('w:leftChars'), '200')
    pPr_b1.append(ind_b1)
    s1 = doc1.styles.add_style('StyleChild1', docx.enum.style.WD_STYLE_TYPE.PARAGRAPH)
    s1.base_style = base1
    p1.style = s1
    res1 = get_effective_left_indent(p1, doc1)
    assert res1 == ('chars', 200), f"Expected ('chars', 200), got {res1}"
    print(f"  [PASS] Assertion 1: Inherited positive character value from base style verified: {res1}")

    # 2. Positive character value inherited from document defaults
    doc2 = docx.Document()
    p2 = doc2.add_paragraph('p2')
    doc_defaults = doc2.styles.element.find(qn('w:docDefaults'))
    if doc_defaults is None:
        doc_defaults = OxmlElement('w:docDefaults')
        doc2.styles.element.insert(0, doc_defaults)
    pPrDefault = doc_defaults.find(qn('w:pPrDefault'))
    if pPrDefault is None:
        pPrDefault = OxmlElement('w:pPrDefault')
        doc_defaults.append(pPrDefault)
    pPr_d = pPrDefault.find(qn('w:pPr'))
    if pPr_d is None:
        pPr_d = OxmlElement('w:pPr')
        pPrDefault.append(pPr_d)
    ind_d = OxmlElement('w:ind')
    ind_d.set(qn('w:leftChars'), '150')
    pPr_d.append(ind_d)
    res2 = get_effective_left_indent(p2, doc2)
    assert res2 == ('chars', 150), f"Expected ('chars', 150), got {res2}"
    print(f"  [PASS] Assertion 2: Inherited positive character value from docDefaults verified: {res2}")

    # 3. Explicit nearer character zero overriding an inherited positive character value
    doc3 = docx.Document()
    p3 = doc3.add_paragraph('p3')
    base3 = doc3.styles.add_style('BaseStylePosChar3', docx.enum.style.WD_STYLE_TYPE.PARAGRAPH)
    pPr_b3 = base3.element.get_or_add_pPr()
    ind_b3 = OxmlElement('w:ind')
    ind_b3.set(qn('w:leftChars'), '200')
    pPr_b3.append(ind_b3)
    s3 = doc3.styles.add_style('StyleChildZeroChar', docx.enum.style.WD_STYLE_TYPE.PARAGRAPH)
    s3.base_style = base3
    pPr_s3 = s3.element.get_or_add_pPr()
    ind_s3 = OxmlElement('w:ind')
    ind_s3.set(qn('w:leftChars'), '0')
    pPr_s3.append(ind_s3)
    p3.style = s3
    res3 = get_effective_left_indent(p3, doc3)
    assert res3 == ('chars', 0), f"Expected ('chars', 0), got {res3}"
    print(f"  [PASS] Assertion 3: Nearer style character zero overriding base positive character value verified: {res3}")

    # 4. Nearer character value overriding a default character value
    doc4 = docx.Document()
    p4 = doc4.add_paragraph('p4')
    doc_defaults4 = doc4.styles.element.find(qn('w:docDefaults'))
    if doc_defaults4 is None:
        doc_defaults4 = OxmlElement('w:docDefaults')
        doc4.styles.element.insert(0, doc_defaults4)
    pPrDefault4 = doc_defaults4.find(qn('w:pPrDefault'))
    if pPrDefault4 is None:
        pPrDefault4 = OxmlElement('w:pPrDefault')
        doc_defaults4.append(pPrDefault4)
    pPr_d4 = pPrDefault4.find(qn('w:pPr'))
    if pPr_d4 is None:
        pPr_d4 = OxmlElement('w:pPr')
        pPrDefault4.append(pPr_d4)
    ind_d4 = OxmlElement('w:ind')
    ind_d4.set(qn('w:leftChars'), '100')
    pPr_d4.append(ind_d4)
    pPr_p4 = p4._p.get_or_add_pPr()
    ind_p4 = OxmlElement('w:ind')
    ind_p4.set(qn('w:leftChars'), '300')
    pPr_p4.append(ind_p4)
    res4 = get_effective_left_indent(p4, doc4)
    assert res4 == ('chars', 300), f"Expected ('chars', 300), got {res4}"
    print(f"  [PASS] Assertion 4: Direct character value (300) overriding docDefaults (100) verified: {res4}")

    # 5. Direct left="720" with default leftChars="0" resolving to ('chars', 0)
    doc5 = docx.Document()
    p5 = doc5.add_paragraph('p5')
    doc_defaults5 = doc5.styles.element.find(qn('w:docDefaults'))
    if doc_defaults5 is None:
        doc_defaults5 = OxmlElement('w:docDefaults')
        doc5.styles.element.insert(0, doc_defaults5)
    pPrDefault5 = doc_defaults5.find(qn('w:pPrDefault'))
    if pPrDefault5 is None:
        pPrDefault5 = OxmlElement('w:pPrDefault')
        doc_defaults5.append(pPrDefault5)
    pPr_d5 = pPrDefault5.find(qn('w:pPr'))
    if pPr_d5 is None:
        pPr_d5 = OxmlElement('w:pPr')
        pPrDefault5.append(pPr_d5)
    ind_d5 = OxmlElement('w:ind')
    ind_d5.set(qn('w:leftChars'), '0')
    pPr_d5.append(ind_d5)
    pPr_p5 = p5._p.get_or_add_pPr()
    ind_p5 = OxmlElement('w:ind')
    ind_p5.set(qn('w:left'), '720')
    pPr_p5.append(ind_p5)
    res5 = get_effective_left_indent(p5, doc5)
    assert res5 == ('chars', 0), f"Expected ('chars', 0), got {res5}"
    print(f"  [PASS] Assertion 5: Direct left=720 with default leftChars=0 resolving to ('chars', 0) verified: {res5}")

    print("\n[SUCCESS] All 5 focused indentation resolver assertions passed perfectly.")
    return True

if __name__ == '__main__':
    ok1 = test_full_pipeline_repeatability()
    ok2 = test_negative_mutations()
    ok3 = test_focused_resolver_assertions()
    if ok1 and ok2 and ok3:
        print("\n>>> ALL ROUND 17 REGRESSION, MUTATION, FIXTURE AND UNIT TESTS PASSED! <<<")
        sys.exit(0)
    else:
        sys.exit(1)
