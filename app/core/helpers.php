<?php

// Renderizado de variables en views
function e(mixed $valor) : string {
    return htmlspecialchars((string) ($valor ?? ''), ENT_QUOTES, 'UTF-8');
}

// Estandarización de uri recibidas
function normalizar_uri(string $uri) {
    return strtolower($uri);
}

