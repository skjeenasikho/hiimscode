<?php 
if (!function_exists('dd')) {
    function dd($data) {
        // echo '<pre>';
        // print_r($data);
        // echo '</pre>';
        // exit;
        echo '<pre>' . json_encode($data, JSON_PRETTY_PRINT) . '</pre>';
        exit;
    }
}
if (!function_exists('cleanHeight')) {
   function cleanHeight($raw) {
    // Decode HTML entities like &#039; to '
    $decoded = html_entity_decode($raw);

    // Match the first valid pattern like 5'3 or 5' or 6'
    if (preg_match_all("/\d{1,2}/", $decoded, $matches)) {
        $parts = $matches[0];
        if (count($parts) >= 2) {
            return "{$parts[0]}'{$parts[1]}";
        } elseif (count($parts) === 1) {
            return "{$parts[0]}'";
        }
    }

    // fallback
    return trim($decoded);
}
}

if(!function_exists('parseSerializedField')){
 function parseSerializedField($value) {
    // Return empty if null, N;, or just whitespace
    if (empty($value) || trim($value) === 'N;' || strtolower(trim($value)) === 'null') {
        return '';
    }

    // Attempt to unserialize
    $unserialized = @unserialize($value);

    // If successful and is an array, return comma-separated string
    if ($unserialized !== false && is_array($unserialized)) {
        return implode(', ', $unserialized);
    }

    // Fallback: return raw value
    return html_entity_decode($value);  // decode any HTML entities too
}   
}