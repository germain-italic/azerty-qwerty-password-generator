<?php

include('locale.php');

// Old address /?lang=FR|EN: permanent redirect to the language folder
if (isset($_GET['lang'])) {
    $legacy = strtolower(substr((string) $_GET['lang'], 0, 2));
    header('Location: /' . (isset($languages[$legacy]) ? $legacy . '/' : ''), true, 301);
    exit;
}

// Language: /xx/ folder (?hl=xx from .htaccess, or read from the path when no rewriting), otherwise the browser's language on "/"
$hl = isset($_GET['hl']) ? (string) $_GET['hl'] : '';
if ($hl === '' && preg_match('#^/([a-z]{2})/$#', (string) parse_url(isset($_SERVER['REQUEST_URI']) ? $_SERVER['REQUEST_URI'] : '/', PHP_URL_PATH), $match)) {
    $hl = $match[1];
}
if ($hl !== '' && !isset($languages[$hl])) {
    http_response_code(404);
    $hl = '';
}
$isRoot = $hl === '';
$lang = $isRoot ? browserLanguage($languages) : $hl;
if ($isRoot) {
    header('Vary: Accept-Language');
}
$locale = array($lang => localeStrings($lang));
$keyboardLayouts = json_decode((string) @file_get_contents(__DIR__ . '/keyboard-layouts.json'), true);
if (!is_array($keyboardLayouts)) {
    http_response_code(500);
    exit('Keyboard layout catalogue missing or invalid (www/keyboard-layouts.json).');
}

function keyboardOptions($layouts, $lang, $selected) {
    foreach (['pc' => 'PC', 'mac' => 'Mac'] as $platform => $name) {
        echo '<optgroup label="' . $name . '">';
        foreach ($layouts as $id => $layout) {
            if ($layout['platform'] !== $platform) {
                continue;
            }
            $family = preg_replace('/-(pc|mac)$/', '', $id);
            $local = $GLOBALS['locale'][$lang]['layouts'];
            $label = isset($local[$family]) ? $local[$family]
                : (isset($layout['label'][strtoupper($lang)]) ? $layout['label'][strtoupper($lang)] : $layout['label']['EN']);
            $label .= ' · ' . $name . ' · ' . $layout['geometry'];
            echo '<option value="' . htmlspecialchars($id, ENT_QUOTES) . '"'
                . ($selected === $id ? ' selected' : '') . '>'
                . htmlspecialchars($label, ENT_QUOTES) . '</option>';
        }
        echo '</optgroup>';
    }
}

// Passwords are generated in the browser and are never sent to this server.
header('Cache-Control: no-store');
// No framing (clickjacking), no MIME sniffing, no full URL in referrers, no plugins or <base> tricks
header("Content-Security-Policy: frame-ancestors 'none'; base-uri 'self'; object-src 'none'; form-action 'self'");
header('X-Frame-Options: DENY');
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: strict-origin-when-cross-origin');
header('Permissions-Policy: camera=(), microphone=(), geolocation=(), payment=()');

// URLs for canonical, hreflang and social cards: "/" adapts to the browser, "/xx/" are fixed
$host = preg_replace('/[^a-z0-9.:-]/i', '', isset($_SERVER['HTTP_HOST']) ? $_SERVER['HTTP_HOST'] : '');
$base = 'https://' . $host . '/';
$canonical = $isRoot ? $base : $base . $lang . '/';
$issuesUrl = 'https://github.com/germain-italic/azerty-qwerty-password-generator/issues/new';
$ogImage = is_file(__DIR__ . '/og-' . $lang . '.png') ? 'og-' . $lang . '.png' : 'og-en.png';

