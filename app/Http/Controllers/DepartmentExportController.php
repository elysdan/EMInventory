<?php

namespace App\Http\Controllers;

use App\Models\Department;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class DepartmentExportController extends Controller
{
    /**
     * Sanitize a string for use as filename (transliterate accents).
     */
    private function sanitizeFilename(string $name): string
    {
        $name = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $name);
        $name = preg_replace('/[^A-Za-z0-9_\-]/', '_', $name);
        return preg_replace('/_+/', '_', trim($name, '_'));
    }

    /**
     * Get department data for export.
     */
    private function getDepartmentData(string $id): array
    {
        $department = Department::with('employees.equipment.category')->findOrFail($id);

        $rows = [];
        foreach ($department->employees as $employee) {
            $equipmentDetails = [];
            foreach ($employee->equipment as $equip) {
                $detail = $equip->category->name . ': ' . $equip->brand . ' ' . $equip->model
                    . ' (S/N: ' . $equip->serial_number . ')';
                if ($equip->specs) {
                    $detail .= ' - ' . $equip->specs;
                }
                $equipmentDetails[] = $detail;
            }

            $rows[] = [
                'employee'  => $employee->name,
                'equipment' => implode(' | ', $equipmentDetails) ?: 'Sin equipos asignados',
            ];
        }

        $safeFilename = $this->sanitizeFilename($department->name) . '_Empleados_Equipos';

        return [
            'department' => $department,
            'rows'       => $rows,
            'filename'   => $safeFilename,
        ];
    }

    /**
     * Export to CSV.
     */
    public function csv(string $id)
    {
        $data = $this->getDepartmentData($id);
        $filename = $data['filename'] . '.csv';

        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function () use ($data) {
            $file = fopen('php://output', 'w');
            // BOM for UTF-8 in Excel
            fprintf($file, chr(0xEF) . chr(0xBB) . chr(0xBF));
            fputcsv($file, ['Empleado', 'Equipos Asignados']);
            foreach ($data['rows'] as $row) {
                fputcsv($file, [$row['employee'], $row['equipment']]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Export to XLSX using simple OpenXML format.
     */
    public function xlsx(string $id)
    {
        $data = $this->getDepartmentData($id);
        $filename = $data['filename'] . '.xlsx';

        // Build a simple XLSX (ZIP containing XML files)
        $tempFile = tempnam(sys_get_temp_dir(), 'xlsx');

        $zip = new \ZipArchive();
        $zip->open($tempFile, \ZipArchive::CREATE | \ZipArchive::OVERWRITE);

        // [Content_Types].xml
        $zip->addFromString('[Content_Types].xml', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">
    <Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>
    <Default Extension="xml" ContentType="application/xml"/>
    <Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>
    <Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>
    <Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>
    <Override PartName="/xl/sharedStrings.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sharedStrings+xml"/>
</Types>');

        // _rels/.rels
        $zip->addFromString('_rels/.rels', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">
    <Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>
</Relationships>');

        // xl/_rels/workbook.xml.rels
        $zip->addFromString('xl/_rels/workbook.xml.rels', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">
    <Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>
    <Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>
    <Relationship Id="rId3" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/sharedStrings" Target="sharedStrings.xml"/>
</Relationships>');

        // xl/workbook.xml
        $zip->addFromString('xl/workbook.xml', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">
    <sheets>
        <sheet name="Empleados" sheetId="1" r:id="rId1"/>
    </sheets>
</workbook>');

        // xl/styles.xml (bold header style)
        $zip->addFromString('xl/styles.xml', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">
    <fonts count="2">
        <font><sz val="11"/><name val="Calibri"/></font>
        <font><b/><sz val="11"/><name val="Calibri"/></font>
    </fonts>
    <fills count="2">
        <fill><patternFill patternType="none"/></fill>
        <fill><patternFill patternType="gray125"/></fill>
    </fills>
    <borders count="1">
        <border><left/><right/><top/><bottom/><diagonal/></border>
    </borders>
    <cellStyleXfs count="1">
        <xf numFmtId="0" fontId="0" fillId="0" borderId="0"/>
    </cellStyleXfs>
    <cellXfs count="2">
        <xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/>
        <xf numFmtId="0" fontId="1" fillId="0" borderId="0" xfId="0" applyFont="1"/>
    </cellXfs>
</styleSheet>');

        // Collect shared strings
        $strings = ['Empleado', 'Equipos Asignados'];
        foreach ($data['rows'] as $row) {
            $strings[] = $row['employee'];
            $strings[] = $row['equipment'];
        }

        // xl/sharedStrings.xml
        $ssXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>';
        $ssXml .= '<sst xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" count="' . count($strings) . '" uniqueCount="' . count($strings) . '">';
        foreach ($strings as $s) {
            $ssXml .= '<si><t>' . htmlspecialchars($s, ENT_XML1, 'UTF-8') . '</t></si>';
        }
        $ssXml .= '</sst>';
        $zip->addFromString('xl/sharedStrings.xml', $ssXml);

        // xl/worksheets/sheet1.xml
        $sheetXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>';
        $sheetXml .= '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">';
        $sheetXml .= '<cols><col min="1" max="1" width="30" customWidth="1"/><col min="2" max="2" width="80" customWidth="1"/></cols>';
        $sheetXml .= '<sheetData>';

        // Header row (style 1 = bold)
        $sheetXml .= '<row r="1"><c r="A1" t="s" s="1"><v>0</v></c><c r="B1" t="s" s="1"><v>1</v></c></row>';

        // Data rows
        $stringIndex = 2; // Start after headers
        $rowNum = 2;
        foreach ($data['rows'] as $row) {
            $sheetXml .= '<row r="' . $rowNum . '">';
            $sheetXml .= '<c r="A' . $rowNum . '" t="s"><v>' . $stringIndex++ . '</v></c>';
            $sheetXml .= '<c r="B' . $rowNum . '" t="s"><v>' . $stringIndex++ . '</v></c>';
            $sheetXml .= '</row>';
            $rowNum++;
        }

        $sheetXml .= '</sheetData></worksheet>';
        $zip->addFromString('xl/worksheets/sheet1.xml', $sheetXml);

        $zip->close();

        return response()->download($tempFile, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ])->deleteFileAfterSend(true);
    }

    /**
     * Export to PDF.
     */
    public function pdf(string $id)
    {
        $data = $this->getDepartmentData($id);
        $filename = $data['filename'] . '.pdf';

        $pdf = Pdf::loadView('departments.export-pdf', [
            'department' => $data['department'],
            'rows'       => $data['rows'],
        ]);

        $pdf->setPaper('letter', 'landscape');

        return $pdf->download($filename);
    }
}
