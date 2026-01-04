<?php
/**
 * 给 SVG 中的 path / g 自动加 id="state-xxx"
 * 用法：php add_state_id.php input.svg output.svg
 */

if ($argc < 3) {
    exit("Usage: php add_state_id.php input.svg output.svg\n");
}

$input  = $argv[1];
$output = $argv[2];

if (!file_exists($input)) {
    exit("Input SVG not found\n");
}

libxml_use_internal_errors(true);

$dom = new DOMDocument();
$dom->preserveWhiteSpace = false;
$dom->formatOutput = true;
$dom->load($input);

$xpath = new DOMXPath($dom);
$xpath->registerNamespace('svg', 'http://www.w3.org/2000/svg');

/**
 * 优先给 <g> 加 id
 * 如果没有 <g>，再给 <path>
 */
$nodes = $xpath->query('//svg:g');
$usePath = false;

if ($nodes->length === 0) {
    $nodes = $xpath->query('//svg:path');
    $usePath = true;
}

$index = 1;

foreach ($nodes as $node) {
    if ($node->hasAttribute('id')) {
        continue;
    }

    // 生成 state-xxx
    $id = 'state-' . str_pad($index, 3, '0', STR_PAD_LEFT);
    $node->setAttribute('id', $id);

    // 给 path 补一个 class，方便调试
    if ($usePath) {
        $node->setAttribute('class', 'clickable');
    }

    $index++;
}

$dom->save($output);

echo "Done. Added IDs: " . ($index - 1) . PHP_EOL;
