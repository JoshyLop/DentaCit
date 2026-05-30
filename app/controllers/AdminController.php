<?php

declare(strict_types=1);

class AdminController
{
    public function dashboard(): void
    {
        // Nota: las vistas HTML están en public/views/...
        $viewFile = __DIR__ . '/../../public/views/admin/Dashboard.html';

        if (!file_exists($viewFile)) {
            http_response_code(500);
            echo '500 - Vista no encontrada';
            return;
        }
        require $viewFile;
    }

    public function login(): void
    {
        $viewFile = __DIR__ . '/../../public/views/admin/Login.html';

        if (!file_exists($viewFile)) {
            http_response_code(500);
            echo '500 - Vista no encontrada';
            return;
        }
        require $viewFile;
    }
}

