<?php
header('Content-Type: application/json; charset=utf-8');

// exports 目录：保存每个子区域导出的 png
$dir = __DIR__ . '/exports';

$data = [];

if (is_dir($dir)) {
    foreach (glob($dir . '/*.png') as $file) {
        $name = basename($file, '.png'); // e.g. tokyo.png → tokyo
        $data[$name] = 'exports/' . basename($file);
    }
}

// ⚠️ 永远输出合法 JSON
echo json_encode([
    'ok'   => true,
    'data' => $data
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
