<?php
$m = json_decode(file_get_contents(__DIR__ . '/missing_strings.json'), true);
foreach ($m as $idx => $str) {
    echo ($idx+1) . " => " . var_export($str, true) . "\n";
}
