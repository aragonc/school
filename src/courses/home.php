<?php

require_once __DIR__ . '/../../config.php';
$plugin = SchoolPlugin::create();
// Simplemente llama la función
$plugin->requireLogin();
$plugin->requireModule('courses');

$buyCourse = BuyCoursesPlugin::create();
$enable = $plugin->get('tool_enable') == 'true';
$nameTools = $plugin->get_lang('DashboardSchool');

$user_id = api_get_user_id();
$course_code = api_get_course_id();
$courseId = api_get_course_int_id();
$sessionId = api_get_session_id();

$iconCourse = $plugin->get_svg_icon('course_white','' ,32);
$action = !empty($_GET['action']) ? Security::remove_XSS($_GET['action']) : '';

api_protect_course_script(true);
$plugin->setSidebar('dashboard');

$session = [];
if (!empty($sessionId)) {
    $session = $plugin->getInfoSession($sessionId);
}
$courseInfo = api_get_course_info_by_id($courseId);

$words = explode(' ', $courseInfo['title']);
$first_four = array_slice($words, 0, 4);
$rest = array_slice($words, 4);
$title = '<span>' . implode(' ', $first_four) . '</span> ' . implode(' ', $rest);
$courseInfo['title'] = $title;

$logInfo = [
    'tool' => 'course-main',
    'tool_id' => 0,
    'tool_id_detail' => 0,
    'action' => $action,
    'info' => '',
];
Event::registerLog($logInfo);
$content = '';
$checkIcon = $plugin->get_svg_icon('smile', $plugin->get_lang('Welcome'), 64);
$tools = $plugin->getToolsCourseHome($sessionId, $courseId);
$plugin->setTitle('');

// Obtener introduction_text del curso
$introText = '';
$em = Database::getManager();
$toolIntro = $em
    ->getRepository('ChamiloCourseBundle:CToolIntro')
    ->findOneBy(['cId' => $courseId, 'id' => TOOL_COURSE_HOMEPAGE, 'sessionId' => $sessionId]);
$introText = $toolIntro ? $toolIntro->getIntroText() : '';

$modalSence = '';
//check enabled plugin sence
if(class_exists('SencePlugin')){
    $sencePlugin = SencePlugin::create();
    $enable = $sencePlugin->get('sence_enabled') == 'true';
    if($enable){
        $modalSence = $sencePlugin->loadLoginSence();
    }
}

$plugin->assign('meet_url', $plugin->getSessionMeetUrl((int) $sessionId));
$homeBoardUrl = $plugin->getSessionBoardUrl((int) $sessionId);
$plugin->assign('board_url', $homeBoardUrl);
$plugin->assign('board_go_url', $plugin->getSessionBoardGoUrl((int) $sessionId));
// Los docentes de la sesión ven el botón aunque aún no haya pizarra (se crea al hacer clic)
$plugin->assign('can_open_board', (int) $sessionId > 0 && (
    $homeBoardUrl !== ''
    || ($plugin->isBoardSsoEnabled() && $plugin->isSessionTeacher((int) api_get_user_id(), (int) $sessionId))
));
$plugin->assign('session', $session);
$plugin->assign('intro_text', $introText);
$plugin->assign('course', $courseInfo);
$plugin->assign('icon_course', $iconCourse);
$plugin->assign('icon_smile', $checkIcon);
$plugin->assign('tools_one', $tools['home']);
$plugin->assign('tools_two', $tools['scorm']);
$plugin->assign('tools_tree', $tools['tools']);
$content = $plugin->fetch('courses/home.tpl');
$plugin->assign('content', $content.$modalSence);
$plugin->display_blank_template();
