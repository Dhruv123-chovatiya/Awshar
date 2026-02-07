<?php
/**
 * Standalone config when running without database.
 * Include this at the top of index.php and other entry pages.
 */

if (!defined('THEME_STANDALONE')) {
    define('THEME_STANDALONE', true);
}

// Helper: image URL (standalone path or assets path)
function theme_img($path, $assets_subdir = '') {
    $base = $GLOBALS['base_url'] ?? '';
    if ($path === '' || strpos($path, '/') !== false) {
        return $base . '/' . ltrim($path, '/');
    }
    return $base . '/assets/img/customers/' . ($assets_subdir ? $assets_subdir . '/' : '') . $path;
}

// Helper: use either mysqli result or array of rows
function as_rows($result_or_array) {
    if (is_array($result_or_array)) {
        return $result_or_array;
    }
    if ($result_or_array instanceof mysqli_result) {
        $out = [];
        while ($row = mysqli_fetch_array($result_or_array)) {
            $out[] = $row;
        }
        return $out;
    }
    return [];
}

$live_web = 0;
$base_url = (isset($_SERVER['REQUEST_SCHEME']) ? $_SERVER['REQUEST_SCHEME'] : 'http') . '://' . ($_SERVER['HTTP_HOST'] ?? 'localhost:8080');
$base_url = rtrim($base_url, '/');
// When running from theme-22 folder (php -S from theme-22), assets are at /css/... not /theme-22/css/...
$theme_uri = (basename(getcwd()) === 'theme-22' || basename(__DIR__) === 'theme-22') ? '' : '/theme-22';

$customer_data = [
    'logo'           => 'img/logo/pisum-logo.png',
    'comany_name'    => 'Pisum Foods',
    'live_website'   => '',
    'username'       => '',
];

// Product categories for nav (id, name)
$product_cat_sql = [
    ['id' => '1', 'name' => 'Fruits'],
    ['id' => '2', 'name' => 'Vegetables'],
    ['id' => '3', 'name' => 'Spices'],
    ['id' => '4', 'name' => 'Grains & Cereal'],
    ['id' => '5', 'name' => 'Beverages'],
];

// Slider (name, img_link) - paths relative to project root
$slider_sql = [
    ['name' => 'Global Quality Food Exporter From India', 'img_link' => 'img/banner/slider-1.jpg'],
    ['name' => 'We Export Food Worldwide', 'img_link' => 'img/banner/slider-2.jpg'],
    ['name' => 'Spices, Fruits & Vegetables', 'img_link' => 'img/banner/slider-3.jpg'],
];

// Why choose us (img_link, heading, content)
$whyus_sql = [
    ['img_link' => 'img/icon-img/49.png', 'heading' => 'Quality Assured', 'content' => 'We ensure international quality standards for all our food exports.'],
    ['img_link' => 'img/icon-img/50.png', 'heading' => 'Global Reach', 'content' => 'Exporting to multiple countries with reliable logistics and partnerships.'],
    ['img_link' => 'img/icon-img/55.png', 'heading' => 'Trusted Partner', 'content' => 'Years of experience in food export and import from India.'],
];

// About (img_link, heading, content)
$about_sql = [
    ['img_link' => 'img/banner/about-banner.jpg', 'heading' => 'About Pisum Foods', 'content' => 'As the land of spices, India exports tons of various kinds of food. Pisum Foods offers various types of food export as well as spices export from India. Being among the leading food export companies in India, we ensure our services conform to international quality standards.'],
];

// Popular products (id, name, main_img)
$products_sql = [
    ['id' => '1', 'name' => 'Mango', 'main_img' => 'img/product/fruits/mango.jpg'],
    ['id' => '2', 'name' => 'Turmeric', 'main_img' => 'img/product/spices/turmeric.jpg'],
    ['id' => '3', 'name' => 'Onion', 'main_img' => 'img/product/vegetables/Onion.jpg'],
    ['id' => '4', 'name' => 'Rice', 'main_img' => 'img/product/grains-and-cereal/Rice.jpg'],
];

// Videos (link)
$videos_sql = [];

// Gallery (img_link)
$gallery_sql = [
    ['img_link' => 'img/banner/slider-1.jpg'],
    ['img_link' => 'img/banner/slider-2.jpg'],
    ['img_link' => 'img/banner/vegetable-banner.jpg'],
];

// Testimonials (name, img_link, content)
$testimonial_sql = [
    ['name' => 'Client', 'img_link' => 'img/testimonial/CYDA_Logo.png', 'content' => 'Reliable partner for quality food exports from India.'],
];

// Certificates (img_link)
$certificate_sql = [
    ['img_link' => 'img/certificates/certi1.png'],
    ['img_link' => 'img/certificates/certi2.png'],
    ['img_link' => 'img/certificates/certi3.png'],
];

// About page (when no DB)
if (!isset($export_country_sql)) $export_country_sql = [];
if (!isset($team_sql)) $team_sql = [];