?>
<!doctype html>
<html lang="<?php echo $lang ?>">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <?php if ($isRoot) : ?>
    <script>
        // "/" only: go to the language chosen earlier in the language menu
        (function () {
            try {
                var saved = localStorage.getItem('typemundo-language');
                if (location.pathname === '/' && saved && saved !== document.documentElement.lang && <?php echo json_encode(array_keys($languages)) ?>.indexOf(saved) !== -1) {
                    location.replace('/' + saved + '/');
                }
            } catch (error) {
                // the language menu still works without storage
            }
        }());
    </script>
    <?php endif ?>
    <title><?php echo $locale[$lang]['title'] ?></title>
    <meta name="description" content="<?php echo htmlspecialchars($locale[$lang]['description'], ENT_QUOTES) ?>">
    <link rel="canonical" href="<?php echo $canonical ?>">
    <?php foreach ($languages as $code => $language) : ?>
    <link rel="alternate" hreflang="<?php echo $code ?>" href="<?php echo $base . $code ?>/">
    <?php endforeach ?>
    <link rel="alternate" hreflang="x-default" href="<?php echo $base ?>">

    <meta property="og:type" content="website">
    <meta property="og:url" content="<?php echo $canonical ?>">
    <meta property="og:title" content="<?php echo htmlspecialchars($locale[$lang]['title'], ENT_QUOTES) ?>">
    <meta property="og:description" content="<?php echo htmlspecialchars($locale[$lang]['description'], ENT_QUOTES) ?>">
    <meta property="og:site_name" content="TypeMundo">
    <meta property="og:image" content="<?php echo $base ?><?php echo $ogImage ?>">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:locale" content="<?php echo $languages[$lang]['og'] ?>">
    <?php foreach ($languages as $code => $language) : if ($code !== $lang) : ?>
    <meta property="og:locale:alternate" content="<?php echo $language['og'] ?>">
    <?php endif; endforeach ?>
    <meta name="twitter:card" content="summary_large_image">

    <script type="application/ld+json"><?php echo json_encode(array(
        '@context' => 'https://schema.org',
        '@type' => 'WebApplication',
        'name' => 'TypeMundo',
        'alternateName' => $locale[$lang]['cover-heading'],
        'description' => $locale[$lang]['description'],
        'url' => $canonical,
        'inLanguage' => $lang,
        'applicationCategory' => 'UtilitiesApplication',
        'operatingSystem' => 'Any',
        'isAccessibleForFree' => true,
        'offers' => array('@type' => 'Offer', 'price' => '0', 'priceCurrency' => 'EUR'),
        'author' => array('@type' => 'Organization', 'name' => 'Italic', 'url' => 'https://www.italic.fr/'),
    ), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) ?></script>
    <script type="application/ld+json"><?php echo json_encode(array(
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'inLanguage' => $lang,
        'mainEntity' => array_map(function ($qa) {
            return array('@type' => 'Question', 'name' => $qa[0], 'acceptedAnswer' => array('@type' => 'Answer', 'text' => $qa[1]));
        }, array_merge($locale[$lang]['faq'], array(array($locale[$lang]['faq-report'][0], $locale[$lang]['faq-report'][1] . ' ' . $issuesUrl)))),
    ), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) ?></script>

    <link rel="stylesheet" href="/vendor/bootstrap-4.0.0.min.css">

    <link href="/cover.css" rel="stylesheet">
    <link href="/keyboard.css" rel="stylesheet">

    <link rel="icon" type="image/svg+xml" href="/favicon.svg">
    <link rel="apple-touch-icon" href="/apple-touch-icon.png">
    <link rel="manifest" href="/site.webmanifest">
    <link rel="mask-icon" href="/favicon.svg" color="#ffd54f">
    <meta name="theme-color" content="#333333">

    <?php
    // optional analytics snippet, kept out of the repository (see README)
    if (is_file(__DIR__ . '/../tracking.html')) {
        readfile(__DIR__ . '/../tracking.html');
    }
    ?>
</head>

