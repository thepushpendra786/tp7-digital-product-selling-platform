<?php
function renderErrorPage($code, $title, $message, $hint = '') {
    if (!headers_sent()) {
        http_response_code((int)$code);
    }
    $home = defined('SITE_URL') ? SITE_URL : '/tp7_digital/';
    $safeTitle = htmlspecialchars($title, ENT_QUOTES, 'UTF-8');
    $safeMessage = htmlspecialchars($message, ENT_QUOTES, 'UTF-8');
    $safeHint = htmlspecialchars($hint, ENT_QUOTES, 'UTF-8');
    echo '<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>' . (int)$code . ' - TP7 Digital</title><link href="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/6.4.0/mdb.min.css" rel="stylesheet"><link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css"><style>body{min-height:100vh;margin:0;display:grid;place-items:center;background:#f4f7fb;color:#17202a;font-family:Arial,sans-serif}.error-shell{max-width:760px;padding:28px}.error-panel{background:#fff;border:1px solid #dde6f2;border-radius:16px;padding:34px;box-shadow:0 20px 60px rgba(15,31,52,.12)}.code{font-size:72px;line-height:1;font-weight:800;color:#2457d6}.muted{color:#667085}.actions{display:flex;gap:12px;flex-wrap:wrap;margin-top:24px}@media(max-width:600px){.code{font-size:54px}.error-panel{padding:24px}}@media(prefers-color-scheme:dark){body{background:#0f172a;color:#e5edf7}.error-panel{background:#151f33;border-color:#2e3b55}.muted{color:#a9b7cc}}</style></head><body><main class="error-shell"><section class="error-panel"><div class="code">' . (int)$code . '</div><h1>' . $safeTitle . '</h1><p class="lead muted">' . $safeMessage . '</p>' . ($safeHint ? '<p class="muted">' . $safeHint . '</p>' : '') . '<div class="actions"><a class="btn btn-primary" href="' . htmlspecialchars($home, ENT_QUOTES, 'UTF-8') . '"><i class="fas fa-home me-2"></i>Go Home</a><button class="btn btn-outline-primary" onclick="history.length>1?history.back():location.href=\'' . htmlspecialchars($home, ENT_QUOTES, 'UTF-8') . '\'"><i class="fas fa-rotate-left me-2"></i>Try Again</button></div></section></main></body></html>';
}
?>
