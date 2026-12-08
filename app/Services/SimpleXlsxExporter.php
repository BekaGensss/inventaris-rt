<?php

namespace App\Services;

use Illuminate\Support\LazyCollection;

class SimpleXlsxExporter
{
    /**
     * Build a real OOXML .xlsx binary without requiring ext-zip.
     */
    public function build(LazyCollection $items, int $totalCount, int $totalUnits, string $printedAt): string
    {
        $esc = static fn (?string $val): string => htmlspecialchars((string) $val, ENT_XML1 | ENT_QUOTES, 'UTF-8');

        $rowsXml = '';

        // Row 1: Title
        $rowsXml .= '<row r="1" ht="26" customHeight="1">'
            . '<c r="A1" t="inlineStr" s="1"><is><t>' . $esc('LAPORAN INVENTARIS BAGIAN RUMAH TANGGA (RT)') . '</t></is></c>'
            . '</row>';

        // Row 2: Subtitle
        $rowsXml .= '<row r="2" ht="18" customHeight="1">'
            . '<c r="A2" t="inlineStr" s="2"><is><t>' . $esc("Dicetak pada: {$printedAt} | Total Jenis Barang: {$totalCount} | Total Unit: {$totalUnits}") . '</t></is></c>'
            . '</row>';

        // Row 4: Table Headers
        $headers = [
            'No', 'Kode Barang', 'Nama Barang', 'Kategori', 'Lokasi Ruangan',
            'Jumlah', 'Satuan', 'Kondisi', 'Tgl Dicatat', 'Dicatat Oleh',
            'Metode', 'Catatan / Keterangan',
        ];

        $rowsXml .= '<row r="4" ht="26" customHeight="1">';
        foreach ($headers as $colIdx => $title) {
            $col = $this->colLetter($colIdx);
            $rowsXml .= '<c r="' . $col . '4" t="inlineStr" s="3"><is><t>' . $esc($title) . '</t></is></c>';
        }
        $rowsXml .= '</row>';

        // Data Rows starting at Row 5
        $rowNum = 5;
        $no = 0;
        foreach ($items as $item) {
            $no++;
            $condStyle = match ($item->condition) {
                'baik' => 6,
                'perlu_servis' => 7,
                'rusak_berat' => 8,
                default => 5,
            };

            $cells = [
                ['n', (string) $no, 5],
                ['s', (string) $item->code, 9],
                ['s', (string) $item->name, 4],
                ['s', (string) ($item->category?->name ?? ''), 4],
                ['s', (string) ($item->location?->name ?? ''), 4],
                ['n', (string) ((int) $item->quantity), 5],
                ['s', (string) $item->unit, 5],
                ['s', (string) $item->conditionLabel(), $condStyle],
                ['s', (string) ($item->recorded_at?->format('d/m/Y') ?? ''), 5],
                ['s', (string) ($item->creator?->name ?? ''), 4],
                ['s', $item->ai_detected ? 'Auto-Scan' : 'Manual', 5],
                ['s', (string) ($item->description ?? ''), 4],
            ];

            $rowsXml .= '<row r="' . $rowNum . '" ht="24" customHeight="1">';
            foreach ($cells as $colIdx => [$type, $val, $style]) {
                $ref = $this->colLetter($colIdx) . $rowNum;
                if ($type === 'n') {
                    $rowsXml .= '<c r="' . $ref . '" s="' . $style . '"><v>' . $val . '</v></c>';
                } else {
                    $rowsXml .= '<c r="' . $ref . '" t="inlineStr" s="' . $style . '"><is><t>' . $esc($val) . '</t></is></c>';
                }
            }
            $rowsXml .= '</row>';
            $rowNum++;
        }

        // Summary Row
        $rowsXml .= '<row r="' . $rowNum . '" ht="24" customHeight="1">'
            . '<c r="A' . $rowNum . '" t="inlineStr" s="10"><is><t>TOTAL KESELURUHAN</t></is></c>'
            . '<c r="B' . $rowNum . '" s="10"/><c r="C' . $rowNum . '" s="10"/><c r="D' . $rowNum . '" s="10"/><c r="E' . $rowNum . '" s="10"/>'
            . '<c r="F' . $rowNum . '" s="10"><v>' . $totalUnits . '</v></c>'
            . '<c r="G' . $rowNum . '" t="inlineStr" s="10"><is><t>Unit</t></is></c>'
            . '<c r="H' . $rowNum . '" s="10"/><c r="I' . $rowNum . '" s="10"/><c r="J' . $rowNum . '" s="10"/><c r="K' . $rowNum . '" s="10"/><c r="L' . $rowNum . '" s="10"/>'
            . '</row>';

        $sheetXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            . '<cols>'
            . '<col min="1" max="1" width="6" customWidth="1"/>'
            . '<col min="2" max="2" width="16" customWidth="1"/>'
            . '<col min="3" max="3" width="32" customWidth="1"/>'
            . '<col min="4" max="4" width="28" customWidth="1"/>'
            . '<col min="5" max="5" width="28" customWidth="1"/>'
            . '<col min="6" max="6" width="10" customWidth="1"/>'
            . '<col min="7" max="7" width="10" customWidth="1"/>'
            . '<col min="8" max="8" width="16" customWidth="1"/>'
            . '<col min="9" max="9" width="15" customWidth="1"/>'
            . '<col min="10" max="10" width="24" customWidth="1"/>'
            . '<col min="11" max="11" width="13" customWidth="1"/>'
            . '<col min="12" max="12" width="44" customWidth="1"/>'
            . '</cols>'
            . '<sheetData>' . $rowsXml . '</sheetData>'
            . '<mergeCells count="3">'
            . '<mergeCell ref="A1:L1"/>'
            . '<mergeCell ref="A2:L2"/>'
            . '<mergeCell ref="A' . $rowNum . ':E' . $rowNum . '"/>'
            . '</mergeCells>'
            . '</worksheet>';

        $stylesXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            . '<fonts count="6">'
            . '<font><sz val="10"/><color rgb="FF09090B"/><name val="Calibri"/></font>'
            . '<font><b/><sz val="14"/><color rgb="FF09090B"/><name val="Calibri"/></font>'
            . '<font><i/><sz val="10"/><color rgb="FF52525B"/><name val="Calibri"/></font>'
            . '<font><b/><sz val="10"/><color rgb="FF09090B"/><name val="Calibri"/></font>'
            . '<font><b/><sz val="10"/><color rgb="FF065F46"/><name val="Calibri"/></font>'
            . '<font><b/><sz val="10"/><color rgb="FF9F1239"/><name val="Calibri"/></font>'
            . '</fonts>'
            . '<fills count="7">'
            . '<fill><patternFill patternType="none"/></fill>'
            . '<fill><patternFill patternType="gray125"/></fill>'
            . '<fill><patternFill patternType="solid"><fgColor rgb="FFFACC15"/></patternFill></fill>'
            . '<fill><patternFill patternType="solid"><fgColor rgb="FFA7F3D0"/></patternFill></fill>'
            . '<fill><patternFill patternType="solid"><fgColor rgb="FFFDE68A"/></patternFill></fill>'
            . '<fill><patternFill patternType="solid"><fgColor rgb="FFFECDD3"/></patternFill></fill>'
            . '<fill><patternFill patternType="solid"><fgColor rgb="FFE0F2FE"/></patternFill></fill>'
            . '</fills>'
            . '<borders count="3">'
            . '<border><left/><right/><top/><bottom/><diagonal/></border>'
            . '<border><left style="thin"><color rgb="FFD4D4D8"/></left><right style="thin"><color rgb="FFD4D4D8"/></right><top style="thin"><color rgb="FFD4D4D8"/></top><bottom style="thin"><color rgb="FFD4D4D8"/></bottom><diagonal/></border>'
            . '<border><left style="thin"><color rgb="FF09090B"/></left><right style="thin"><color rgb="FF09090B"/></right><top style="medium"><color rgb="FF09090B"/></top><bottom style="medium"><color rgb="FF09090B"/></bottom><diagonal/></border>'
            . '</borders>'
            . '<cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>'
            . '<cellXfs count="11">'
            . '<xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/>'
            . '<xf numFmtId="0" fontId="1" fillId="0" borderId="0" xfId="0" applyFont="1" applyAlignment="1"><alignment vertical="center"/></xf>'
            . '<xf numFmtId="0" fontId="2" fillId="0" borderId="0" xfId="0" applyFont="1" applyAlignment="1"><alignment vertical="center"/></xf>'
            . '<xf numFmtId="0" fontId="3" fillId="2" borderId="2" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center" wrapText="1"/></xf>'
            . '<xf numFmtId="0" fontId="0" fillId="0" borderId="1" xfId="0" applyBorder="1" applyAlignment="1"><alignment horizontal="left" vertical="center" wrapText="1"/></xf>'
            . '<xf numFmtId="0" fontId="0" fillId="0" borderId="1" xfId="0" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            . '<xf numFmtId="0" fontId="4" fillId="3" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            . '<xf numFmtId="0" fontId="3" fillId="4" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            . '<xf numFmtId="0" fontId="5" fillId="5" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            . '<xf numFmtId="0" fontId="3" fillId="0" borderId="1" xfId="0" applyFont="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            . '<xf numFmtId="0" fontId="3" fillId="6" borderId="2" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            . '</cellXfs>'
            . '</styleSheet>';

        $contentTypes = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
            . '<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
            . '<Default Extension="xml" ContentType="application/xml"/>'
            . '<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>'
            . '<Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>'
            . '<Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>'
            . '</Types>';

        $rootRels = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>'
            . '</Relationships>';

        $workbookXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
            . '<sheets><sheet name="Inventaris RT" sheetId="1" r:id="rId1"/></sheets>'
            . '</workbook>';

        $workbookRels = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>'
            . '<Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>'
            . '</Relationships>';

        return $this->createZip([
            '[Content_Types].xml' => $contentTypes,
            '_rels/.rels' => $rootRels,
            'xl/workbook.xml' => $workbookXml,
            'xl/_rels/workbook.xml.rels' => $workbookRels,
            'xl/styles.xml' => $stylesXml,
            'xl/worksheets/sheet1.xml' => $sheetXml,
        ]);
    }

