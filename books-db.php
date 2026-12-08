<?php
header('Content-Type: application/json');
mysqli_report(MYSQLI_REPORT_OFF);
$conn = new mysqli('localhost', 'root', '', 'ipt2');
if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode(['error' => 'Database connection failed']);
    exit;
}
$conn->set_charset('utf8mb4');
$result = $conn->query('SELECT * FROM books ORDER BY isbn');
if (!$result) {
    http_response_code(500);
    echo json_encode(['error' => 'Database query failed']);
    exit;
}
$rows = $result->fetch_all(MYSQLI_ASSOC);
$books = [];
foreach ($rows as $r) {
    $books[] = [
        'isbn' => $r['isbn'], 'title' => $r['title'], 'author' => $r['author'],
        'year' => (int)$r['year'], 'copies' => (int)$r['copies'],
        'available' => (int)$r['available'] === 1,
        'subtitle' => $r['subtitle'], 'genres' => explode(',', $r['genres']),
        'shelf' => ['floor' => (int)$r['shelf_floor'], 'section' => $r['shelf_section']]
    ];
}
echo json_encode(['count' => count($books), 'books' => $books], JSON_PRETTY_PRINT);
$conn->close();
