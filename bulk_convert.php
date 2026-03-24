<?php
// Simple script to convert remaining files
// Replaces <!DOCTYPE html... through </head> with @extends pattern

$files = [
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

$page_titles = [
    'schools/edit' => 'Edit School',
    'schools/create' => 'Add School',
    'orders/create' => 'Create Order',
    'orders/show' => 'Order Details',
    'teachers/create' => 'Add Teacher',
    'teachers/edit' => 'Edit Teacher',
    'teachers/show' => 'Teacher Profile',
    'teachers/import' => 'Import Teachers',
    'payments/index' => 'Payments',
    'payments/create' => 'Create Payment',
    'payments/show' => 'Payment Details',
    'reports/index' => 'Reports',
    'settings/index' => 'Settings',
];

foreach ($files as $file) {
    if (!file_exists($file)) {
        echo "❌ $file not found\n";
        continue;
    }
    
    $content = file_get_contents($file);
    
    // Check if already converted
    if (strpos($content, "@extends('layouts.admin')") !== false) {
        echo "✓ $file already converted\n";
        continue;
    }
    
    // Find </head> tag
    $pos = strpos($content, '</head>');
    if ($pos === false) {
        echo "⚠ $file has no </head> tag\n";
        continue;
    }
    
    // Find </body> tag (to remove old HTML structure)
    $body_close_pos = strrpos($content, '</body>');
    if ($body_close_pos === false) {
        echo "⚠ $file has no </body> tag\n";
        continue;
    }
    
    // Extract just the main content (between sidebar include and </body>)
    $main_content_start = strpos($content, '<main');
    if ($main_content_start === false) {
        echo "⚠ $file has no <main> tag\n";
        continue;
    }
    
    // Get everything from <main> until </main>
    $main_start = $main_content_start;
    $main_end = strrpos($content, '</main>') + 7;  // +7 for </main>
    
    if ($main_end <= $main_start) {
        echo "⚠ $file: Could not extract main content\n";
        continue;
    }
    
    $main_content = substr($content, $main_start, $main_end - $main_start);
    
    // Extract page from file path for title
    preg_match('/admin\/([a-z]+\/[a-z]+)/', $file, $matches);
    $page_key = $matches[1] ?? 'page';
    $title = $page_titles[$page_key] ?? ucfirst(str_replace('/', ' ', $page_key));
    
    // Build new content
    $new_content = "@extends('layouts.admin')\n\n";
    $new_content .= "@section('title', '$title')\n";
    $new_content .= "@section('page-title', '$title')\n\n";
    $new_content .= "@section('content')\n";
    $new_content .= $main_content;
    $new_content .= "\n@endsection\n";
    
    file_put_contents($file, $new_content);
    echo "✓ Converted: $file\n";
}

echo "\nDone!\n";
