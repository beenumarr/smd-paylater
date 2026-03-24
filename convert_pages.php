<?php
// Quick script to convert remaining blade files to use @extends layout
// This script helps identify which files need @extends and which don't

$files_to_check = [
    'resources/views/admin/schools/edit.blade.php',
    'resources/views/admin/schools/create.blade.php',
    'resources/views/admin/orders/create.blade.php',
    'resources/views/admin/orders/show.blade.php',
    'resources/views/admin/teachers/create.blade.php',
    'resources/views/admin/teachers/edit.blade.php',
    'resources/views/admin/teachers/show.blade.php',
    'resources/views/admin/teachers/import.blade.php',
    'resources/views/admin/payments/index.blade.php',
    'resources/views/admin/payments/create.blade.php',
    'resources/views/admin/payments/show.blade.php',
    'resources/views/admin/reports/index.blade.php',
    'resources/views/admin/settings/index.blade.php',
];

foreach ($files_to_check as $file) {
    if (file_exists($file)) {
        $content = file_get_contents($file);
        $has_extends = strpos($content, "@extends('layouts.admin')") !== false;
        echo $file . ": " . ($has_extends ? "✓ CONVERTED" : "❌ NEEDS CONVERSION") . "\n";
    }
}
