<?php
$m = json_decode(file_get_contents(__DIR__ . '/missing_strings.json'), true);
echo "Count: " . count($m) . "\n";
foreach (array_slice($m, 0, 40) as $idx => $str) {
    echo ($idx+1) . ": " . $str . "\n";
}
