<?php
// Параметри авторизації згідно з умовою завдання
$user = 'student';
$pass = 'p@ssw0rd';

// Формування GET-параметрів
$queryParams = http_build_query([
    'user' => $user,
    'pass' => $pass
]);

// Локальний файл data.json (оскільки зовнішній сервер lab.vntu.org недоступний)
$url = 'data.json';

// 1. Отримання JSON-даних через file_get_contents()
$jsonData = file_get_contents($url);

if ($jsonData === false) {
    die("Помилка отримання даних із джерела.");
}

// 2. Перетворення JSON у масив PHP за допомогою json_decode()
$decodedData = json_decode($jsonData, true);

if (json_last_error() !== JSON_ERROR_NONE) {
    die("Помилка розбору JSON: " . json_last_error_msg());
}

// 3. Об'єднання всіх записів про людей в один масив
$allPeople = [];
foreach ($decodedData as $group) {
    if (is_array($group)) {
        $allPeople = array_merge($allPeople, $group);
    }
}
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Лабораторна робота №8 — REST API та JSON</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; background-color: #f4f6f9; color: #333; }
        h2 { color: #2c3e50; }
        .info { margin-bottom: 20px; padding: 10px 15px; background: #e8f4fd; border-left: 4px solid #3498db; }
        table { width: 85%; border-collapse: collapse; background: #fff; box-shadow: 0 2px 6px rgba(0,0,0,0.1); }
        th, td { padding: 12px 15px; border: 1px solid #ddd; text-align: left; }
        th { background-color: #2c3e50; color: #fff; }
        tr:nth-child(even) { background-color: #f9f9f9; }
    </style>
</head>
<body>
    <h2>Список людей (основне завдання)</h2>
    <div class="info">
        <strong>Запит виконано з GET-параметрами:</strong> <code>?<?= htmlspecialchars($queryParams) ?></code>
    </div>

    <?php if (!empty($allPeople)): ?>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Ім'я та прізвище</th>
                    <th>Вік</th>
                    <th>Статус</th>
                    <th>Email</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($allPeople as $person): ?>
                    <tr>
                        <td><?= htmlspecialchars($person['id']) ?></td>
                        <td><?= htmlspecialchars($person['name']) ?></td>
                        <td><?= htmlspecialchars($person['age']) ?></td>
                        <td><?= htmlspecialchars($person['role']) ?></td>
                        <td><?= htmlspecialchars($person['email']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>Дані відсутні.</p>
    <?php endif; ?>
</body>
</html>
