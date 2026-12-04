<?php

// 1. Create admin.blade.php
$header = file_get_contents('../Project WEB native/Admin/layout/header.php');
$sidebar = file_get_contents('../Project WEB native/Admin/layout/sidebar.php');
$footer = file_get_contents('../Project WEB native/Admin/layout/footer.php');

// Clean up header
$header = preg_replace('/<\?php\s+include\s+\'sidebar\.php\';\s*\?>/', '', $header);

// Clean up sidebar
$sidebar = preg_replace('/<\?php.*?basename\(\$_SERVER\[\'PHP_SELF\'\]\);.*?\?>/s', '', $sidebar);
// Replace active state logic with request()->is()
$sidebar = preg_replace('/<\?=\s*\(\$current_page\s*==\s*\'(.*?)\'\)\s*\?\s*\'(.*?)\'\s*:\s*\'(.*?)\'\s*\?>/', '{{ request()->is(\'admin/$1*\') ? \'$2\' : \'$3\' }}', $sidebar);
$sidebar = preg_replace('/<\?=\s*\(\$current_page\s*==\s*\'kamar\.php\'\s*\|\|\s*\$current_page\s*==\s*\'tambah_kamar\.php\'\s*\|\|\s*\$current_page\s*==\s*\'edit_kamar\.php\'\)\s*\?\s*\'(.*?)\'\s*:\s*\'(.*?)\'\s*\?>/', '{{ request()->is(\'admin/kamar*\') ? \'$1\' : \'$2\' }}', $sidebar);
$sidebar = str_replace('.php', '', $sidebar);
$sidebar = str_replace('href="', 'href="{{ url(\'admin/', $sidebar);
$sidebar = str_replace('href="{{ url(\'admin/../logout', 'href="{{ route(\'logout\'', $sidebar);
// fix quotes
$sidebar = preg_replace('/href="\{\{ url\(\'admin\/(.*?)\"\s*/', 'href="{{ url(\'admin/$1\') }}" ', $sidebar);

// Put it together
$layout = $header . "\n" . $sidebar . "\n" . 
'<main class="md:ml-64 p-6 min-h-screen relative flex flex-col pt-20 md:pt-6">' . "\n" .
'    @yield(\'content\')' . "\n" .
'</main>' . "\n" .
$footer;

file_put_contents('resources/views/layouts/admin.blade.php', $layout);

// 2. Convert views
$files = glob('../Project WEB native/Admin/*.php');
foreach ($files as $file) {
    $content = file_get_contents($file);
    
    // Extract everything between include 'layout/header.php' and include 'layout/footer.php' (or similar)
    $pattern = '/include\s+[\'"]layout\/header\.php[\'"];?(.*?)(?:include\s+[\'"]layout\/footer\.php[\'"];?|$)/s';
    if (preg_match($pattern, $content, $matches)) {
        $body = $matches[1];
        
        // Convert to blade
        $body = "@extends('layouts.admin')\n\n@section('content')\n" . trim($body) . "\n@endsection";
        
        // Convert basic <?= and <?php echo
        $body = preg_replace('/<\?=\s*(.*?)\s*\?>/s', '{{ $1 }}', $body);
        $body = preg_replace('/<\?php\s+echo\s+(.*?);\s*\?>/s', '{{ $1 }}', $body);
        
        // Simple conversions for PHP logic will need manual touch up, but we save the initial pass
        $basename = basename($file, '.php');
        file_put_contents("resources/views/admin/{$basename}.blade.php", $body);
        echo "Converted $basename\n";
    }
}
echo "Done.\n";
