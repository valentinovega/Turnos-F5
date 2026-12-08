<?php

// Escapa valores antes de mostrarlos en HTML para evitar interpretar texto como etiquetas.
function escapar($valor)
{
    return htmlspecialchars((string) $valor, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
