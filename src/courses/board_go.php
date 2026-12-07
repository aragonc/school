<?php
/**
 * Abre la pizarra digital (Tizaia) de una sesión sin volver a iniciar sesión.
 *   GET session_id
 *
 * - Docente de la sesión sin pizarra: se reserva el código, se guarda el enlace y Tizaia la crea al llegar.
 * - Con pizarra: se envía al usuario a Tizaia con un token firmado de un solo uso (ver SchoolPlugin::buildBoardSsoUrl).
 * - Sin clave compartida configurada: se abre el enlace guardado tal cual.
 */
require_once __DIR__ . '/../../config.php';

$plugin = SchoolPlugin::create();
$plugin->requireLogin();

$userId = (int) api_get_user_id();
$sessionId = isset($_GET['session_id']) ? (int) $_GET['session_id'] : 0;
$session = $sessionId ? api_get_session_info($sessionId) : [];
if (empty($session)) {
    api_not_allowed(true);
}

$isAdmin = api_is_platform_admin();
$isTeacher = $plugin->isSessionTeacher($userId, $sessionId);
$isStudent = !$isTeacher && SessionManager::isUserSubscribedAsStudent($sessionId, $userId);
if (!$isAdmin && !$isTeacher && !$isStudent) {
    api_not_allowed(true);
}

/**
 * Página con un aviso (la pizarra se abre en una pestaña nueva).
 */
function boardGoMessage(SchoolPlugin $plugin, string $message): void
{
    $plugin->setTitle('Pizarra digital');
    $content = '<div class="card mt-4"><div class="card-body text-center py-5">'
        . '<i class="fas fa-chalkboard fa-3x mb-3" style="color:#6d28d9;"></i>'
        . '<p class="mb-4" style="font-size:16px;">' . Security::remove_XSS($message) . '</p>'
        . '<a href="' . api_get_path(WEB_PATH) . 'courses" class="btn btn-primary">Volver a mis cursos</a>'
        . '</div></div>';
    $plugin->assign('content', $content);
    $plugin->display_blank_template();
    exit;
}

$boardUrl = $plugin->getSessionBoardUrl($sessionId);
$boardCode = $plugin->getBoardCodeFromUrl($boardUrl);

if (!$plugin->isBoardSsoEnabled()) {
    if ($boardUrl === '') {
        boardGoMessage($plugin, 'Esta clase aún no tiene una pizarra digital.');
    }
    header('Location: ' . $boardUrl);
    exit;
}

// Un enlace de Tizaia que no es de una pizarra (no se puede abrir con ingreso automático)
if ($boardUrl !== '' && $boardCode === '') {
    header('Location: ' . $boardUrl);
    exit;
}

if ($boardUrl === '') {
    if (!$isTeacher) {
        boardGoMessage($plugin, 'Tu docente aún no ha creado la pizarra digital de esta clase.');
    }
    $boardCode = $plugin->generateBoardCode();
    $boardUrl = $plugin->getTizaiaBaseUrl() . '/pizarras/' . $boardCode;
    $plugin->ensureSessionBoardField();
    if (!$plugin->saveSessionBoardUrl($sessionId, $boardUrl)) {
        boardGoMessage($plugin, 'No se pudo crear la pizarra de esta clase. Inténtalo nuevamente.');
    }
}

$userInfo = api_get_user_info($userId);
if (empty($userInfo['email'])) {
    boardGoMessage($plugin, 'Tu cuenta no tiene un correo electrónico: pide al administrador que lo registre para entrar a la pizarra.');
}

header('Location: ' . $plugin->buildBoardSsoUrl($userInfo, $boardCode, $isTeacher, (string) $session['name']));
exit;
