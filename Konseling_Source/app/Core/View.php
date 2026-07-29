<?php

namespace App\Core;

class View
{
    public static function render(string $view, array $data = [], string $layout = 'layouts/app'): void
    {
        echo self::renderRaw($view, $data, $layout);
    }

    public static function renderRaw(string $view, array $data = [], ?string $layout = 'layouts/app'): string
    {
        extract($data, EXTR_SKIP);

        ob_start();
        require ROOT_PATH . '/app/Views/' . $view . '.php';
        $content = ob_get_clean();

        if ($layout === null) {
            return $content;
        }

        ob_start();
        require ROOT_PATH . '/app/Views/' . $layout . '.php';
        return ob_get_clean();
    }
}

