<?php
require_once __DIR__ . '/wp-load.php';

$urls = [
    'http://localhost/spor/',
    'http://localhost/spor/pt-egitmenler/',
    'http://localhost/spor/antrenorlerimiz/',
    'http://localhost/spor/salon-ve-kiralama/',
    'http://localhost/spor/tesis-olanaklari/',
    'http://localhost/spor/uyelik-islemleri/',
    'http://localhost/spor/github-envato/'
];

$all_texts = [];

foreach ($urls as $url) {
    $ctx = stream_context_create(['http' => ['timeout' => 5, 'ignore_errors' => true]]);
    $html = @file_get_contents($url, false, $ctx);
    if (!$html) continue;

    // Load DOM
    $dom = new DOMDocument();
    @$dom->loadHTML(mb_convert_encoding($html, 'HTML-ENTITIES', 'UTF-8'));
    $xpath = new DOMXPath($dom);

    // Get all text nodes
    $nodes = $xpath->query('//text()[not(ancestor::script) and not(ancestor::style)]');
    foreach ($nodes as $n) {
        $t = trim($n->textContent);
        if (strlen($t) > 1 && !is_numeric($t) && !preg_match('/^[0-9\s\:\-\.\,\/\|\(\)\+]+$/', $t)) {
            $all_texts[$t] = true;
        }
    }

    // Get placeholders
    $inputs = $xpath->query('//*[@placeholder]');
    foreach ($inputs as $inp) {
        $ph = trim($inp->getAttribute('placeholder'));
        if ($ph) $all_texts[$ph] = true;
    }
}

$keys = array_keys($all_texts);
echo "Total unique text strings found: " . count($keys) . "\n";
file_put_contents(__DIR__ . '/extracted_strings.json', json_encode($keys, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
echo "Saved to extracted_strings.json\n";
