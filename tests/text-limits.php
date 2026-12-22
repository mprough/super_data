<?php
declare(strict_types=1);
$source = file_get_contents($argv[1]);
$start = strpos($source, 'function sdata_truncate(');
$end = strpos($source, '/** display variable', $start);
eval(substr($source, $start, $end - $start));
function verifyText($actual, $expected) {
    if ($actual !== $expected || json_encode($actual) === false) {
        throw new RuntimeException('Unexpected UTF-8 truncation');
    }
}
foreach ([150, 5000] as $limit) {
    foreach (['', 'abc', '0', '-1', '2.5', null, (string)$limit] as $value) {
        for ($i = -16; $i <= 3; $i++) {
            $pad = str_repeat('x', $limit + $i);
            $text = $pad . '😀' . str_repeat('y', 30);
            $expected = $i >= -3 ? str_repeat('x', $limit - 3) : $pad . '😀' . str_repeat('y', -4 - $i);
            verifyText(sdata_truncate($text, $value, $limit), $expected . '...');
        }
    }
}
verifyText(sdata_truncate('0', ''), '0');
verifyText(sdata_truncate("a\xffb", 3), "a�b");
verifyText(sdata_truncate('😀ñ中文', 2), '😀ñ');
verifyText(sdata_truncate('😀ñ中文', 4), '😀ñ中文');
echo "284 text checks passed\n";