<body class="text-center">

    <div class="cover-container d-flex h-100 p-3 mx-auto flex-column">
        <header class="masthead mb-auto">
            <div class="inner">
                <a class="masthead-brand" href="/<?php echo $lang ?>/" aria-label="TypeMundo">Type<span>Mundo</span><i class="brand-caret" aria-hidden="true"></i></a>
                <nav class="lang-menu" aria-label="<?php echo $locale[$lang]['lang-label'] ?>">
                    <details>
                        <summary><svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3c2.5 2.7 3.8 5.7 3.8 9s-1.3 6.3-3.8 9c-2.5-2.7-3.8-5.7-3.8-9S9.5 5.7 12 3Z"/></svg><span><?php echo $languages[$lang]['name'] ?></span></summary>
                        <ul>
                            <?php foreach ($languages as $code => $language) : ?>
                            <li><a href="/<?php echo $code ?>/" hreflang="<?php echo $code ?>" lang="<?php echo $code ?>" data-lang="<?php echo $code ?>"<?php echo $code === $lang ? ' aria-current="page"' : '' ?>><?php echo $language['name'] ?></a></li>
                            <?php endforeach ?>
                        </ul>
                    </details>
                </nav>
            </div>
        </header>

        <main role="main" class="inner cover">
            <div class="hero">
                <h1 class="cover-heading"><?php echo $locale[$lang]['hero-title'] ?> <small class="hero-layouts"><?php foreach (explode(' · ', $locale[$lang]['hero-layouts']) as $name) : ?><span><?php echo $name ?> </span><?php endforeach ?></small></h1>
                <p class="lead"><?php echo $locale[$lang]['lead'] ?></p>
                <ul class="hero-keys" aria-hidden="true">
                    <?php foreach ($locale[$lang]['hero-keys'] as $key) : ?>
                    <li><?php echo htmlspecialchars($key[0]) ?><i><?php echo htmlspecialchars($key[1]) ?></i></li>
                    <?php endforeach ?>
                </ul>
            </div>

            <section class="step text-left">
                <div class="mode-switch" role="tablist" aria-label="<?php echo $locale[$lang]['mode-label'] ?>">
                    <button id="mode-convert" class="mode-tab active" type="button" role="tab" aria-selected="true" aria-controls="mode-panel"><?php echo $locale[$lang]['mode-convert'] ?></button>
                    <button id="mode-generate" class="mode-tab" type="button" role="tab" aria-selected="false" aria-controls="mode-panel"><?php echo $locale[$lang]['mode-generate'] ?></button>
                </div>
                <div id="mode-panel" class="mode-panel" role="tabpanel">
                    <div id="convert-entry">
                        <label class="field-label" for="source-text"><?php echo $locale[$lang]['source-text'] ?></label>
                        <textarea id="source-text" class="form-control" autocomplete="off" autocapitalize="off" spellcheck="false" maxlength="500" rows="3" placeholder="<?php echo htmlspecialchars($locale[$lang]['pass-placeholder'], ENT_QUOTES) ?>"></textarea>
                    </div>
                    <div id="password-entry" hidden>
                        <label class="field-label" for="password"><?php echo $locale[$lang]['password-label'] ?></label>
                        <div class="pw-box">
                            <input id="password" class="pw-input masked" type="text" autocomplete="off" autocapitalize="off" spellcheck="false" data-lpignore="true" data-1p-ignore data-bwignore maxlength="128" placeholder="<?php echo htmlspecialchars($locale[$lang]['password-placeholder'], ENT_QUOTES) ?>">
                            <div class="pw-actions">
                                <button id="password-reveal" type="button" class="pw-btn reveal-password" aria-pressed="false" aria-label="<?php echo $locale[$lang]['show'] ?>" title="<?php echo $locale[$lang]['show'] ?>" data-show="<?php echo $locale[$lang]['show'] ?>" data-hide="<?php echo $locale[$lang]['hide'] ?>">
                                    <svg class="icon-eye-open" viewBox="0 0 24 24" aria-hidden="true"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/></svg>
                                    <svg class="icon-eye-closed" viewBox="0 0 24 24" aria-hidden="true"><path d="M3 3l18 18M10.6 5.2A10.7 10.7 0 0 1 12 5c6.5 0 10 7 10 7a15.7 15.7 0 0 1-3.2 4.1M6.2 6.2C3.5 8 2 12 2 12s3.5 7 10 7c1.2 0 2.3-.3 3.3-.7"/><path d="M9.9 9.9a3 3 0 0 0 4.2 4.2"/></svg>
                                </button>
                                <button id="generate-password" type="button" class="pw-btn" aria-label="<?php echo $locale[$lang]['submit'] ?>" title="<?php echo $locale[$lang]['submit'] ?>">
                                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20 11a8 8 0 0 0-14-4L4 9"/><path d="M4 4v5h5"/><path d="M4 13a8 8 0 0 0 14 4l2-2"/><path d="M20 20v-5h-5"/></svg>
                                </button>
                                <button id="copy-result" type="button" class="pw-btn pw-copy"><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="8" y="8" width="13" height="13" rx="2"/><path d="M16 8V5a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v9a2 2 0 0 0 2 2h3"/></svg><span><?php echo $locale[$lang]['copy'] ?></span></button>
                            </div>
                        </div>
                        <div class="pw-meter" aria-hidden="true"><span id="strength-bar"></span></div>
                        <p id="strength-label" class="pw-strength" aria-live="polite"></p>
                    </div>
                    <div id="pair-controls" class="pair-controls">
                        <div class="pair-source">
                            <label for="kb-local"><?php echo $locale[$lang]['source-short'] ?></label>
                            <select id="kb-local" class="form-control" aria-label="<?php echo $locale[$lang]['kb-local'] ?>">
                                <?php keyboardOptions($keyboardLayouts, $lang, $languages[$lang]['local']); ?>
                            </select>
                        </div>
                        <span class="pair-arrow" aria-hidden="true"><svg viewBox="0 0 24 24" width="20" height="20"><path d="M4 12h15M13 6l6 6-6 6"/></svg></span>
                        <div class="pair-target">
                            <label for="kb-remote"><?php echo $locale[$lang]['target-short'] ?></label>
                            <select id="kb-remote" class="form-control" aria-label="<?php echo $locale[$lang]['kb-remote'] ?>">
                                <?php keyboardOptions($keyboardLayouts, $lang, $languages[$lang]['remote']); ?>
                            </select>
                        </div>
                    </div>
                    <input type="hidden" id="kb-helper-text" value="">
                    <div id="generator-options" hidden>
                        <div class="opt-row">
                            <span class="opt-label" id="length-label"><?php echo $locale[$lang]['length'] ?></span>
                            <div class="length-pills" role="radiogroup" aria-labelledby="length-label">
                                <?php foreach (array(8, 12, 16, 24, 32, 48, 64, 128) as $length) : ?>
                                <button type="button" role="radio" data-length="<?php echo $length ?>" aria-checked="<?php echo $length === 16 ? 'true' : 'false' ?>"><?php echo $length ?></button>
                                <?php endforeach ?>
                            </div>
                            <select id="length" hidden>
                                <?php foreach (array(8, 12, 16, 24, 32, 48, 64, 128) as $length) : ?>
                                <option value="<?php echo $length ?>" <?php echo $length === 16 ? 'selected' : '' ?>><?php echo $length ?></option>
                                <?php endforeach ?>
                            </select>
                        </div>
                        <div class="opt-row chips">
                            <label class="chip"><input type="checkbox" id="include-letters" checked><span><?php echo $locale[$lang]['letters'] ?></span></label>
                            <label class="chip"><input type="checkbox" id="include-numbers" checked><span><?php echo $locale[$lang]['numbers'] ?></span></label>
                            <label class="chip"><input type="checkbox" id="include-signs" checked><span><?php echo $locale[$lang]['specials'] ?></span></label>
                        </div>
                        <div class="opt-row chips">
                            <label class="chip"><input type="checkbox" id="compatible-only" checked><span><?php echo $locale[$lang]['compatible-only'] ?></span></label>
                            <label class="chip"><input type="checkbox" id="no-keypad"><span><?php echo $locale[$lang]['no-keypad'] ?></span></label>
                            <label class="chip"><input type="checkbox" id="no-ambiguous"><span><?php echo $locale[$lang]['no-ambiguous'] ?></span></label>
                        </div>
                        <details class="alphabet">
                            <summary id="alphabet-info" aria-live="polite"></summary>
                            <code id="alphabet-characters"></code>
                        </details>
                    </div>
                    <div id="conversion-result" class="conversion-result">
                        <p class="field-label" id="converted-label"><?php echo $locale[$lang]['converted-label'] ?></p>
                        <div class="converted-output-wrapper">
                            <div id="converted-text" class="converted-output" role="status" aria-labelledby="converted-label" aria-live="polite"><?php echo $locale[$lang]['output-placeholder'] ?></div>
                            <button id="copy-converted" class="copy-converted-button" type="button" aria-label="<?php echo $locale[$lang]['copy'] ?>" title="<?php echo $locale[$lang]['copy'] ?>" disabled>
                                <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="8" y="8" width="13" height="13" rx="2"/><path d="M16 8V5a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v9a2 2 0 0 0 2 2h3"/></svg>
                            </button>
                        </div>
                        <p id="conversion-note" class="small-note" aria-live="polite"></p>
                    </div>
                    <p id="copy-status" role="status" class="small-note"></p>
                    <p class="privacy-note"><?php echo $locale[$lang]['privacy-note'] ?></p>
                </div>
            </section>

            <section id="kb" class="step kb text-left" data-i18n="<?php echo htmlspecialchars(json_encode($locale[$lang]['kb-js']), ENT_QUOTES) ?>">
                <h2 class="key-guide-title"><?php echo $locale[$lang]['key-guide-convert'] ?></h2>
                <p id="kb-empty" class="kb-hint" hidden><?php echo $locale[$lang]['kb-empty'] ?></p>
                <p class="kb-hint"><?php echo $locale[$lang]['kb-hint'] ?></p>
                <div class="kb-carousel">
                    <button type="button" id="kb-prev" class="kb-chevron" aria-label="<?php echo $locale[$lang]['kb-prev'] ?>" title="<?php echo $locale[$lang]['kb-prev'] ?>">‹</button>
                    <div class="kb-viewport">
                        <ol id="kb-steps" class="kb-steps" aria-live="polite"></ol>
                    </div>
                    <button type="button" id="kb-next" class="kb-chevron" aria-label="<?php echo $locale[$lang]['kb-next'] ?>" title="<?php echo $locale[$lang]['kb-next'] ?>">›</button>
                </div>
                <p id="kb-position" class="kb-position"></p>
                <hr class="kb-separator">
                <div id="kb-board" class="kb-board" aria-hidden="true"></div>
                <p class="kb-legend"><?php echo $locale[$lang]['kb-legend'] ?><br><?php echo $locale[$lang]['kb-note'] ?></p>
            </section>

            <section class="about text-left" aria-labelledby="about-title">
                <h2 class="h5" id="about-title"><?php echo $locale[$lang]['about-title'] ?></h2>
                <p><?php echo $locale[$lang]['about-1'] ?></p>
                <p><?php echo $locale[$lang]['about-2'] ?></p>
                <h2 class="h5"><?php echo $locale[$lang]['uses-title'] ?></h2>
                <ul>
                    <?php foreach ($locale[$lang]['uses'] as $use) : ?>
                    <li><?php echo $use ?></li>
                    <?php endforeach ?>
                </ul>
                <h2 class="h5"><?php echo $locale[$lang]['faq-title'] ?></h2>
                <?php foreach ($locale[$lang]['faq'] as $qa) : ?>
                <h3 class="faq-question"><?php echo $qa[0] ?></h3>
                <p><?php echo $qa[1] ?></p>
                <?php endforeach ?>
                <h3 class="faq-question"><?php echo $locale[$lang]['faq-report'][0] ?></h3>
                <p><?php echo $locale[$lang]['faq-report'][1] ?> <a class="faq-link" href="<?php echo $issuesUrl ?>" rel="noopener" target="_blank"><?php echo $locale[$lang]['faq-report'][2] ?> ↗</a></p>
            </section>

        </main>

        <footer class="mastfoot">
            <span><?php echo $locale[$lang]['credits'] ?></span>
            <a class="italic-credit" href="https://www.italic.fr/">
                <span class="italic-logo"><img src="/italic-logo.svg" width="78" height="22" alt=""></span>
                <span>Italic</span>
            </a>
            <span aria-hidden="true">·</span>
            <a class="github-link" href="https://github.com/germain-italic/azerty-qwerty-password-generator">
                <svg viewBox="0 0 16 16" width="18" height="18" aria-hidden="true"><path fill="currentColor" d="M8 0C3.58 0 0 3.58 0 8c0 3.54 2.29 6.53 5.47 7.59.4.07.55-.17.55-.38 0-.19-.01-.82-.01-1.49-2.01.37-2.53-.49-2.69-.94-.09-.23-.48-.94-.82-1.13-.28-.15-.68-.52-.01-.53.63-.01 1.08.58 1.23.82.72 1.21 1.87.87 2.33.66.07-.52.28-.87.51-1.07-1.78-.2-3.64-.89-3.64-3.95 0-.87.31-1.59.82-2.15-.08-.2-.36-1.02.08-2.12 0 0 .67-.21 2.2.82.64-.18 1.32-.27 2-.27.68 0 1.36.09 2 .27 1.53-1.04 2.2-.82 2.2-.82.44 1.1.16 1.92.08 2.12.51.56.82 1.27.82 2.15 0 3.07-1.87 3.75-3.65 3.95.29.25.54.73.54 1.48 0 1.07-.01 1.93-.01 2.2 0 .21.15.46.55.38A8.013 8.013 0 0 0 16 8c0-4.42-3.58-8-8-8Z"/></svg>
                <span><?php echo $locale[$lang]['source-code'] ?></span>
            </a>
        </footer>

    </div>


    <script type="application/json" id="app-config"><?php echo json_encode(array(
        'alphabet' => $locale[$lang]['alphabet-info'],
        'alphabetAll' => $locale[$lang]['alphabet-all'],
        'colon' => $locale[$lang]['colon'],
        'strength' => $locale[$lang]['strength'],
        'bits' => $locale[$lang]['bits'],
        'missing' => $locale[$lang]['conversion-missing'],
        'copyDone' => $locale[$lang]['copy-done'],
        'copyError' => $locale[$lang]['copy-error'],
        'noAlphabet' => $locale[$lang]['no-alphabet'],
        'unavailableGroups' => $locale[$lang]['unavailable-groups'],
        'letters' => $locale[$lang]['letters'],
        'numbers' => $locale[$lang]['numbers'],
        'specials' => $locale[$lang]['specials'],
        'outputPlaceholder' => $locale[$lang]['output-placeholder'],
        'keyGuideConvert' => $locale[$lang]['key-guide-convert'],
        'keyGuideGenerate' => $locale[$lang]['key-guide-generate'],
    ), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?></script>
    <script type="application/json" id="keyboard-layouts"><?php echo json_encode($keyboardLayouts, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?></script>
    <script>
        // a language picked in the menu becomes the default for "/"
        document.querySelectorAll('.lang-menu a').forEach(function (link) {
            link.addEventListener('click', function () {
                try { localStorage.setItem('typemundo-language', link.dataset.lang); } catch (error) { /* storage disabled */ }
            });
        });
    </script>
    <script src="/keyboard.js"></script>
    <script src="/app.js"></script>
</body>

</html>
