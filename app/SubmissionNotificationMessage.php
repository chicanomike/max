<?php

declare(strict_types=1);

namespace App;

final class SubmissionNotificationMessage
{
    public static function format(array $request): string
    {
        return implode("\r\n", [
            'Nueva solicitud de asesoría - MAX',
            'Nombre completo: ' . (string) ($request['nombre'] ?? ''),
            'Correo electrónico: ' . (string) ($request['correo'] ?? ''),
            'Teléfono: ' . (string) ($request['telefono'] ?? ''),
            'Servicio de interés: ' . (string) ($request['servicio'] ?? ''),
            '¿Cómo podemos ayudarte?: ' . (string) ($request['descripcion'] ?? ''),
        ]);
    }
}
