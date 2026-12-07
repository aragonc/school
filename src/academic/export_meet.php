<?php
/**
 * Exporta los enlaces de Google Meet de las aulas de un año académico.
 *   GET year_id=N & format=xlsx|pdf|docx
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
$format = in_array($_GET['format'] ?? '', ['pdf', 'docx'], true) ? $_GET['format'] : 'xlsx';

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

// Si ocurre un error fatal, mostrarlo al administrador en vez de un "HTTP 500" en blanco
register_shutdown_function(function () {
    $err = error_get_last();
    if ($err && in_array($err['type'], [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR], true)) {
        meetExportError($err['message'] . ' (' . basename($err['file']) . ':' . $err['line'] . ')');
    }
});

try {
    if ($format === 'pdf') {
        meetExportPdf($rows, $yearName, $institution, $totalWithMeet, $fileBase . '.pdf');
    } elseif ($format === 'docx') {
        meetExportDocx($rows, $yearName, $institution, $totalWithMeet, $fileBase . '.docx');
    } else {
        meetExportXlsx($rows, $yearName, $institution, $fileBase . '.xlsx');
    }
} catch (\Throwable $ex) {
    error_log('[school] export_meet: ' . $ex->getMessage() . ' in ' . $ex->getFile() . ':' . $ex->getLine());
    meetExportError($ex->getMessage() . ' (' . basename($ex->getFile()) . ':' . $ex->getLine() . ')');
}
exit;

/**
 * Muestra una página de error legible (solo la ven administradores).
 */
function meetExportError(string $message): void
{
    while (ob_get_level() > 0) {
        ob_end_clean();
    }
    if (!headers_sent()) {
        http_response_code(500);
        header('Content-Type: text/html; charset=utf-8');
    }
    echo '<!DOCTYPE html><html><head><meta charset="utf-8"><title>Error al exportar</title></head>'
        . '<body style="font-family:sans-serif;max-width:760px;margin:60px auto;color:#2d3748;">'
        . '<h2 style="color:#c5221f;">No se pudo generar el archivo</h2>'
        . '<p>Envíe este mensaje al soporte técnico:</p>'
        . '<pre style="background:#f7f9fc;border:1px solid #e2e8f0;padding:12px;white-space:pre-wrap;">'
        . htmlspecialchars($message, ENT_QUOTES, 'UTF-8') . '</pre>'
        . '<p><a href="/academic">&larr; Volver a Académico</a></p></body></html>';
    exit;
}

