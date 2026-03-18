<?php
// proxy.php

$url = $_GET['url'] ?? '';

if (empty($url)) {
    http_response_code(400);
    echo json_encode(['error' => 'Ingen URL angiven']);
    exit;
}

// Validera att URL:en är tillåten (viktigt för säkerheten!)
// Kommenteras bort och fyll i domänen för att aktivera

// $allowedDomains = ['api.example.com', 'another-api.com'];
// $host = parse_url($url, PHP_URL_HOST);

// if (!in_array($host, $allowedDomains)) {
//     http_response_code(403);
//     echo json_encode(['error' => 'Domän ej tillåten']);
//     exit;
// }

// Hämta data från extern URL
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);

// Vidarebefordra headers om det behövs (t.ex. Authorization)
$headers = getallheaders();
$forwardHeaders = [];
if (isset($headers['Authorization'])) {
    $forwardHeaders[] = 'Authorization: ' . $headers['Authorization'];
}
curl_setopt($ch, CURLOPT_HTTPHEADER, $forwardHeaders);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$contentType = curl_getinfo($ch, CURLINFO_CONTENT_TYPE);
curl_close($ch);

// Sätt rätt Content-Type och statuskod
http_response_code($httpCode);
header('Content-Type: ' . $contentType);
header('Access-Control-Allow-Origin: *'); // Eller specificera din domän

echo $response;
