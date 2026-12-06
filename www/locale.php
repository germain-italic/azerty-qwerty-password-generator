<?php
// Site languages: one per language represented in the keyboard catalogue.
// name: native name in the switcher; og: Open Graph locale; local / remote: keyboards selected by default.
$languages = array(
    'en' => array('name' => 'English', 'og' => 'en_US', 'local' => 'us-pc', 'remote' => 'fr-pc'),
    'fr' => array('name' => 'Français', 'og' => 'fr_FR', 'local' => 'fr-pc', 'remote' => 'us-pc'),
    'de' => array('name' => 'Deutsch', 'og' => 'de_DE', 'local' => 'de-pc', 'remote' => 'us-pc'),
    'es' => array('name' => 'Español', 'og' => 'es_ES', 'local' => 'es-pc', 'remote' => 'us-pc'),
    'it' => array('name' => 'Italiano', 'og' => 'it_IT', 'local' => 'it-pc', 'remote' => 'us-pc'),
    'cs' => array('name' => 'Čeština', 'og' => 'cs_CZ', 'local' => 'cs-pc', 'remote' => 'us-pc'),
    'fi' => array('name' => 'Suomi', 'og' => 'fi_FI', 'local' => 'fi-pc', 'remote' => 'us-pc'),
    'ru' => array('name' => 'Русский', 'og' => 'ru_RU', 'local' => 'ru-pc', 'remote' => 'us-pc'),
    'uk' => array('name' => 'Українська', 'og' => 'uk_UA', 'local' => 'ua-pc', 'remote' => 'us-pc'),
    'ja' => array('name' => '日本語', 'og' => 'ja_JP', 'local' => 'jp-pc', 'remote' => 'us-pc'),
);

// Public address of the site, never taken from the Host header (cache poisoning); forks set TYPEMUNDO_HOST
function siteBase() {
    $host = getenv('TYPEMUNDO_HOST');
    return 'https://' . (is_string($host) && preg_match('/^[a-z0-9.-]+$/i', $host) ? $host : 'typemundo.italic.dev') . '/';
}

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
        if (isset($languages[$code]) && $quality > 0 && $quality > $bestQuality) {
            $best = $code;
            $bestQuality = $quality;
        }
    }
    return $best;
}
