<?php
$header_path = __DIR__ . '/wp-content/themes/sports-league/header.php';
$content = file_get_contents($header_path);

$start_marker = "/* ===== KAPSAMLI TR<->EN ÇEVİRİ TABLOSU ===== */";
$end_marker = "                if (kayitliDil !== 'tr') sporDilUygula(kayitliDil);\n                });\n                </script>";

$start_pos = strpos($content, $start_marker);
$end_pos = strpos($content, $end_marker);

if ($start_pos !== false && $end_pos !== false) {
    $replacement = "</script>\n                <script src=\"<?php echo esc_url(get_template_directory_uri() . '/spor-translations.js?v=' . filemtime(get_template_directory() . '/spor-translations.js')); ?>\"></script>";
    $new_content = substr($content, 0, $start_pos) . $replacement . substr($content, $end_pos + strlen($end_marker));
    file_put_contents($header_path, $new_content);
    echo "header.php updated successfully!\n";
} else {
    echo "Markers not found! start: " . ($start_pos !== false ? 'OK' : 'FAIL') . " end: " . ($end_pos !== false ? 'OK' : 'FAIL') . "\n";
}
