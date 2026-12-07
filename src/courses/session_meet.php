<?php
/**
 * AJAX endpoint: enlaces de Google Meet y pizarra digital (tizaia.app) de una sesión (solo administradores).
 *   POST action=save        session_id, meet_url[, board_url]  → guarda los enlaces ('' los elimina)
 *   POST action=save_board  session_id, board_url              → solo la pizarra (también docentes de la sesión)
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

// Docentes de la sesión (y administradores): solo el enlace de la pizarra digital
if ($action === 'save_board') {
    if (!$plugin->canManageSessionBoard($sessionId)) {
        echo json_encode(['success' => false, 'message' => 'No autorizado']);
        exit;
    }
    $boardUrl = $plugin->normalizeBoardUrl((string) ($_POST['board_url'] ?? ''));
    if ($boardUrl === null) {
        echo json_encode([
            'success' => false,
            'message' => 'El enlace de la pizarra no es válido. Debe ser un enlace de tizaia.app, por ejemplo: https://tizaia.app/pizarras/...',
        ]);
        exit;
    }
    if (!$plugin->saveSessionBoardUrl($sessionId, $boardUrl)) {
        echo json_encode(['success' => false, 'message' => 'No se pudo guardar el enlace de la pizarra']);
        exit;
    }
    echo json_encode(['success' => true, 'board_url' => $boardUrl]);
    exit;
}

if (!$plugin->canManageSessionMeet()) {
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

    // La pizarra digital (tizaia.app) es opcional en la petición: solo se toca si viene el campo
    $boardUrl = null;
    if (isset($_POST['board_url'])) {
        $boardUrl = $plugin->normalizeBoardUrl((string) $_POST['board_url']);
        if ($boardUrl === null) {
            echo json_encode([
                'success' => false,
                'message' => 'El enlace de la pizarra no es válido. Debe ser un enlace de tizaia.app, por ejemplo: https://tizaia.app/...',
            ]);
            exit;
        }
    }

    if (!$plugin->saveSessionMeetUrl($sessionId, $meetUrl)) {
        echo json_encode(['success' => false, 'message' => 'No se pudo guardar el enlace']);
        exit;
    }
    if ($boardUrl !== null && !$plugin->saveSessionBoardUrl($sessionId, $boardUrl)) {
        echo json_encode(['success' => false, 'message' => 'No se pudo guardar el enlace de la pizarra']);
        exit;
    }

    echo json_encode([
        'success' => true,
        'meet_url' => $meetUrl,
        'board_url' => $boardUrl ?? $plugin->getSessionBoardUrl($sessionId),
    ]);
    exit;
}

echo json_encode(['success' => false, 'message' => 'Acción no válida']);
