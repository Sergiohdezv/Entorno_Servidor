<?php
function responder(int $estado, array $datos): never
{
    http_response_code($estado);
    echo json_encode($datos, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

function error(int $estado, string $code, string $message): never
{
    responder($estado, ['error' => ['code' => $code, 'message' => $message]]);
}