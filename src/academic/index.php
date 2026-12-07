<?php

require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../AcademicManager.php';

$plugin = SchoolPlugin::create();
$plugin->requireLogin();
$plugin->requireModule('academic');

$enable = $plugin->get('tool_enable') == 'true';
if (!$enable) {
    api_not_allowed(true);
}

$isAdmin = api_is_platform_admin();

if (!$isAdmin) {
    api_not_allowed(true);
}

$plugin->setCurrentSection('academic');
$plugin->setSidebar('academic');

$years = AcademicManager::getAcademicYears();
$yearId = isset($_GET['year_id']) ? (int) $_GET['year_id'] : 0;

// Default to first active year
if (!$yearId && !empty($years)) {
    foreach ($years as $y) {
        if ($y['active']) {
            $yearId = (int) $y['id'];
            break;
        }
    }
    if (!$yearId) {
        $yearId = (int) $years[0]['id'];
    }
}

$classrooms = $yearId ? AcademicManager::getClassrooms($yearId) : [];
$levels = AcademicManager::getLevels(true);
$grades = AcademicManager::getGrades(null, true);
$sections = AcademicManager::getSections(true);
$teachers = AcademicManager::getTeachers();

// Enlace de Google Meet de la sesión vinculada a cada aula
// y de la pizarra digital (tizaia.app)
$plugin->ensureSessionMeetField();
$plugin->ensureSessionBoardField();
foreach ($classrooms as &$classroomRow) {
    $classroomSessionId = (int) ($classroomRow['session_id'] ?? 0);
    $classroomRow['meet_url'] = $plugin->getSessionMeetUrl($classroomSessionId);
    $classroomRow['board_url'] = $plugin->getSessionBoardUrl($classroomSessionId);
}
unset($classroomRow);

// Group classrooms by level
$classroomsByLevel = [];
foreach ($classrooms as $c) {
    $levelName = $c['level_name'];
    if (!isset($classroomsByLevel[$levelName])) {
        $classroomsByLevel[$levelName] = [];
    }
    $classroomsByLevel[$levelName][] = $c;
}

$plugin->assign('years', $years);
$plugin->assign('year_id', $yearId);
$plugin->assign('classrooms_by_level', $classroomsByLevel);
$plugin->assign('levels', $levels);
$plugin->assign('grades', $grades);
$plugin->assign('sections', $sections);
$plugin->assign('teachers', $teachers);
$plugin->assign('is_admin', $isAdmin);
$plugin->assign('ajax_url', api_get_path(WEB_PLUGIN_PATH) . 'school/ajax/ajax_academic.php');

$plugin->setTitle($plugin->get_lang('Academic'));

$content = $plugin->fetch('academic/index.tpl');
$plugin->assign('content', $content);
$plugin->display_blank_template();
