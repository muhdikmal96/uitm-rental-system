<?php

namespace App\Services;

use Illuminate\Support\Collection;
use ZipArchive;

class GovernanceExcelExporter
{
    /**
     * Build a styled native .xlsx file in a temporary path and return its path.
     *
     * @param  array<string, int>  $metrics
     */
    public function build(string $periodLabel, array $metrics, Collection $properties, Collection $reports): string
    {
        $tempPath = tempnam(sys_get_temp_dir(), 'urhp_gov_') . '.xlsx';
        $zip = new ZipArchive();

        if ($zip->open($tempPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            throw new \RuntimeException('Failed to create XLSX archive.');
        }

        $zip->addFromString('[Content_Types].xml', $this->contentTypesXml());
        $zip->addFromString('_rels/.rels', $this->relsXml());
        $zip->addFromString('xl/workbook.xml', $this->workbookXml());
        $zip->addFromString('xl/_rels/workbook.xml.rels', $this->workbookRelsXml());
        $zip->addFromString('xl/styles.xml', $this->stylesXml());
        $zip->addFromString('xl/worksheets/sheet1.xml', $this->sheetXml($periodLabel, $metrics, $properties, $reports));

        $zip->close();

        return $tempPath;
    }

    protected function sanitize(?string $value): string
    {
        $str = (string) ($value ?? '');
        if ($str !== '' && in_array($str[0], ['=', '+', '-', '@', "\t", "\r"], true)) {
            $str = "'" . $str;
        }
        return htmlspecialchars($str, ENT_XML1 | ENT_QUOTES, 'UTF-8');
    }

    protected function cellStr(string $ref, ?string $value, int $style = 0): string
    {
        $safe = $this->sanitize($value);
        return "<c r=\"{$ref}\" t=\"inlineStr\" s=\"{$style}\"><is><t>{$safe}</t></is></c>";
    }

    protected function cellNum(string $ref, int|float $value, int $style = 0): string
    {
        return "<c r=\"{$ref}\" s=\"{$style}\"><v>{$value}</v></c>";
    }

    protected function sheetXml(string $periodLabel, array $metrics, Collection $properties, Collection $reports): string
    {
        $rows = [];
        $merges = [];
        $r = 1;

        // Row 1: Main Title Banner (A1:H1)
        $rows[] = "<row r=\"{$r}\" ht=\"30\" customHeight=\"1\">"
            . $this->cellStr("A{$r}", 'UNIT RESIDENSI & HOSPITALITI PELAJAR (URHP) — GOVERNANCE REPORT', 1)
            . $this->cellStr("B{$r}", '', 1) . $this->cellStr("C{$r}", '', 1) . $this->cellStr("D{$r}", '', 1)
            . $this->cellStr("E{$r}", '', 1) . $this->cellStr("F{$r}", '', 1) . $this->cellStr("G{$r}", '', 1)
            . $this->cellStr("H{$r}", '', 1)
            . '</row>';
        $merges[] = "A{$r}:H{$r}";
        $r++;

        // Row 2: Subtitle / Period Banner (A2:H2)
        $subtitle = "UiTM Cawangan Melaka Kampus Jasin   |   Period: {$periodLabel}   |   Generated: " . now('Asia/Kuala_Lumpur')->format('d M Y, h:i A');
        $rows[] = "<row r=\"{$r}\" ht=\"22\" customHeight=\"1\">"
            . $this->cellStr("A{$r}", $subtitle, 2)
            . $this->cellStr("B{$r}", '', 2) . $this->cellStr("C{$r}", '', 2) . $this->cellStr("D{$r}", '', 2)
            . $this->cellStr("E{$r}", '', 2) . $this->cellStr("F{$r}", '', 2) . $this->cellStr("G{$r}", '', 2)
            . $this->cellStr("H{$r}", '', 2)
            . '</row>';
        $merges[] = "A{$r}:H{$r}";
        $r += 2;

        // Section 1: Executive Summary
        $rows[] = "<row r=\"{$r}\" ht=\"24\" customHeight=\"1\">"
            . $this->cellStr("A{$r}", '1. EXECUTIVE SUMMARY', 3)
            . $this->cellStr("B{$r}", '', 3) . $this->cellStr("C{$r}", '', 3)
            . '</row>';
        $merges[] = "A{$r}:C{$r}";
        $r++;

        $rows[] = "<row r=\"{$r}\" ht=\"22\" customHeight=\"1\">"
            . $this->cellStr("A{$r}", 'Governance Metric', 4)
            . $this->cellStr("B{$r}", '', 4)
            . $this->cellStr("C{$r}", 'Total Count', 5)
            . '</row>';
        $merges[] = "A{$r}:B{$r}";
        $r++;

        $idx = 0;
        foreach ($metrics as $label => $count) {
            $styleText = ($idx % 2 === 0) ? 6 : 7;
            $styleNum = ($idx % 2 === 0) ? 8 : 9;
            $rows[] = "<row r=\"{$r}\" ht=\"20\" customHeight=\"1\">"
                . $this->cellStr("A{$r}", $label, $styleText)
                . $this->cellStr("B{$r}", '', $styleText)
                . $this->cellNum("C{$r}", (int) $count, $styleNum)
                . '</row>';
            $merges[] = "A{$r}:B{$r}";
            $r++;
            $idx++;
        }

        $r++;

        // Section 2: Registered Off-Campus Properties
        $rows[] = "<row r=\"{$r}\" ht=\"24\" customHeight=\"1\">"
            . $this->cellStr("A{$r}", '2. REGISTERED OFF-CAMPUS PROPERTIES (' . $properties->count() . ')', 3)
            . $this->cellStr("B{$r}", '', 3) . $this->cellStr("C{$r}", '', 3) . $this->cellStr("D{$r}", '', 3)
            . $this->cellStr("E{$r}", '', 3) . $this->cellStr("F{$r}", '', 3) . $this->cellStr("G{$r}", '', 3)
            . $this->cellStr("H{$r}", '', 3)
            . '</row>';
        $merges[] = "A{$r}:H{$r}";
        $r++;

        $rows[] = "<row r=\"{$r}\" ht=\"22\" customHeight=\"1\">"
            . $this->cellStr("A{$r}", 'ID', 5)
            . $this->cellStr("B{$r}", 'Property Title', 4)
            . $this->cellStr("C{$r}", 'Address', 4)
            . $this->cellStr("D{$r}", 'Monthly Rent (RM)', 5)
            . $this->cellStr("E{$r}", 'Status', 5)
            . $this->cellStr("F{$r}", 'Archived', 5)
            . $this->cellStr("G{$r}", 'Landlord Name', 4)
            . $this->cellStr("H{$r}", 'Active Tenants', 5)
            . '</row>';
        $r++;

        if ($properties->isEmpty()) {
            $rows[] = "<row r=\"{$r}\" ht=\"20\" customHeight=\"1\">"
                . $this->cellStr("A{$r}", "No properties registered for {$periodLabel}.", 6)
                . $this->cellStr("B{$r}", '', 6) . $this->cellStr("C{$r}", '', 6) . $this->cellStr("D{$r}", '', 6)
                . $this->cellStr("E{$r}", '', 6) . $this->cellStr("F{$r}", '', 6) . $this->cellStr("G{$r}", '', 6)
                . $this->cellStr("H{$r}", '', 6)
                . '</row>';
            $merges[] = "A{$r}:H{$r}";
            $r++;
        } else {
            foreach ($properties->values() as $i => $prop) {
                $st = ($i % 2 === 0) ? 6 : 7;
                $sc = ($i % 2 === 0) ? 8 : 9;
                $sr = ($i % 2 === 0) ? 10 : 11;
                $rows[] = "<row r=\"{$r}\" ht=\"21\" customHeight=\"1\">"
                    . $this->cellNum("A{$r}", (int) $prop->id, $sc)
                    . $this->cellStr("B{$r}", $prop->title, $st)
                    . $this->cellStr("C{$r}", $prop->address, $st)
                    . $this->cellNum("D{$r}", (float) $prop->monthly_rent, $sr)
                    . $this->cellStr("E{$r}", strtoupper((string) $prop->status), $sc)
                    . $this->cellStr("F{$r}", $prop->archived_at ? 'Yes' : 'No', $sc)
                    . $this->cellStr("G{$r}", $prop->landlord?->name ?? 'Unknown', $st)
                    . $this->cellNum("H{$r}", (int) ($prop->active_tenants_count ?? 0), $sc)
                    . '</row>';
                $r++;
            }
        }

        $r++;

        // Section 3: Landlord Incident Reports
        $rows[] = "<row r=\"{$r}\" ht=\"24\" customHeight=\"1\">"
            . $this->cellStr("A{$r}", '3. LANDLORD INCIDENT & COMPLIANCE REPORTS (' . $reports->count() . ')', 3)
            . $this->cellStr("B{$r}", '', 3) . $this->cellStr("C{$r}", '', 3) . $this->cellStr("D{$r}", '', 3)
            . $this->cellStr("E{$r}", '', 3) . $this->cellStr("F{$r}", '', 3) . $this->cellStr("G{$r}", '', 3)
            . $this->cellStr("H{$r}", '', 3)
            . '</row>';
        $merges[] = "A{$r}:H{$r}";
        $r++;

        $rows[] = "<row r=\"{$r}\" ht=\"22\" customHeight=\"1\">"
            . $this->cellStr("A{$r}", 'Ref #', 5)
            . $this->cellStr("B{$r}", 'Reference ID', 4)
            . $this->cellStr("C{$r}", 'Category', 4)
            . $this->cellStr("D{$r}", 'Status', 5)
            . $this->cellStr("E{$r}", 'Landlord Name', 4)
            . $this->cellStr("F{$r}", 'Property Title', 4)
            . $this->cellStr("G{$r}", 'Submitted Date', 5)
            . $this->cellStr("H{$r}", 'Resolution', 4)
            . '</row>';
        $r++;

        if ($reports->isEmpty()) {
            $rows[] = "<row r=\"{$r}\" ht=\"20\" customHeight=\"1\">"
                . $this->cellStr("A{$r}", "No incident reports filed for {$periodLabel}.", 6)
                . $this->cellStr("B{$r}", '', 6) . $this->cellStr("C{$r}", '', 6) . $this->cellStr("D{$r}", '', 6)
                . $this->cellStr("E{$r}", '', 6) . $this->cellStr("F{$r}", '', 6) . $this->cellStr("G{$r}", '', 6)
                . $this->cellStr("H{$r}", '', 6)
                . '</row>';
            $merges[] = "A{$r}:H{$r}";
            $r++;
        } else {
            foreach ($reports->values() as $i => $rep) {
                $st = ($i % 2 === 0) ? 6 : 7;
                $sc = ($i % 2 === 0) ? 8 : 9;
                $rows[] = "<row r=\"{$r}\" ht=\"21\" customHeight=\"1\">"
                    . $this->cellNum("A{$r}", $i + 1, $sc)
                    . $this->cellStr("B{$r}", (string) $rep->reference, $st)
                    . $this->cellStr("C{$r}", ucwords(str_replace('_', ' ', (string) $rep->category)), $st)
                    . $this->cellStr("D{$r}", strtoupper(str_replace('_', ' ', (string) $rep->status)), $sc)
                    . $this->cellStr("E{$r}", $rep->landlord?->name ?? 'Unknown', $st)
                    . $this->cellStr("F{$r}", $rep->property?->title ?? 'General Account Report', $st)
                    . $this->cellStr("G{$r}", $rep->submitted_at ? $rep->submitted_at->format('d M Y, h:i A') : '-', $sc)
                    . $this->cellStr("H{$r}", $rep->resolution_action ? ucwords(str_replace('_', ' ', (string) $rep->resolution_action)) : 'Pending', $st)
                    . '</row>';
                $r++;
            }
        }

        $mergeXml = '';
        if (!empty($merges)) {
            $mergeXml = '<mergeCells count="' . count($merges) . '">';
            foreach ($merges as $ref) {
                $mergeXml .= "<mergeCell ref=\"{$ref}\"/>";
            }
            $mergeXml .= '</mergeCells>';
        }

        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            . '<sheetViews><sheetView workbookViewId="0"/></sheetViews>'
            . '<sheetFormatPr defaultRowHeight="20"/>'
            . '<cols>'
            . '<col min="1" max="1" width="10" customWidth="1"/>'
            . '<col min="2" max="2" width="32" customWidth="1"/>'
            . '<col min="3" max="3" width="38" customWidth="1"/>'
            . '<col min="4" max="4" width="20" customWidth="1"/>'
            . '<col min="5" max="5" width="22" customWidth="1"/>'
            . '<col min="6" max="6" width="24" customWidth="1"/>'
            . '<col min="7" max="7" width="26" customWidth="1"/>'
            . '<col min="8" max="8" width="18" customWidth="1"/>'
            . '</cols>'
            . '<sheetData>' . implode('', $rows) . '</sheetData>'
            . $mergeXml
            . '</worksheet>';
    }

    protected function stylesXml(): string
    {
        // Styles index:
        // 0: default
        // 1: Main Title (Teal #062C30 bg, white bold 13pt)
        // 2: Subtitle (Ice Mint #EEF8F7 bg, teal italic 10pt)
        // 3: Section Header (#0B6B6E bg, white bold 11pt)
        // 4: Table Header Left (#062C30 bg, white bold 10pt, border)
        // 5: Table Header Center (#062C30 bg, white bold 10pt, border)
        // 6: Data Left Even (white bg, border)
        // 7: Data Left Odd (#F4FBFB bg, border)
        // 8: Data Center Even (white bg, border)
        // 9: Data Center Odd (#F4FBFB bg, border)
        // 10: Currency Right Even (#,##0.00, white bg, border)
        // 11: Currency Right Odd (#,##0.00, #F4FBFB bg, border)
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            . '<numFmts count="1">'
            . '<numFmt numFmtId="164" formatCode="#,##0.00"/>'
            . '</numFmts>'
            . '<fonts count="5">'
            . '<font><sz val="10"/><color rgb="FF0F172A"/><name val="Calibri"/></font>'
            . '<font><b/><sz val="13"/><color rgb="FFFFFFFF"/><name val="Calibri"/></font>'
            . '<font><i/><sz val="10"/><color rgb="FF0B6B6E"/><name val="Calibri"/></font>'
            . '<font><b/><sz val="11"/><color rgb="FFFFFFFF"/><name val="Calibri"/></font>'
            . '<font><b/><sz val="10"/><color rgb="FFFFFFFF"/><name val="Calibri"/></font>'
            . '</fonts>'
            . '<fills count="6">'
            . '<fill><patternFill patternType="none"/></fill>'
            . '<fill><patternFill patternType="gray125"/></fill>'
            . '<fill><patternFill patternType="solid"><fgColor rgb="FF062C30"/></patternFill></fill>'
            . '<fill><patternFill patternType="solid"><fgColor rgb="FFEEF8F7"/></patternFill></fill>'
            . '<fill><patternFill patternType="solid"><fgColor rgb="FF0B6B6E"/></patternFill></fill>'
            . '<fill><patternFill patternType="solid"><fgColor rgb="FFF4FBFB"/></patternFill></fill>'
            . '</fills>'
            . '<borders count="2">'
            . '<border><left/><right/><top/><bottom/><diagonal/></border>'
            . '<border>'
            . '<left style="thin"><color rgb="FFD7EAE7"/></left>'
            . '<right style="thin"><color rgb="FFD7EAE7"/></right>'
            . '<top style="thin"><color rgb="FFD7EAE7"/></top>'
            . '<bottom style="thin"><color rgb="FFD7EAE7"/></bottom>'
            . '<diagonal/>'
            . '</border>'
            . '</borders>'
            . '<cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>'
            . '<cellXfs count="12">'
            . '<xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/>'
            . '<xf numFmtId="0" fontId="1" fillId="2" borderId="0" xfId="0" applyFont="1" applyFill="1" applyAlignment="1"><alignment horizontal="left" vertical="center"/></xf>'
            . '<xf numFmtId="0" fontId="2" fillId="3" borderId="0" xfId="0" applyFont="1" applyFill="1" applyAlignment="1"><alignment horizontal="left" vertical="center"/></xf>'
            . '<xf numFmtId="0" fontId="3" fillId="4" borderId="0" xfId="0" applyFont="1" applyFill="1" applyAlignment="1"><alignment horizontal="left" vertical="center"/></xf>'
            . '<xf numFmtId="0" fontId="4" fillId="2" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="left" vertical="center"/></xf>'
            . '<xf numFmtId="0" fontId="4" fillId="2" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            . '<xf numFmtId="0" fontId="0" fillId="0" borderId="1" xfId="0" applyBorder="1" applyAlignment="1"><alignment horizontal="left" vertical="center" wrapText="1"/></xf>'
            . '<xf numFmtId="0" fontId="0" fillId="5" borderId="1" xfId="0" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="left" vertical="center" wrapText="1"/></xf>'
            . '<xf numFmtId="0" fontId="0" fillId="0" borderId="1" xfId="0" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            . '<xf numFmtId="0" fontId="0" fillId="5" borderId="1" xfId="0" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            . '<xf numFmtId="164" fontId="0" fillId="0" borderId="1" xfId="0" applyNumberFormat="1" applyBorder="1" applyAlignment="1"><alignment horizontal="right" vertical="center"/></xf>'
            . '<xf numFmtId="164" fontId="0" fillId="5" borderId="1" xfId="0" applyNumberFormat="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="right" vertical="center"/></xf>'
            . '</cellXfs>'
            . '</styleSheet>';
    }

    protected function contentTypesXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
            . '<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
            . '<Default Extension="xml" ContentType="application/xml"/>'
            . '<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>'
            . '<Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>'
            . '<Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>'
            . '</Types>';
    }

    protected function relsXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>'
            . '</Relationships>';
    }

    protected function workbookXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
            . '<sheets><sheet name="Governance Report" sheetId="1" r:id="rId1"/></sheets>'
            . '</workbook>';
    }

    protected function workbookRelsXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>'
            . '<Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>'
            . '</Relationships>';
    }
}
