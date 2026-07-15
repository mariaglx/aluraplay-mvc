<?php

namespace CursoMVC\Helper;

trait RenderHtml
{
    private const PATH_VIEW = __DIR__ . '/../../views/';

    protected function renderTemplate(string $templateNome, array $contexto = []): string
    {
        extract($contexto);
        ob_start();
        require_once self::PATH_VIEW . $templateNome . '.php';
        return ob_get_clean();
    }
}
