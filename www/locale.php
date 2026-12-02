<?php
// Site languages: one per language represented in the keyboard catalogue.
// name: native name in the switcher; og: Open Graph locale; local / remote: keyboards selected by default.
$languages = array(
    'en' => array('name' => 'English', 'og' => 'en_US', 'local' => 'us-pc', 'remote' => 'fr-pc'),
    'fr' => array('name' => 'Français', 'og' => 'fr_FR', 'local' => 'fr-pc', 'remote' => 'us-pc'),
);

// Strings of a language, completed with English for any missing key.
function localeStrings($lang) {
    $strings = require __DIR__ . '/locales/en.php';
    if ($lang !== 'en') {
        $strings = array_replace($strings, require __DIR__ . '/locales/' . $lang . '.php');
    }
    return $strings;
}

// Language from Accept-Language: the supported one with the highest quality, English otherwise.
function browserLanguage($languages) {
    $accept = isset($_SERVER['HTTP_ACCEPT_LANGUAGE']) ? $_SERVER['HTTP_ACCEPT_LANGUAGE'] : '';
    preg_match_all('/([a-z]{2})(?:-[a-z0-9]+)?\s*(?:;\s*q=([0-9.]+))?/i', $accept, $matches, PREG_SET_ORDER);
    $best = 'en';
    $bestQuality = -1;
    foreach ($matches as $match) {
        $code = strtolower($match[1]);
        $quality = isset($match[2]) && $match[2] !== '' ? (float) $match[2] : 1.0;
        if (isset($languages[$code]) && $quality > $bestQuality) {
            $best = $code;
            $bestQuality = $quality;
        }
    }
    return $best;
}
