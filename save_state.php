<?php
header('Content-Type: application/json; charset=utf-8');

$sid = preg_replace('/[^a-z0-9\-_]/i', '', $_POST['sid'] ?? '');
$dataUrl = $_POST['dataUrl'] ?? '';

if(!$sid || !$dataUrl){
  echo json_encode(['ok'=>false,'msg'=>'missing sid/dataUrl']); exit;
}
if(!preg_match('#^data:image/png;base64,#', $dataUrl)){
  echo json_encode(['ok'=>false,'msg'=>'invalid dataUrl']); exit;
}

$bin = base64_decode(substr($dataUrl, strpos($dataUrl, ',')+1));
if(!$bin){
  echo json_encode(['ok'=>false,'msg'=>'decode failed']); exit;
}

$dir = __DIR__ . '/exports';
if(!is_dir($dir)) mkdir($dir, 0777, true);

$path = $dir . '/' . $sid . '.png';
file_put_contents($path, $bin);

$url = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\') . '/exports/' . $sid . '.png';
echo json_encode(['ok'=>true,'url'=>$url]);
