<?php
$extracted = json_decode(file_get_contents(__DIR__ . '/extracted_strings.json'), true);
$base = json_decode(file_get_contents(__DIR__ . '/translations_base.json'), true);

$missing = [];
foreach ($extracted as $str) {
    if (isset($base[$str])) continue;
    // Check if any key is contained in $str or vice versa
    $matched = false;
    foreach ($base as $tr => $en) {
        if (strpos($str, $tr) !== false) {
            $matched = true;
            break;
        }
    }
    if (!$matched) {
        $missing[] = $str;
    }
}

echo "Remaining unmatched strings: " . count($missing) . "\n";
file_put_contents(__DIR__ . '/missing_strings.json', json_encode($missing, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
echo "Saved to missing_strings.json\n";
