<?php
// Simple routing system
$request = $_SERVER['REQUEST_URI'];
$path = parse_url($request, PHP_URL_PATH);
$path = trim($path, '/');

// Remove query parameters and fragments
$path = explode('?', $path)[0];

// Define routes
$routes = [
    '' => 'home',
    'home' => 'home',
    'services' => 'services',
    'services/strategic-intelligence' => 'services/strategic-intelligence',
    'services/operational-excellence' => 'services/operational-excellence',
    'services/innovation-partnership' => 'services/innovation-partnership',
    'case-studies' => 'case-studies',
    'case-studies/fashion' => 'case-studies/fashion',
    'case-studies/electronics' => 'case-studies/electronics',
    'case-studies/beauty' => 'case-studies/beauty',
    'china-expertise' => 'china-expertise',
    'industry-fashion' => 'industry-fashion',
    'industry-electronics' => 'industry-electronics',
    'industry-beauty' => 'industry-beauty',
    'industry-automotive' => 'industry-automotive',
    'industry-pharmaceuticals' => 'industry-pharmaceuticals',
    'about' => 'about',
    'contact' => 'contact',
    'pricing' => 'pricing',
    'blog' => 'blog',
    'resources' => 'resources',
    'resources/whitepapers' => 'resources/whitepapers',
    'china-expertise/tmall' => 'china-expertise/tmall',
    'china-expertise/taobao' => 'china-expertise/taobao',
    'china-expertise/jd' => 'china-expertise/jd',
    'industries' => 'industries',
    'industries/fashion' => 'industries/fashion',
    'industries/electronics' => 'industries/electronics',
    'industries/beauty' => 'industries/beauty',
    'industries/automotive' => 'industries/automotive',
    'about' => 'about',
    'contact' => 'contact',
    'pricing' => 'pricing',
    'resources' => 'resources',
    'resources/whitepapers' => 'resources/whitepapers',
    'resources/case-studies' => 'resources/case-studies',
    'resources/api-docs' => 'resources/api-docs',
    'resources/webinars' => 'resources/webinars',
    'blog' => 'blog',
    'careers' => 'careers',
    'security' => 'security',
    'compliance' => 'compliance',
    'roi-calculator' => 'roi-calculator'
];

// Get the page to display
$page = isset($routes[$path]) ? $routes[$path] : '404';

// Include the appropriate page file
$file_path = "pages/" . $page . ".php";
if (file_exists($file_path)) {
    include $file_path;
} else {
    include "pages/404.php";
}
?>