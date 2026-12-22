<?php
function apiGet(string $url): array {
    $curl = curl_init($url);

    if ($curl === false) {
        throw new RuntimeException("No se pudo iniciar cURL.");
    }

    curl_setopt_array($curl, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTPHEADER => ["Accept: application/json"],
        CURLOPT_CONNECTTIMEOUT => 5,
        CURLOPT_TIMEOUT => 10
    ]);

    $respuesta = curl_exec($curl);
    $estado = curl_getinfo($curl, CURLINFO_HTTP_CODE);
    curl_close($curl);

    if ($respuesta === false) {
        throw new RuntimeException("No se pudo conectar con la API.");
    }

    if ($estado < 200 || $estado >= 300) {
        throw new RuntimeException("La API respondió con HTTP " . $estado);
    }

    $datos = json_decode($respuesta, true, 512, JSON_THROW_ON_ERROR);

    if (!is_array($datos)) {
        throw new RuntimeException("La respuesta no tiene el formato esperado.");
    }

    return $datos;
}