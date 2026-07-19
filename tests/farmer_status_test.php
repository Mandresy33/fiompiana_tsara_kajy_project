<?php
require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../src/controllers/FarmerController.php';

$controller = new App\Controllers\FarmerController();
$cases = [
    ['started', 'inProgress'],
    ['active', 'inProgress'],
    ['draft', 'notStarted'],
    ['notStarted', 'notStarted'],
    ['inProgress', 'inProgress'],
    ['finished', 'finished'],
    ['cancelled', 'suspended'],
];

$fail = false;
foreach ($cases as [$input, $expected]) {
    $actual = $controller->normalizeProjectStatus((string)$input);
    if ($actual !== $expected) {
        fwrite(STDERR, "FAIL: {$input} -> {$actual} (expected {$expected})\n");
        $fail = true;
    }
}

if ($fail) {
    exit(1);
}

echo "farmer status normalization OK\n";
