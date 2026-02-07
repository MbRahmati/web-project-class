<?php

/**
 * Format price with currency symbol
 * @param int $amount Price in Tomans
 * @return string Formatted price
 */
function formatPrice($amount) {
    return number_format($amount) . ' ' . CURRENCY_SYMBOL;
}

/**
 * Convert English digits to Persian digits
 * @param string $string
 * @return string
 */
function toPersianNum($string) {
    $persian_digits = ['۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹'];
    $english_digits = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];
    
    $string = str_replace($english_digits, $persian_digits, $string);
    // Also format the comma from number_format to something cleaner if needed, 
    // but usually standard comma is fine or we can use Persian comma '،'
    return $string;
}

/**
 * Format price and convert to Persian digits
 * @param int $amount
 * @return string
 */
function formatPricePersian($amount) {
    return toPersianNum(number_format($amount)) . ' ' . CURRENCY_SYMBOL;
}

/**
 * Sanitize input
 * @param string $data
 * @return string
 */
function sanitize($data) {
    return htmlspecialchars(strip_tags(trim($data)));
}

/**
 * Simple flash message setter
 */
function setFlashMessage($key, $message, $type = 'success') {
    $_SESSION['flash'][$key] = [
        'message' => $message,
        'type' => $type
    ];
}

/**
 * Simple flash message getter
 */
function getFlashMessage($key) {
    if (isset($_SESSION['flash'][$key])) {
        $msg = $_SESSION['flash'][$key];
        unset($_SESSION['flash'][$key]);
        return $msg;
    }
    return null;
}

/**
 * Check if user is logged in
 * @return bool
 */
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

/**
 * Check if user is admin
 * @return bool
 */
function isAdmin() {
    return isset($_SESSION['is_admin']) && $_SESSION['is_admin'] === true;
}

/**
 * Redirect helper
 */
function redirect($url) {
    header("Location: " . BASE_URL . $url);
    exit;
}

// Simple layout helper
function asset($path) {
    $path = ltrim($path, '/');
    if (strpos($path, 'assets/') === 0) {
        return BASE_URL . $path;
    }
    return BASE_URL . 'assets/' . $path;
}

/**
 * Gregorian to Jalali Conversion
 * based on jdf.php (simplified)
 */
function gregorian_to_jalali($gy, $gm, $gd, $mod = '') {
    $g_d_m = [0, 31, 28, 31, 30, 31, 30, 31, 31, 30, 31, 30, 31];
    $jy = ($gy <= 1600) ? 0 : 979;
    $gy -= ($gy <= 1600) ? 621 : 1600;
    $gy2 = ($gm > 2) ? ($gy + 1) : $gy;
    $days = (365 * $gy) + ((int)(($gy2 + 3) / 4)) - ((int)(($gy2 + 99) / 100)) + ((int)(($gy2 + 399) / 400)) - 80 + $gd + $g_d_m[$gm - 1];
    $jy += 33 * ((int)($days / 12053));
    $days %= 12053;
    $jy += 4 * ((int)($days / 1461));
    $days %= 1461;
    $jy += (int)(($days - 1) / 365);
    if ($days > 365) $days = ($days - 1) % 365;
    $jm = ($days < 186) ? 1 + (int)($days / 31) : 7 + (int)(($days - 186) / 30);
    $jd = 1 + (($days < 186) ? ($days % 31) : (($days - 186) % 30));
    return ($mod === '') ? [$jy, $jm, $jd] : $jy . $mod . $jm . $mod . $jd;
}

/**
 * Format date to Shamsi
 * @param string $date (Y-m-d H:i:s)
 * @param string $format (only supports simple Y/m/d H:i for now)
 * @return string
 */
function formatDatePersian($date) {
    $timestamp = strtotime($date);
    list($gy, $gm, $gd) = explode('-', date('Y-m-d', $timestamp));
    $j_date_array = gregorian_to_jalali($gy, $gm, $gd);
    
    // Simple formatting: YYYY/MM/DD HH:MM
    $time = date('H:i', $timestamp);
    
    return toPersianNum($j_date_array[0] . '/' . sprintf('%02d', $j_date_array[1]) . '/' . sprintf('%02d', $j_date_array[2]) . ' ' . $time);
}
