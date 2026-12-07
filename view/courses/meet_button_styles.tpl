{# Estilos del botón animado "¡Entrar a clase!" (Google Meet) y del botón "Pizarra" (tizaia.app). Usado en courses.tpl, home.tpl y start.tpl #}
<style>
    /* Botón animado "Entrar a clase" (Google Meet) */
    .btn-meet-join {
        position: relative; display: inline-flex; align-items: center; justify-content: center; gap: 7px;
        padding: 7px 16px; border-radius: 999px; border: 2px solid #fff;
        background: linear-gradient(90deg, #00c853, #00a843, #00c853); background-size: 200% 100%;
        color: #fff !important; font-weight: 800; font-size: 14px; letter-spacing: .3px;
        text-decoration: none !important; white-space: nowrap; cursor: pointer;
        box-shadow: 0 0 0 0 rgba(0, 200, 83, .7);
        animation: meetPulse 1.6s infinite, meetShine 3s linear infinite;
        transition: transform .15s ease;
    }
    .btn-meet-join.d-none { display: none !important; }
    .btn-meet-join:hover { transform: scale(1.07); animation-play-state: paused, running; }
    .btn-meet-join-block { display: flex; width: 100%; }
    .btn-meet-join .meet-icon { animation: meetWiggle 1.6s ease-in-out infinite; }
    .btn-meet-join .meet-live-dot {
        width: 9px; height: 9px; border-radius: 50%; background: #ff1744; box-shadow: 0 0 0 2px #fff;
        animation: meetBlink 1s steps(2, start) infinite;
    }
    @keyframes meetPulse {
        0%   { box-shadow: 0 0 0 0 rgba(0, 200, 83, .7); }
        70%  { box-shadow: 0 0 0 14px rgba(0, 200, 83, 0); }
        100% { box-shadow: 0 0 0 0 rgba(0, 200, 83, 0); }
    }
    @keyframes meetShine { 0% { background-position: 0% 0; } 100% { background-position: 200% 0; } }
    @keyframes meetWiggle {
        0%, 60%, 100% { transform: rotate(0); }
        70% { transform: rotate(-15deg); } 80% { transform: rotate(15deg); } 90% { transform: rotate(-8deg); }
    }
    @keyframes meetBlink { to { visibility: hidden; } }
    @media (max-width: 575px) { .btn-meet-join { padding: 6px 12px; font-size: 12px; } }
    /* Botón "Pizarra" (pizarra digital de tizaia.app) */
    .btn-board-join {
        display: inline-flex; align-items: center; justify-content: center; gap: 7px;
        padding: 7px 16px; border-radius: 999px; border: 2px solid #fff;
        background: linear-gradient(135deg, #7c3aed, #5b21b6);
        color: #fff !important; font-weight: 800; font-size: 14px; letter-spacing: .3px;
        text-decoration: none !important; white-space: nowrap; cursor: pointer;
        box-shadow: 0 2px 6px rgba(91, 33, 182, .35);
        transition: transform .15s ease, box-shadow .15s ease;
    }
    .btn-board-join.d-none { display: none !important; }
    .btn-board-join:hover { transform: scale(1.07); box-shadow: 0 4px 12px rgba(91, 33, 182, .5); }
    .btn-board-join-block { display: flex; width: 100%; }
    @media (max-width: 575px) { .btn-board-join { padding: 6px 12px; font-size: 12px; } }
    @media (prefers-reduced-motion: reduce) {
        .btn-meet-join, .btn-meet-join .meet-icon, .btn-meet-join .meet-live-dot { animation: none; }
    }
</style>