    private function colLetter(int $index): string
    {
        return chr(ord('A') + $index);
    }

    /**
     * Assemble a standard ZIP archive in memory using DEFLATE (gzdeflate).
     *
     * @param  array<string, string>  $files
     */
    private function createZip(array $files): string
    {
        $out = '';
        $centralDir = '';
        $offset = 0;

        foreach ($files as $name => $data) {
            $crc = crc32($data);
            $uncLen = strlen($data);
            $comp = gzdeflate($data, 6);
            $method = $comp !== false ? 8 : 0;
            $payload = $comp !== false ? $comp : $data;
            $compLen = strlen($payload);
            $nameLen = strlen($name);

            $localHeader = pack(
                'VvvvvvVVVvv',
                0x04034b50,
                20,
                0,
                $method,
                0,
                0,
                $crc,
                $compLen,
                $uncLen,
                $nameLen,
                0
            );

            $out .= $localHeader . $name . $payload;

            $centralDir .= pack(
                'VvvvvvvVVVvvvvvVV',
                0x02014b50,
                20,
                20,
                0,
                $method,
                0,
                0,
                $crc,
                $compLen,
                $uncLen,
                $nameLen,
                0,
                0,
                0,
                0,
                0,
                $offset
            ) . $name;

            $offset = strlen($out);
        }

        $count = count($files);
        $eocd = pack(
            'VvvvvVVv',
            0x06054b50,
            0,
            0,
            $count,
            $count,
            strlen($centralDir),
            $offset,
            0
        );

        return $out . $centralDir . $eocd;
    }
}
