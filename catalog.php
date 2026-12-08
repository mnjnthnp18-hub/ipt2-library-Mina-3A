<?php
$data = json_decode(file_get_contents(__DIR__ . '/books.json'), true);
if (json_last_error() !== JSON_ERROR_NONE) {
    exit('Invalid JSON: ' . json_last_error_msg());
}
function h($value) { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
$total = 0;
$available = 0;
?>
<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><title>Library Catalog</title>
<style>body{font-family:Arial,sans-serif;margin:40px;color:#222}table{border-collapse:collapse;width:100%}th,td{border:1px solid #ccc;padding:12px;text-align:left}th{background:#234563;color:white}small{color:#555}</style></head>
<body>
<h1><?= h($data['library']) ?></h1>
<table><thead><tr><th>Title</th><th>Author</th><th>Year</th><th>Genres</th><th>Shelf</th><th>Status</th></tr></thead><tbody>
<?php foreach ($data['books'] as $b):
    $total += $b['copies'];
    if ($b['available']) $available++;
?>
<tr><td><?= h($b['title']) ?><?php if ($b['subtitle'] !== null): ?><br><small><?= h($b['subtitle']) ?></small><?php endif; ?></td>
<td><?= h($b['author']) ?></td><td><?= h($b['year']) ?></td>
<td><?= h(implode(', ', $b['genres'])) ?></td>
<td><?= h('Floor ' . $b['shelf']['floor'] . ' · ' . $b['shelf']['section']) ?></td>
<td><?= h($b['available'] ? 'Available' : 'Borrowed') ?></td></tr>
<?php endforeach; ?>
</tbody></table>
<p>Total copies: <?= h($total) ?></p><p>Available books: <?= h($available) ?></p>
</body></html>
