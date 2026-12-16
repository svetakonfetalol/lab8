<?php
header('Content-Type: application/json; charset=utf-8');

$file = 'surveys.txt';
$results = [];

if (file_exists($file)) {
    $lines = file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        // Розбиваємо рядок анкети на частини за роздільником " | "
        $parts = explode(' | ', $line);
        $entry = [
            'name' => '',
            'email' => '',
            'answers' => []
        ];

        foreach ($parts as $part) {
            if (strpos($part, "Ім'я:") === 0) {
                $entry['name'] = trim(str_replace("Ім'я:", '', $part));
            } elseif (strpos($part, 'Email:') === 0) {
                $entry['email'] = trim(str_replace('Email:', '', $part));
            } elseif (strpos($part, 'Питання') === 0) {
                list($qKey, $qVal) = explode(':', $part, 2);
                $entry['answers'][trim($qKey)] = trim($qVal);
            }
        }
        $results[] = $entry;
    }
}

echo json_encode($results, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