// ══════════════════════════════════════════════════════════════════════════════
// PDF
// ══════════════════════════════════════════════════════════════════════════════
function meetExportPdf(array $rows, string $yearName, string $institution, int $totalWithMeet, string $filename): void
{
    // Chamilo ya incluye mPDF; solo se usa el vendor del plugin si no estuviera disponible
    if (!class_exists('\\Mpdf\\Mpdf')) {
        require_once __DIR__ . '/../../vendor/autoload.php';
    }

    $e = function ($s) { return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8'); };

    $logoHtml = '';
    $logoPath = meetExportLogoPath();
    if ($logoPath !== '') {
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

    $tempDir = meetExportTempDir();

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

/**
 * Carpeta temporal escribible para mPDF (mPDF crea dentro su propia subcarpeta "mpdf").
 */
function meetExportTempDir(): string
{
    $candidates = [
        api_get_path(SYS_ARCHIVE_PATH) . 'school_export',
        sys_get_temp_dir() . '/school_export_' . (function_exists('posix_geteuid') ? posix_geteuid() : 'php'),
    ];
    foreach ($candidates as $dir) {
        if (!is_dir($dir)) {
            @mkdir($dir, 0775, true);
        }
        if (is_dir($dir) && is_writable($dir)
            && (!is_dir($dir . '/mpdf') || is_writable($dir . '/mpdf'))
        ) {
            return $dir;
        }
    }

    throw new \RuntimeException('No hay una carpeta temporal con permisos de escritura para generar el PDF ('
        . implode(', ', $candidates) . ').');
}

/**
 * Ruta local del logo de la plataforma, solo si es una imagen PNG/JPG/GIF legible.
 */
function meetExportLogoPath(): string
{
    try {
        $candidates = [
            \Chamilo\CoreBundle\Component\Utils\ChamiloApi::getPlatformLogoPath('', true, true),
        ];
        $themeImages = api_get_path(SYS_PUBLIC_PATH) . 'css/' . Template::getThemeDir(api_get_visual_theme()) . 'images/';
        $candidates[] = $themeImages . 'header-logo-custom' . api_get_current_access_url_id() . '.png';
        $candidates[] = $themeImages . 'header-logo.png';
        foreach ($candidates as $path) {
            if (!empty($path) && is_readable($path)
                && preg_match('/\.(png|jpe?g|gif)$/i', $path)
                && @getimagesize($path) !== false
            ) {
                return $path;
            }
        }
    } catch (\Throwable $e) {
        // Sin logo: el PDF se genera igual
    }

    return '';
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

// ══════════════════════════════════════════════════════════════════════════════
// DOCX (Word, generado a mano con ZipArchive; mismo diseño que el PDF)
// ══════════════════════════════════════════════════════════════════════════════
function meetExportDocx(array $rows, string $yearName, string $institution, int $totalWithMeet, string $filename): void
{
    $x = function ($s) { return htmlspecialchars((string) $s, ENT_XML1 | ENT_QUOTES, 'UTF-8'); };

    $blue = '1A3FBF';
    $total = count($rows);
    $withoutMeet = $total - $totalWithMeet;
    $generated = api_format_date(api_get_local_time(), DATE_TIME_FORMAT_LONG);

    // A4 horizontal, márgenes de 12 mm (680 twips)
    $pageW = 16838;
    $pageH = 11906;
    $margin = 680;
    $usable = $pageW - 2 * $margin;

    $rels = [];      // relaciones extra de document.xml (hipervínculos, imagen)
    $nextRid = 3;    // rId1 = styles, rId2 = footer

    // Run de texto con formato
    $run = function ($text, array $o = []) use ($x) {
        $p = '';
        if (!empty($o['b'])) { $p .= '<w:b/>'; }
        if (!empty($o['i'])) { $p .= '<w:i/>'; }
        if (!empty($o['color'])) { $p .= '<w:color w:val="' . $o['color'] . '"/>'; }
        if (!empty($o['sz'])) { $p .= '<w:sz w:val="' . $o['sz'] . '"/><w:szCs w:val="' . $o['sz'] . '"/>'; }
        if (!empty($o['caps'])) { $p .= '<w:caps/>'; }

        return '<w:r>' . ($p !== '' ? '<w:rPr>' . $p . '</w:rPr>' : '')
            . '<w:t xml:space="preserve">' . $x($text) . '</w:t></w:r>';
    };
    // Párrafo
    $para = function ($content, array $o = []) {
        $p = '<w:spacing w:before="' . ($o['before'] ?? 0) . '" w:after="' . ($o['after'] ?? 0) . '"/>';
        if (!empty($o['keepNext'])) { $p = '<w:keepNext/>' . $p; }
        if (!empty($o['jc'])) { $p .= '<w:jc w:val="' . $o['jc'] . '"/>'; }

        return '<w:p><w:pPr>' . $p . '</w:pPr>' . $content . '</w:p>';
    };
    // Celda de tabla
    $cell = function ($content, int $width, array $o = []) {
        $p = '<w:tcW w:w="' . $width . '" w:type="dxa"/>';
        if (!empty($o['span'])) { $p .= '<w:gridSpan w:val="' . $o['span'] . '"/>'; }
        if (!empty($o['borders'])) { $p .= '<w:tcBorders>' . $o['borders'] . '</w:tcBorders>'; }
        if (!empty($o['fill'])) { $p .= '<w:shd w:val="clear" w:color="auto" w:fill="' . $o['fill'] . '"/>'; }
        $p .= '<w:vAlign w:val="center"/>';

        return '<w:tc><w:tcPr>' . $p . '</w:tcPr>' . $content . '</w:tc>';
    };
    $noBorders = '<w:tblBorders><w:top w:val="nil"/><w:left w:val="nil"/><w:bottom w:val="nil"/>'
        . '<w:right w:val="nil"/><w:insideH w:val="nil"/><w:insideV w:val="nil"/></w:tblBorders>';

    // ── Encabezado: logo + título, con línea azul inferior ──
    $logoXml = '';
    $logoFile = null;
    $logoPath = meetExportLogoPath();
    if ($logoPath !== '' && ($info = @getimagesize($logoPath)) && $info[1] > 0) {
        $ext = strtolower(pathinfo($logoPath, PATHINFO_EXTENSION));
        $ext = $ext === 'jpeg' ? 'jpg' : $ext;
        $logoFile = ['path' => $logoPath, 'name' => 'logo.' . $ext];
        $rid = 'rId' . $nextRid++;
        $rels[] = '<Relationship Id="' . $rid . '" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/image" Target="media/' . $logoFile['name'] . '"/>';
        $cy = 500000; // ~1,4 cm de alto
        $cx = (int) round($cy * $info[0] / $info[1]);
        if ($cx > 3200000) { // máximo ~8,9 cm de ancho
            $cx = 3200000;
            $cy = (int) round($cx * $info[1] / $info[0]);
        }
        $logoXml = '<w:r><w:drawing><wp:inline distT="0" distB="0" distL="0" distR="0">'
            . '<wp:extent cx="' . $cx . '" cy="' . $cy . '"/><wp:docPr id="1" name="Logo"/>'
            . '<wp:cNvGraphicFramePr><a:graphicFrameLocks noChangeAspect="1"/></wp:cNvGraphicFramePr>'
            . '<a:graphic><a:graphicData uri="http://schemas.openxmlformats.org/drawingml/2006/picture">'
            . '<pic:pic><pic:nvPicPr><pic:cNvPr id="1" name="' . $x($logoFile['name']) . '"/><pic:cNvPicPr/></pic:nvPicPr>'
            . '<pic:blipFill><a:blip r:embed="' . $rid . '"/><a:stretch><a:fillRect/></a:stretch></pic:blipFill>'
            . '<pic:spPr><a:xfrm><a:off x="0" y="0"/><a:ext cx="' . $cx . '" cy="' . $cy . '"/></a:xfrm>'
            . '<a:prstGeom prst="rect"><a:avLst/></a:prstGeom></pic:spPr></pic:pic>'
            . '</a:graphicData></a:graphic></wp:inline></w:drawing></w:r>';
    }

    $leftW = (int) round($usable * 0.3);
    $rightW = $usable - $leftW;
    $headerBorder = '<w:bottom w:val="single" w:sz="18" w:space="0" w:color="' . $blue . '"/>';
    $body = '<w:tbl><w:tblPr><w:tblW w:w="' . $usable . '" w:type="dxa"/>' . $noBorders
        . '<w:tblLayout w:type="fixed"/></w:tblPr>'
        . '<w:tblGrid><w:gridCol w:w="' . $leftW . '"/><w:gridCol w:w="' . $rightW . '"/></w:tblGrid><w:tr>'
        . $cell($para($logoXml, ['after' => 80]), $leftW, ['borders' => $headerBorder])
        . $cell(
            ($institution !== '' ? $para($run($institution, ['sz' => 20, 'color' => '718096']), ['jc' => 'right']) : '')
            . $para($run('Enlaces de Google Meet por aula', ['b' => true, 'sz' => 34, 'color' => $blue]), ['jc' => 'right'])
            . $para($run('Año académico ' . $yearName, ['sz' => 20, 'color' => '4A5568']), ['jc' => 'right', 'after' => 80]),
            $rightW,
            ['borders' => $headerBorder]
        )
        . '</w:tr></w:tbl>';

    // ── Resumen: tres recuadros de color ──
    $boxW = (int) floor($usable / 3);
    $box = function ($num, $label, $fill, $color) use ($cell, $para, $run, $boxW) {
        return $cell(
            $para($run((string) $num, ['b' => true, 'sz' => 34, 'color' => $color]), ['jc' => 'center', 'before' => 80])
            . $para($run($label, ['sz' => 17, 'color' => $color, 'caps' => true]), ['jc' => 'center', 'after' => 80]),
            $boxW,
            ['fill' => $fill]
        );
    };
    $body .= $para('', ['after' => 160]);
    $body .= '<w:tbl><w:tblPr><w:tblW w:w="' . ($boxW * 3) . '" w:type="dxa"/><w:tblCellSpacing w:w="80" w:type="dxa"/>'
        . $noBorders . '<w:tblLayout w:type="fixed"/></w:tblPr>'
        . '<w:tblGrid>' . str_repeat('<w:gridCol w:w="' . $boxW . '"/>', 3) . '</w:tblGrid><w:tr>'
        . $box($total, 'Aulas', 'E8EDFB', $blue)
        . $box($totalWithMeet, 'Con enlace Meet', 'E6F7EC', '137333')
        . $box($withoutMeet, 'Sin enlace', 'FDECEC', 'C5221F')
        . '</w:tr></w:tbl>';
    $body .= $para('', ['after' => 120]);

    // ── Una tabla por nivel ──
    $byLevel = [];
    foreach ($rows as $r) {
        $byLevel[$r['level']][] = $r;
    }

    $pct = [4, 17, 9, 33, 37];
    $widths = [];
    foreach ($pct as $p) {
        $widths[] = (int) floor($usable * $p / 100);
    }
    $widths[4] += $usable - array_sum($widths);
    $grid = '<w:tblGrid>';
    foreach ($widths as $w) {
        $grid .= '<w:gridCol w:w="' . $w . '"/>';
    }
    $grid .= '</w:tblGrid>';

    $headCell = function ($text, $w, $jc = 'left') use ($cell, $para, $run, $blue) {
        return $cell($para($run($text, ['b' => true, 'sz' => 18, 'color' => 'FFFFFF']), ['jc' => $jc, 'before' => 60, 'after' => 60]), $w, ['fill' => $blue]);
    };
    $rowBorder = '<w:bottom w:val="single" w:sz="4" w:space="0" w:color="E2E8F0"/>';

    foreach ($byLevel as $level => $levelRows) {
        $body .= $para(
            $run($level, ['b' => true, 'sz' => 24, 'color' => $blue])
            . $run('  ' . count($levelRows) . ' aula(s)', ['sz' => 17, 'color' => '718096']),
            ['keepNext' => true, 'before' => 120, 'after' => 80]
        );

        $tbl = '<w:tbl><w:tblPr><w:tblW w:w="' . $usable . '" w:type="dxa"/>' . $noBorders
            . '<w:tblLayout w:type="fixed"/><w:tblCellMar><w:left w:w="100" w:type="dxa"/><w:right w:w="100" w:type="dxa"/></w:tblCellMar>'
            . '</w:tblPr>' . $grid;
        // Fila de encabezado (se repite si la tabla pasa de página)
        $tbl .= '<w:tr><w:trPr><w:tblHeader/><w:cantSplit/></w:trPr>'
            . $headCell('#', $widths[0], 'center')
            . $headCell('Grado', $widths[1])
            . $headCell('Sección', $widths[2], 'center')
            . $headCell('Tutor', $widths[3])
            . $headCell('Enlace de Google Meet', $widths[4])
            . '</w:tr>';

        $i = 0;
        $last = count($levelRows);
        foreach ($levelRows as $r) {
            $i++;
            $o = ['borders' => $rowBorder];
            if ($i % 2 === 0) {
                $o['fill'] = 'F7F9FC';
            }
            $pOpt = ['before' => 50, 'after' => 50];
            // Mantener las filas del nivel juntas mientras quepan en la página
            if ($i < $last) {
                $pOpt['keepNext'] = true;
            }

            if ($r['meet_url'] !== '') {
                $rid = 'rId' . $nextRid++;
                $rels[] = '<Relationship Id="' . $rid . '" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/hyperlink" Target="' . $x($r['meet_url']) . '" TargetMode="External"/>';
                $meet = '<w:hyperlink r:id="' . $rid . '" w:history="1">' . $run($r['meet_url'], ['b' => true, 'color' => '137333']) . '</w:hyperlink>';
            } else {
                $meet = $run('Sin enlace', ['i' => true, 'color' => 'C5221F']);
            }
            $tutor = $r['tutor'] !== '' ? $run($r['tutor']) : $run('Sin tutor', ['i' => true, 'color' => 'A0AEC0']);

            $tbl .= '<w:tr><w:trPr><w:cantSplit/></w:trPr>'
                . $cell($para($run((string) $i, ['color' => 'A0AEC0']), $pOpt + ['jc' => 'center']), $widths[0], $o)
                . $cell($para($run($r['grade'], ['b' => true]), $pOpt), $widths[1], $o)
                . $cell($para($run($r['section'], ['b' => true, 'color' => '3B5BDB']), $pOpt + ['jc' => 'center']), $widths[2], $o)
                . $cell($para($tutor, $pOpt), $widths[3], $o)
                . $cell($para($meet, $pOpt), $widths[4], $o)
                . '</w:tr>';
        }
        $tbl .= '</w:tbl>';
        $body .= $tbl . $para('', ['after' => 120]);
    }
    if (!$byLevel) {
        $body .= $para($run('No hay aulas registradas en este año académico.', ['i' => true, 'color' => 'A0AEC0']), ['jc' => 'center', 'before' => 300]);
    }

    $sectPr = '<w:sectPr><w:footerReference w:type="default" r:id="rId2"/>'
        . '<w:pgSz w:w="' . $pageW . '" w:h="' . $pageH . '" w:orient="landscape"/>'
        . '<w:pgMar w:top="' . $margin . '" w:right="' . $margin . '" w:bottom="900" w:left="' . $margin . '" w:header="340" w:footer="340" w:gutter="0"/>'
        . '</w:sectPr>';

    $document = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
        . '<w:document xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main"'
        . ' xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships"'
        . ' xmlns:wp="http://schemas.openxmlformats.org/drawingml/2006/wordprocessingDrawing"'
        . ' xmlns:a="http://schemas.openxmlformats.org/drawingml/2006/main"'
        . ' xmlns:pic="http://schemas.openxmlformats.org/drawingml/2006/picture">'
        . '<w:body>' . $body . $sectPr . '</w:body></w:document>';

    // ── Pie de página: fecha de generación y numeración ──
    $grey = ['sz' => 16, 'color' => 'A0AEC0'];
    $field = function ($instr) use ($grey) {
        return '<w:fldSimple w:instr=" ' . $instr . ' "><w:r><w:rPr><w:color w:val="' . $grey['color'] . '"/>'
            . '<w:sz w:val="' . $grey['sz'] . '"/></w:rPr><w:t>1</w:t></w:r></w:fldSimple>';
    };
    $footer = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
        . '<w:ftr xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main"'
        . ' xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
        . '<w:p><w:pPr><w:pBdr><w:top w:val="single" w:sz="4" w:space="4" w:color="E2E8F0"/></w:pBdr>'
        . '<w:tabs><w:tab w:val="right" w:pos="' . $usable . '"/></w:tabs><w:spacing w:before="0" w:after="0"/></w:pPr>'
        . $run('Generado el ' . $generated, $grey)
        . '<w:r><w:tab/></w:r>'
        . $run('Página ', $grey) . $field('PAGE') . $run(' de ', $grey) . $field('NUMPAGES')
        . '</w:p></w:ftr>';

    $styles = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
        . '<w:styles xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main">'
        . '<w:docDefaults><w:rPrDefault><w:rPr>'
        . '<w:rFonts w:ascii="Calibri" w:hAnsi="Calibri" w:eastAsia="Calibri" w:cs="Calibri"/>'
        . '<w:color w:val="2D3748"/><w:sz w:val="19"/><w:szCs w:val="19"/><w:lang w:val="es-ES"/>'
        . '</w:rPr></w:rPrDefault><w:pPrDefault><w:pPr><w:spacing w:after="0" w:line="240" w:lineRule="auto"/></w:pPr></w:pPrDefault>'
        . '</w:docDefaults>'
        . '<w:style w:type="paragraph" w:default="1" w:styleId="Normal"><w:name w:val="Normal"/><w:qFormat/></w:style>'
        . '<w:style w:type="table" w:default="1" w:styleId="TableNormal"><w:name w:val="Normal Table"/>'
        . '<w:tblPr><w:tblInd w:w="0" w:type="dxa"/><w:tblCellMar><w:top w:w="0" w:type="dxa"/><w:left w:w="108" w:type="dxa"/>'
        . '<w:bottom w:w="0" w:type="dxa"/><w:right w:w="108" w:type="dxa"/></w:tblCellMar></w:tblPr></w:style>'
        . '<w:style w:type="character" w:styleId="Hyperlink"><w:name w:val="Hyperlink"/><w:rPr><w:color w:val="137333"/></w:rPr></w:style>'
        . '</w:styles>';

    $docRels = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
        . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
        . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>'
        . '<Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/footer" Target="footer1.xml"/>'
        . implode('', $rels)
        . '</Relationships>';

    $title = 'Enlaces de Google Meet por aula - ' . $yearName;
    $core = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
        . '<cp:coreProperties xmlns:cp="http://schemas.openxmlformats.org/package/2006/metadata/core-properties"'
        . ' xmlns:dc="http://purl.org/dc/elements/1.1/" xmlns:dcterms="http://purl.org/dc/terms/"'
        . ' xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance">'
        . '<dc:title>' . $x($title) . '</dc:title><dc:creator>' . $x($institution) . '</dc:creator>'
        . '<dcterms:created xsi:type="dcterms:W3CDTF">' . gmdate('Y-m-d\TH:i:s\Z') . '</dcterms:created>'
        . '</cp:coreProperties>';

    $tmp = tempnam(sys_get_temp_dir(), 'meetdocx');
    $zip = new ZipArchive();
    $zip->open($tmp, ZipArchive::OVERWRITE);
    $zip->addFromString('[Content_Types].xml',
        '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
        . '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
        . '<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
        . '<Default Extension="xml" ContentType="application/xml"/>'
        . '<Default Extension="png" ContentType="image/png"/>'
        . '<Default Extension="jpg" ContentType="image/jpeg"/>'
        . '<Default Extension="gif" ContentType="image/gif"/>'
        . '<Override PartName="/word/document.xml" ContentType="application/vnd.openxmlformats-officedocument.wordprocessingml.document.main+xml"/>'
        . '<Override PartName="/word/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.wordprocessingml.styles+xml"/>'
        . '<Override PartName="/word/footer1.xml" ContentType="application/vnd.openxmlformats-officedocument.wordprocessingml.footer+xml"/>'
        . '<Override PartName="/docProps/core.xml" ContentType="application/vnd.openxmlformats-package.core-properties+xml"/>'
        . '</Types>');
    $zip->addFromString('_rels/.rels',
        '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
        . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
        . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="word/document.xml"/>'
        . '<Relationship Id="rId2" Type="http://schemas.openxmlformats.org/package/2006/relationships/metadata/core-properties" Target="docProps/core.xml"/>'
        . '</Relationships>');
    $zip->addFromString('docProps/core.xml', $core);
    $zip->addFromString('word/document.xml', $document);
    $zip->addFromString('word/styles.xml', $styles);
    $zip->addFromString('word/footer1.xml', $footer);
    $zip->addFromString('word/_rels/document.xml.rels', $docRels);
    if ($logoFile) {
        $zip->addFile($logoFile['path'], 'word/media/' . $logoFile['name']);
    }
    $zip->close();

    $content = file_get_contents($tmp);
    unlink($tmp);

    meetExportSend($content, 'application/vnd.openxmlformats-officedocument.wordprocessingml.document', $filename);
}
