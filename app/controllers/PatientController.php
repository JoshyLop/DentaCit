<?php

declare(strict_types=1);

class PatientController
{
    public function index(): void
    {
        http_response_code(200);

        $viewFile = __DIR__ . '/../views/patient/index.php';
        if (!file_exists($viewFile)) {
            http_response_code(500);
            echo '500 - Vista no encontrada';
            return;
        }

        require $viewFile;
    }

    public function paciente(): void
    {
        http_response_code(200);

        // Nota: las vistas HTML están en public/views/...
        $viewFile = __DIR__ . '/../../public/views/patient/Paciente.html';
        if (!file_exists($viewFile)) {

            http_response_code(500);
            echo '500 - Vista no encontrada';
            return;
        }

        require $viewFile;
    }
}



