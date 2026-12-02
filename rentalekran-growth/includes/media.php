<?php
defined('ABSPATH') || exit;

/**
 * Responsive image helpers for the checked-in WebP set in assets/img.
 * Every image ships with intrinsic width/height so the browser can reserve
 * space (no layout shift) and a srcset so phones never download desktop files.
 */
function rle_img_manifest() {
    static $data;
    if ($data === null) {
        $path = RLE_DIR . 'assets/img/manifest.json';
        $data = is_file($path) ? json_decode(file_get_contents($path), true) : array();
        if (!is_array($data)) $data = array();
    }
    return $data;
}

function rle_img_exists($name) {
    return isset(rle_img_manifest()[$name]);
}

function rle_img_url($name, $width = null) {
    $m = rle_img_manifest();
    if (!isset($m[$name])) return '';
    $sizes = $m[$name]['sizes'];
    $pick = end($sizes);
    if ($width) {
        foreach ($sizes as $w) { if ($w >= $width) { $pick = $w; break; } }
    }
    return RLE_URL . 'assets/img/' . $name . '-' . $pick . '.webp';
}

function rle_img_size($name) {
    $m = rle_img_manifest();
    return isset($m[$name]) ? array((int) $m[$name]['w'], (int) $m[$name]['h']) : array(0, 0);
}

/**
 * Print an <img> for a manifest entry.
 * $sizes is the CSS sizes attribute; $attrs may hold loading, fetchpriority, class.
 */
function rle_img($name, $alt, $sizes = '100vw', $attrs = array()) {
    $m = rle_img_manifest();
    if (!isset($m[$name])) return '';
    $entry = $m[$name];
    $set = array();
    foreach ($entry['sizes'] as $w) $set[] = esc_url(RLE_URL . 'assets/img/' . $name . '-' . $w . '.webp') . ' ' . (int) $w . 'w';
    $attrs = wp_parse_args($attrs, array('loading' => 'lazy', 'decoding' => 'async'));
    if (!empty($attrs['fetchpriority'])) unset($attrs['loading']);
    $html = '<img src="' . esc_url(rle_img_url($name, 960)) . '" srcset="' . implode(', ', $set) . '" sizes="' . esc_attr($sizes) . '" width="' . (int) $entry['w'] . '" height="' . (int) $entry['h'] . '" alt="' . esc_attr($alt) . '"';
    foreach ($attrs as $key => $value) {
        if ($value === null || $value === false) continue;
        $html .= ' ' . esc_attr($key) . '="' . esc_attr($value) . '"';
    }
    return $html . '>';
}

/** Map a product image path (assets/xyz.webp) to its manifest key. */
function rle_img_key_for_asset($relative) {
    $base = pathinfo((string) $relative, PATHINFO_FILENAME);
    return rle_img_exists($base) ? $base : '';
}

function rle_logo_img($class = '', $eager = true) {
    $w240 = RLE_URL . 'assets/img/rental-ekran-logo-240.webp';
    $w480 = RLE_URL . 'assets/img/rental-ekran-logo-480.webp';
    return '<img class="' . esc_attr($class) . '" src="' . esc_url($w240) . '" srcset="' . esc_url($w240) . ' 240w, ' . esc_url($w480) . ' 480w" sizes="200px" width="240" height="43" alt="Rental Ekran"' . ($eager ? '' : ' loading="lazy"') . ' decoding="async">';
}
