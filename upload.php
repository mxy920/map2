<?php
// upload.php (robust)
header('Content-Type: application/json; charset=utf-8');

// 不让 PHP 报错直接输出到页面（否则前端解析 JSON 必炸）
ini_set('display_errors', '0');
error_reporting(E_ALL);

function json_fail($msg, $extra = []) {
    echo json_encode(array_merge(['ok' => false, 'msg' => $msg], $extra), JSON_UNESCAPED_UNICODE);
    exit;
}

try {
    $kind = $_POST['kind'] ?? '';
    if (!in_array($kind, ['image', 'svg'], true)) json_fail('invalid kind');

    if (!isset($_FILES['file'])) json_fail('no file field');
    if ($_FILES['file']['error'] !== UPLOAD_ERR_OK) json_fail('upload error', ['code' => $_FILES['file']['error']]);

    $uploadDir = __DIR__ . '/uploads';
    if (!is_dir($uploadDir) && !@mkdir($uploadDir, 0777, true)) {
        json_fail('mkdir uploads failed');
    }
    if (!is_writable($uploadDir)) json_fail('uploads not writable');

    $tmp = $_FILES['file']['tmp_name'];
    $origName = $_FILES['file']['name'] ?? 'file';
    $origNameSafe = preg_replace('/[^\w\-.]+/u', '_', $origName);

    // MIME 检测：优先 fileinfo；没有就降级用扩展名
    $mime = '';
    if (class_exists('finfo')) {
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime  = $finfo->file($tmp) ?: '';
    }

    $ext = '';
    if ($kind === 'image') {
        $allow = [
            'image/jpeg' => 'jpg',
            'image/png'  => 'png',
            'image/webp' => 'webp',
            'image/gif'  => 'gif',
        ];

        if ($mime && isset($allow[$mime])) {
            $ext = $allow[$mime];
        } else {
            // 降级：按文件扩展名
            $guess = strtolower(pathinfo($origNameSafe, PATHINFO_EXTENSION));
            if (!in_array($guess, ['jpg','jpeg','png','webp','gif'], true)) json_fail('only jpg/png/webp/gif allowed');
            $ext = ($guess === 'jpeg') ? 'jpg' : $guess;
        }
    } else {
        // SVG：很多环境会识别成 text/plain / image/svg+xml / application/xml 都可能
        if (!$mime) {
            // 降级：只认扩展名
            $guess = strtolower(pathinfo($origNameSafe, PATHINFO_EXTENSION));
            if ($guess !== 'svg') json_fail('only svg allowed');
        }

        // 额外校验：确保内容里确实有 <svg
        $contentHead = file_get_contents($tmp, false, null, 0, 2048);
        if ($contentHead === false || stripos($contentHead, '<svg') === false) {
            json_fail('file does not look like a valid SVG (missing <svg)');
        }

        $ext = 'svg';
    }

    // random_bytes 在极少环境不可用，做兼容
    $rand = function_exists('random_bytes') ? bin2hex(random_bytes(4)) : mt_rand(100000,999999);
    $saveName = date('Ymd_His') . '_' . $rand . '_' . $origNameSafe;
    $saveName = preg_replace('/\.(svg|png|jpg|jpeg|webp|gif)$/i', '', $saveName) . '.' . $ext;

    $dst = $uploadDir . '/' . $saveName;
    if (!move_uploaded_file($tmp, $dst)) json_fail('move failed');

    $baseUrl = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
    $url = $baseUrl . '/uploads/' . rawurlencode($saveName);

    echo json_encode([
        'ok' => true,
        'url' => $url,
        'name' => $origNameSafe,
        'mime' => $mime ?: 'unknown'
    ], JSON_UNESCAPED_UNICODE);

} catch (Throwable $e) {
    json_fail('server error', ['detail' => $e->getMessage()]);
}
