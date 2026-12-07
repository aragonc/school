<?php
/**
 * AJAX endpoint: enlace de Google Meet de una sesión.
 *   POST action=save  session_id, meet_url   → guarda el enlace ('' lo elimina)
 */
require_once __DIR__ . '/../../config.php';

header('Content-Type: application/json; charset=utf-8');

$plugin = SchoolPlugin::create();
$plugin->requireModule('courses');
api_block_anonymous_users();

$currentUserId = api_get_user_id();
if (!$currentUserId) {
    echo json_encode(['success' => false, 'message' => 'No autenticado']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Método no permitido']);
    exit;
}

$action    = $_POST['action'] ?? '';
$sessionId = (int) ($_POST['session_id'] ?? 0);

if (!$sessionId) {
    echo json_encode(['success' => false, 'message' => 'session_id requerido']);
    exit;
}

if (!$plugin->canManageSessionMeet($sessionId, $currentUserId)) {
    echo json_encode(['success' => false, 'message' => 'No autorizado']);
    exit;
}

if ($action === 'save') {
    $meetUrl = $plugin->normalizeMeetUrl((string) ($_POST['meet_url'] ?? ''));
    if ($meetUrl === null) {
        echo json_encode([
            'success' => false,
            'message' => 'El enlace no es válido. Debe ser un enlace de Google Meet, por ejemplo: https://meet.google.com/abc-defg-hij',
        ]);
        exit;
    }

    if (!$plugin->saveSessionMeetUrl($sessionId, $meetUrl)) {
        echo json_encode(['success' => false, 'message' => 'No se pudo guardar el enlace']);
        exit;
    }

    echo json_encode(['success' => true, 'meet_url' => $meetUrl]);
    exit;
}

echo json_encode(['success' => false, 'message' => 'Acción no válida']);
