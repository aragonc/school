<?php
/**
 * Exporta los enlaces de Google Meet de las aulas de un año académico.
 *   GET year_id=N & format=xlsx|pdf
 * Columnas: Nivel, Grado, Sección, Tutor, Enlace de Google Meet.
 */
require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../AcademicManager.php';

$plugin = SchoolPlugin::create();
$plugin->requireLogin();
$plugin->requireModule('academic');

if ($plugin->get('tool_enable') != 'true' || !api_is_platform_admin()) {
    api_not_allowed(true);
}

$yearId = (int) ($_GET['year_id'] ?? 0);
$format = ($_GET['format'] ?? 'xlsx') === 'pdf' ? 'pdf' : 'xlsx';

$yearName = '';
foreach (AcademicManager::getAcademicYears() as $y) {
    if ((int) $y['id'] === $yearId) {
        $yearName = (string) $y['name'];
        break;
    }
}
if ($yearName === '') {
    header('Location: /academic');
    exit;
}

// ── Datos ──────────────────────────────────────────────────────────────────────
$rows = [];
foreach (AcademicManager::getClassrooms($yearId) as $c) {
    $rows[] = [
        'level' => (string) $c['level_name'],
        'grade' => (string) $c['grade_name'],
        'section' => (string) $c['section_name'],
        'tutor' => (string) $c['tutor_name'],
        'meet_url' => !empty($c['session_id']) ? $plugin->getSessionMeetUrl((int) $c['session_id']) : '',
    ];
}

$totalWithMeet = count(array_filter($rows, function ($r) { return $r['meet_url'] !== ''; }));
$institution = api_get_setting('Institution');
$fileBase = 'Enlaces_Meet_Aulas_' . preg_replace('/[^A-Za-z0-9_\-]/', '_', $yearName);

if ($format === 'pdf') {
    meetExportPdf($rows, $yearName, $institution, $totalWithMeet, $fileBase . '.pdf');
} else {
    meetExportXlsx($rows, $yearName, $institution, $fileBase . '.xlsx');
}
exit;

