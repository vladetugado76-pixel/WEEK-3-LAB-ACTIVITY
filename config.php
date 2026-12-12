<?php
const API_BASE = 'https://jsonplaceholder.typicode.com';

function apiRequest(string $url, string $method = 'GET', ?array $payload = null): array {
    if (!function_exists('curl_init')) {
        return ['status' => 0, 'data' => null, 'error' => 'PHP cURL is not enabled. Enable the curl extension in php.ini.'];
    }
    $ch = curl_init($url);
    $headers = ['Accept: application/json'];
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CONNECTTIMEOUT => 10,
        CURLOPT_TIMEOUT => 20,
        CURLOPT_FOLLOWLOCATION => true,
    ]);
    if ($method === 'POST') {
        $headers[] = 'Content-Type: application/json';
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
    }
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    $body = curl_exec($ch);
    $error = curl_error($ch);
    $status = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    if ($body === false) return ['status' => 0, 'data' => null, 'error' => $error ?: 'The request could not reach the server.'];
    $data = json_decode($body, true);
    return ['status' => $status, 'data' => $data, 'error' => json_last_error() === JSON_ERROR_NONE ? '' : 'The API returned invalid JSON.'];
}
function e($value): string { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
function pageStart(string $title): void {
    ?><!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title><?= e($title) ?> | Mini User Directory</title><link rel="stylesheet" href="style.css"></head><body><header class="site-header"><div class="container"><a class="brand" href="users.php">Mini User Directory</a><span class="tagline">IPT 2 · Week 3 Lab</span></div></header><main class="container">
    <?php
}
function pageEnd(): void { ?></main><footer>Mini User Directory · Powered by JSONPlaceholder</footer></body></html><?php }
