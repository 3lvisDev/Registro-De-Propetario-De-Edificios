<?php

namespace App\Helpers;

final class PlainText
{
    public static function clean(mixed $value): mixed
    {
        // Conservar null y tipos inválidos para que FormRequest los valide.
        if (! is_string($value)) {
            return $value;
        }

        // Quitar contenido de bloques de script/estilo bien formados y tags HTML.
        // No es una frontera de seguridad XSS: las vistas deben escapar la salida.
        $plain = preg_replace('~<(script|style)\b[^>]*>.*?</\1\s*>~is', '', $value);

        return strip_tags($plain ?? $value);
    }
}