// ══════════════════════════════════════════════════════════════════════════════
// PDF
// ══════════════════════════════════════════════════════════════════════════════
function meetExportPdf(array $rows, string $yearName, string $institution, int $totalWithMeet, string $filename): void
{
    require_once __DIR__ . '/../../vendor/autoload.php';

    $e = function ($s) { return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8'); };

    $logoHtml = '';
    $logoPath = \Chamilo\CoreBundle\Component\Utils\ChamiloApi::getPlatformLogoPath('', true);
    if (!empty($logoPath) && file_exists($logoPath)) {
        $logoHtml = '<img src="' . $e($logoPath) . '" style="height:52px;">';
    }

    $total = count($rows);
    $withoutMeet = $total - $totalWithMeet;
    $generated = api_format_date(api_get_local_time(), DATE_TIME_FORMAT_LONG);

    // Agrupar por nivel
    $byLevel = [];
    foreach ($rows as $r) {
        $byLevel[$r['level']][] = $r;
    }

    $thead = '<tr>'
        . '<th style="width:4%;" class="center">#</th>'
        . '<th style="width:17%;">Grado</th>'
        . '<th style="width:9%;" class="center">Sección</th>'
        . '<th style="width:33%;">Tutor</th>'
        . '<th style="width:37%;">Enlace de Google Meet</th>'
        . '</tr>';

    // Una tabla por nivel: no se parte entre páginas y lleva su propio encabezado
    $tables = '';
    foreach ($byLevel as $level => $levelRows) {
        $body = '';
        $i = 0;
        foreach ($levelRows as $r) {
            $zebra = ($i++ % 2) ? ' class="zebra"' : '';
            $meet = $r['meet_url'] !== ''
                ? '<a href="' . $e($r['meet_url']) . '" class="meet-link">' . $e($r['meet_url']) . '</a>'
                : '<span class="no-meet">Sin enlace</span>';
            $tutor = $r['tutor'] !== '' ? $e($r['tutor']) : '<span class="muted">Sin tutor</span>';
            $body .= '<tr' . $zebra . '>'
                . '<td class="num">' . $i . '</td>'
                . '<td><b>' . $e($r['grade']) . '</b></td>'
                . '<td class="center"><span class="section">' . $e($r['section']) . '</span></td>'
                . '<td>' . $tutor . '</td>'
                . '<td>' . $meet . '</td>'
                . '</tr>';
        }
        $tables .= '<table class="data" style="page-break-inside:avoid;">'
            . '<thead><tr><td colspan="5" class="level">' . $e($level)
            . ' <span class="level-count">' . count($levelRows) . ' aula(s)</span></td></tr>' . $thead . '</thead>'
            . '<tbody>' . $body . '</tbody></table>';
    }
    if ($tables === '') {
        $tables = '<p class="center muted" style="padding:20px;">No hay aulas registradas en este año académico.</p>';
    }

    $html = '
<style>
    body { font-family: dejavusans, sans-serif; color: #2d3748; font-size: 9.5pt; }
    .header { width: 100%; border-bottom: 3px solid #1a3fbf; padding-bottom: 8px; }
    .header td { vertical-align: middle; }
    .inst { font-size: 10pt; color: #718096; }
    .title { font-size: 17pt; font-weight: bold; color: #1a3fbf; }
    .subtitle { font-size: 10pt; color: #4a5568; }
    .summary { width: 100%; margin: 14px 0 12px 0; border-collapse: separate; border-spacing: 8px 0; }
    .summary td { width: 33%; padding: 9px 12px; border-radius: 6px; text-align: center; }
    .s-num { font-size: 17pt; font-weight: bold; }
    .s-lbl { font-size: 8.5pt; text-transform: uppercase; }
    .s-total { background: #e8edfb; color: #1a3fbf; }
    .s-ok { background: #e6f7ec; color: #137333; }
    .s-no { background: #fdecec; color: #c5221f; }
    table.data { width: 100%; border-collapse: collapse; margin-bottom: 14px; }
    table.data th { background: #1a3fbf; color: #fff; font-size: 9pt; padding: 7px 6px; text-align: left; }
    table.data td { padding: 6px; border-bottom: 1px solid #e2e8f0; }
    tr.zebra td { background: #f7f9fc; }
    td.level { background: #fff; color: #1a3fbf; font-weight: bold; font-size: 12pt; padding: 4px 2px 6px 2px; }
    .level-count { font-weight: normal; font-size: 8.5pt; color: #718096; }
    .num { color: #a0aec0; text-align: center; }
    .center { text-align: center; }
    .section { color: #3b5bdb; font-weight: bold; }
    .meet-link { color: #137333; text-decoration: none; font-weight: bold; }
    .no-meet { color: #c5221f; font-style: italic; }
    .muted { color: #a0aec0; font-style: italic; }
</style>

<table class="header"><tr>
    <td style="width:30%;">' . $logoHtml . '</td>
    <td style="text-align:right;">
        <div class="inst">' . $e($institution) . '</div>
        <div class="title">Enlaces de Google Meet por aula</div>
        <div class="subtitle">Año académico ' . $e($yearName) . '</div>
    </td>
</tr></table>

<table class="summary"><tr>
    <td class="s-total"><div class="s-num">' . $total . '</div><div class="s-lbl">Aulas</div></td>
    <td class="s-ok"><div class="s-num">' . $totalWithMeet . '</div><div class="s-lbl">Con enlace Meet</div></td>
    <td class="s-no"><div class="s-num">' . $withoutMeet . '</div><div class="s-lbl">Sin enlace</div></td>
</tr></table>

' . $tables . '';

    $tempDir = api_get_path(SYS_ARCHIVE_PATH) . 'mpdf/';
    if (!is_dir($tempDir)) {
        @mkdir($tempDir, api_get_permissions_for_new_directories(), true);
    }
    if (!is_writable($tempDir)) {
        $tempDir = sys_get_temp_dir() . '/school_mpdf';
        @mkdir($tempDir, 0775, true);
    }

    $mpdf = new \Mpdf\Mpdf([
        'tempDir' => $tempDir,
        'format' => 'A4-L',
        'margin_left' => 12,
        'margin_right' => 12,
        'margin_top' => 12,
        'margin_bottom' => 16,
        'margin_footer' => 6,
    ]);
    $mpdf->SetTitle('Enlaces de Google Meet por aula - ' . $yearName);
    $mpdf->SetAuthor($institution);
    $mpdf->SetHTMLFooter(
        '<table width="100%" style="font-size:8pt;color:#a0aec0;border-top:1px solid #e2e8f0;"><tr>'
        . '<td>Generado el ' . $e($generated) . '</td>'
        . '<td style="text-align:right;">Página {PAGENO} de {nbpg}</td>'
        . '</tr></table>'
    );
    $mpdf->WriteHTML($html);
    $pdf = $mpdf->Output($filename, \Mpdf\Output\Destination::STRING_RETURN);

    meetExportSend($pdf, 'application/pdf', $filename);
}

/**
 * Envía el archivo descartando cualquier salida previa (avisos de PHP, etc.)
 * para no corromper el binario.
 */
function meetExportSend(string $content, string $mime, string $filename): void
{
    while (ob_get_level() > 0) {
        ob_end_clean();
    }
    header('Content-Type: ' . $mime);
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    header('Content-Length: ' . strlen($content));
    header('Cache-Control: max-age=0');
    header('Pragma: no-cache');
    echo $content;
}

// ══════════════════════════════════════════════════════════════════════════════
// XLSX (generado a mano con ZipArchive, igual que el resto del plugin)
// ══════════════════════════════════════════════════════════════════════════════
function meetExportXlsx(array $rows, string $yearName, string $institution, string $filename): void
{
    $x = function ($s) { return htmlspecialchars((string) $s, ENT_XML1 | ENT_QUOTES, 'UTF-8'); };
    $col = ['A', 'B', 'C', 'D', 'E'];

    // Estilos (índices de cellXfs): 0 normal, 1 título, 2 subtítulo, 3 encabezado, 4 celda, 5 enlace, 6 sin enlace
    $sheetRows = [];
    $hyperlinks = [];
    $r = 1;
    $cell = function ($ref, $value, $style) use ($x) {
        return '<c r="' . $ref . '" s="' . $style . '" t="inlineStr"><is><t xml:space="preserve">' . $x($value) . '</t></is></c>';
    };

    $sheetRows[] = '<row r="1" ht="24" customHeight="1">' . $cell('A1', 'Enlaces de Google Meet por aula', 1) . '</row>';
    $sheetRows[] = '<row r="2">' . $cell('A2', trim($institution . ' — Año académico ' . $yearName, ' —'), 2) . '</row>';
    $r = 4;
    $headers = ['Nivel', 'Grado', 'Sección', 'Tutor', 'Enlace de Google Meet'];
    $line = '';
    foreach ($headers as $i => $h) {
        $line .= $cell($col[$i] . $r, $h, 3);
    }
    $sheetRows[] = '<row r="' . $r . '" ht="20" customHeight="1">' . $line . '</row>';

    foreach ($rows as $row) {
        $r++;
        $hasMeet = $row['meet_url'] !== '';
        $line = $cell('A' . $r, $row['level'], 4)
            . $cell('B' . $r, $row['grade'], 4)
            . $cell('C' . $r, $row['section'], 4)
            . $cell('D' . $r, $row['tutor'] !== '' ? $row['tutor'] : 'Sin tutor', 4)
            . $cell('E' . $r, $hasMeet ? $row['meet_url'] : 'Sin enlace', $hasMeet ? 5 : 6);
        $sheetRows[] = '<row r="' . $r . '">' . $line . '</row>';
        if ($hasMeet) {
            $hyperlinks[] = ['ref' => 'E' . $r, 'url' => $row['meet_url']];
        }
    }
    $lastRow = $r;

    $hlXml = '';
    $relsXml = '';
    if ($hyperlinks) {
        $hlXml = '<hyperlinks>';
        foreach ($hyperlinks as $i => $hl) {
            $rid = 'rId' . ($i + 1);
            $hlXml .= '<hyperlink ref="' . $hl['ref'] . '" r:id="' . $rid . '"/>';
            $relsXml .= '<Relationship Id="' . $rid . '" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/hyperlink" Target="' . $x($hl['url']) . '" TargetMode="External"/>';
        }
        $hlXml .= '</hyperlinks>';
    }

    $sheet = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
        . '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
        . '<sheetViews><sheetView workbookViewId="0"><pane ySplit="4" topLeftCell="A5" activePane="bottomLeft" state="frozen"/></sheetView></sheetViews>'
        . '<cols>'
        . '<col min="1" max="1" width="16" customWidth="1"/>'
        . '<col min="2" max="2" width="20" customWidth="1"/>'
        . '<col min="3" max="3" width="11" customWidth="1"/>'
        . '<col min="4" max="4" width="38" customWidth="1"/>'
        . '<col min="5" max="5" width="46" customWidth="1"/>'
        . '</cols>'
        . '<sheetData>' . implode('', $sheetRows) . '</sheetData>'
        . '<autoFilter ref="A4:E' . $lastRow . '"/>'
        . '<mergeCells count="2"><mergeCell ref="A1:E1"/><mergeCell ref="A2:E2"/></mergeCells>'
        . $hlXml
        . '<pageMargins left="0.5" right="0.5" top="0.6" bottom="0.6" header="0.3" footer="0.3"/>'
        . '<pageSetup orientation="landscape" paperSize="9"/>'
        . '</worksheet>';

    $styles = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
        . '<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
        . '<fonts count="6">'
        . '<font><sz val="11"/><name val="Calibri"/></font>'
        . '<font><b/><sz val="15"/><color rgb="FF1A3FBF"/><name val="Calibri"/></font>'
        . '<font><sz val="11"/><color rgb="FF4A5568"/><name val="Calibri"/></font>'
        . '<font><b/><sz val="11"/><color rgb="FFFFFFFF"/><name val="Calibri"/></font>'
        . '<font><u/><sz val="11"/><color rgb="FF137333"/><name val="Calibri"/></font>'
        . '<font><i/><sz val="11"/><color rgb="FFC5221F"/><name val="Calibri"/></font>'
        . '</fonts>'
        . '<fills count="3">'
        . '<fill><patternFill patternType="none"/></fill>'
        . '<fill><patternFill patternType="gray125"/></fill>'
        . '<fill><patternFill patternType="solid"><fgColor rgb="FF1A3FBF"/><bgColor indexed="64"/></patternFill></fill>'
        . '</fills>'
        . '<borders count="2">'
        . '<border><left/><right/><top/><bottom/><diagonal/></border>'
        . '<border><left style="thin"><color rgb="FFD9DEE7"/></left><right style="thin"><color rgb="FFD9DEE7"/></right>'
        . '<top style="thin"><color rgb="FFD9DEE7"/></top><bottom style="thin"><color rgb="FFD9DEE7"/></bottom><diagonal/></border>'
        . '</borders>'
        . '<cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>'
        . '<cellXfs count="7">'
        . '<xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/>'
        . '<xf numFmtId="0" fontId="1" fillId="0" borderId="0" xfId="0" applyFont="1"/>'
        . '<xf numFmtId="0" fontId="2" fillId="0" borderId="0" xfId="0" applyFont="1"/>'
        . '<xf numFmtId="0" fontId="3" fillId="2" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment vertical="center"/></xf>'
        . '<xf numFmtId="0" fontId="0" fillId="0" borderId="1" xfId="0" applyBorder="1" applyAlignment="1"><alignment vertical="center"/></xf>'
        . '<xf numFmtId="0" fontId="4" fillId="0" borderId="1" xfId="0" applyFont="1" applyBorder="1" applyAlignment="1"><alignment vertical="center"/></xf>'
        . '<xf numFmtId="0" fontId="5" fillId="0" borderId="1" xfId="0" applyFont="1" applyBorder="1" applyAlignment="1"><alignment vertical="center"/></xf>'
        . '</cellXfs>'
        . '<cellStyles count="1"><cellStyle name="Normal" xfId="0" builtinId="0"/></cellStyles>'
        . '</styleSheet>';

    $workbook = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
        . '<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
        . '<sheets><sheet name="Enlaces Meet" sheetId="1" r:id="rId1"/></sheets>'
        . '<definedNames><definedName name="_xlnm._FilterDatabase" localSheetId="0" hidden="1">\'Enlaces Meet\'!$A$4:$E$' . $lastRow . '</definedName></definedNames>'
        . '</workbook>';

    $tmp = tempnam(sys_get_temp_dir(), 'meetxlsx');
    $zip = new ZipArchive();
    $zip->open($tmp, ZipArchive::OVERWRITE);
    $zip->addFromString('[Content_Types].xml',
        '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
        . '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
        . '<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
        . '<Default Extension="xml" ContentType="application/xml"/>'
        . '<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>'
        . '<Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>'
        . '<Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>'
        . '</Types>');
    $zip->addFromString('_rels/.rels',
        '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
        . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
        . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>'
        . '</Relationships>');
    $zip->addFromString('xl/workbook.xml', $workbook);
    $zip->addFromString('xl/_rels/workbook.xml.rels',
        '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
        . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
        . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>'
        . '<Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>'
        . '</Relationships>');
    $zip->addFromString('xl/worksheets/sheet1.xml', $sheet);
    if ($relsXml !== '') {
        $zip->addFromString('xl/worksheets/_rels/sheet1.xml.rels',
            '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">' . $relsXml . '</Relationships>');
    }
    $zip->addFromString('xl/styles.xml', $styles);
    $zip->close();

    $content = file_get_contents($tmp);
    unlink($tmp);

    meetExportSend($content, 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', $filename);
}
