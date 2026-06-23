<?php
$month = 6;
$year = 2026;

// Test CSV generation
$csvOutput = fopen('php://temp', 'w');
fprintf($csvOutput, chr(0xEF).chr(0xBB).chr(0xBF));
fputcsv($csvOutput, ['No', 'Nama', 'NIM', '1', '2'], ',', '"');
fputcsv($csvOutput, [1, 'Test User', 'NIM001', 'H', 'A'], ',', '"');
rewind($csvOutput);
$content = stream_get_contents($csvOutput);
fclose($csvOutput);

echo "CSV generated: " . strlen($content) . " bytes\n";
echo "Content:\n";
echo $content;

// Test response headers
echo "\n\n--- Testing response ---\n";
$fileName = 'test_export.csv';
echo "Content-Type: text/csv; charset=UTF-8\n";
echo "Content-Disposition: attachment; filename=\"{$fileName}\"\n";
echo "Content length: " . strlen($content) . " bytes\n";
