<?php
// Визначаємо URL до скрипту json.php на поточному сервері
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? "https://" : "http://";
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';
$dir = rtrim(dirname($_SERVER['PHP_SELF']), '/\\');
$apiUrl = $protocol . $host . $dir . '/json.php';

// Отримуємо JSON через cURL (альтернатива file_get_contents для локальних HTTP-запитів)
$ch = curl_init($apiUrl);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$response = curl_exec($ch);
curl_close($ch);

// Якщо cURL не спрацював (наприклад, при запуску через CLI), читаємо напряму через запуск скрипту
if ($response === false || empty($response)) {
    ob_start();
    include 'json.php';
    $response = ob_get_clean();
}

$surveys = json_decode($response, true);
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Бонусне завдання — Результати анкетування</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; background-color: #f4f6f9; color: #333; }
        h2 { color: #2c3e50; }
        table { width: 90%; border-collapse: collapse; background: #fff; box-shadow: 0 2px 6px rgba(0,0,0,0.1); }
        th, td { padding: 12px 15px; border: 1px solid #ddd; text-align: left; }
        th { background-color: #27ae60; color: #fff; }
        tr:nth-child(even) { background-color: #f9f9f9; }
    </style>
</head>
<body>
    <h2>Результати анкетування (дані з json.php)</h2>

    <?php if (!empty($surveys) && is_array($surveys)): ?>
        <table>
            <thead>
                <tr>
                    <th>Ім'я респондента</th>
                    <th>Email</th>
                    <th>Питання 1</th>
                    <th>Питання 2</th>
                    <th>Питання 3</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($surveys as $item): ?>
                    <tr>
                        <td><?= htmlspecialchars($item['name'] ?? '') ?></td>
                        <td><?= htmlspecialchars($item['email'] ?? '') ?></td>
                        <td><?= htmlspecialchars($item['answers']['Питання 1'] ?? '-') ?></td>
                        <td><?= htmlspecialchars($item['answers']['Питання 2'] ?? '-') ?></td>
                        <td><?= htmlspecialchars($item['answers']['Питання 3'] ?? '-') ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>Не вдалося завантажити дані анкет.</p>
    <?php endif; ?>
</body>
</html>
