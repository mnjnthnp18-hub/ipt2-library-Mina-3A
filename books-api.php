<?php
header('Content-Type: application/json');
$data = json_decode(file_get_contents(__DIR__ . '/books.json'), true);
if (json_last_error() !== JSON_ERROR_NONE) {
    http_response_code(500);
    echo json_encode(['error' => 'Invalid JSON: ' . json_last_error_msg()]);
    exit;
}
$books = $data['books'];
$books = array_values(array_filter($books, function ($b) {
    if (isset($_GET['genre']) && !in_array($_GET['genre'], $b['genres'], true)) return false;
    if (isset($_GET['available']) && $_GET['available'] !== ($b['available'] ? 'true' : 'false')) return false;
    return true;
}));
echo json_encode(['count' => count($books), 'books' => $books], JSON_PRETTY_PRINT);
