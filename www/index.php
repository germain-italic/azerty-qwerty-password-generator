<?php

// localization: ?lang=FR|EN, otherwise the browser's first language (French or English)
if (isset($_GET['lang'])) {
    $lang = $_GET['lang'] === 'FR' ? 'FR' : 'EN';
} else {
    $accept = isset($_SERVER['HTTP_ACCEPT_LANGUAGE']) ? $_SERVER['HTTP_ACCEPT_LANGUAGE'] : '';
    $lang = preg_match('/^\s*fr\b/i', $accept) ? 'FR' : 'EN';
    header('Vary: Accept-Language');
}
include('locale.php');

// password generator
include('generator.php');
header('Cache-Control: no-store'); // the page contains a password

// URLs for canonical, hreflang and social cards: "/" adapts to the browser, "/?lang=FR|EN" are fixed
$host = preg_replace('/[^a-z0-9.:-]/i', '', isset($_SERVER['HTTP_HOST']) ? $_SERVER['HTTP_HOST'] : '');
$base = 'https://' . $host . '/';
$canonical = isset($_GET['lang']) ? $base . '?lang=' . $lang : $base;

?>
<!doctype html>
<html lang="<?php echo $locale[$lang]['lang'] ?>">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title><?php echo $locale[$lang]['title'] ?></title>
    <meta name="description" content="<?php echo htmlspecialchars($locale[$lang]['description'], ENT_QUOTES) ?>">
    <link rel="canonical" href="<?php echo $canonical ?>">
    <link rel="alternate" hreflang="fr" href="<?php echo $base ?>?lang=FR">
    <link rel="alternate" hreflang="en" href="<?php echo $base ?>?lang=EN">
    <link rel="alternate" hreflang="x-default" href="<?php echo $base ?>">

    <meta property="og:type" content="website">
    <meta property="og:url" content="<?php echo $canonical ?>">
    <meta property="og:title" content="<?php echo htmlspecialchars($locale[$lang]['title'], ENT_QUOTES) ?>">
    <meta property="og:description" content="<?php echo htmlspecialchars($locale[$lang]['description'], ENT_QUOTES) ?>">
    <meta property="og:image" content="<?php echo $base ?>android-chrome-384x384.png">
    <meta property="og:locale" content="<?php echo $locale[$lang]['og-locale'] ?>">
    <meta name="twitter:card" content="summary">

    <script type="application/ld+json"><?php echo json_encode(array(
        '@context' => 'https://schema.org',
        '@type' => 'WebApplication',
        'name' => $locale[$lang]['title'],
        'description' => $locale[$lang]['description'],
        'url' => $canonical,
        'inLanguage' => $locale[$lang]['lang'],
        'applicationCategory' => 'SecurityApplication',
        'operatingSystem' => 'Any',
        'isAccessibleForFree' => true,
        'offers' => array('@type' => 'Offer', 'price' => '0', 'priceCurrency' => 'EUR'),
        'author' => array('@type' => 'Person', 'name' => 'Germain-Italic', 'url' => 'https://github.com/germain-italic'),
        'codeRepository' => 'https://github.com/germain-italic/azerty-qwerty-password-generator',
    ), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) ?></script>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css"
        integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">

    <link href="cover.css" rel="stylesheet">
    <link href="keyboard.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/github-fork-ribbon-css/0.2.3/gh-fork-ribbon.min.css" />

    <link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png">
    <link rel="manifest" href="/site.webmanifest">
    <link rel="mask-icon" href="/safari-pinned-tab.svg" color="#5bbad5">
    <meta name="msapplication-TileColor" content="#da532c">
    <meta name="theme-color" content="#333333">

    <?php
    // optional analytics snippet, kept out of the repository (see README)
    if (is_file(__DIR__ . '/../tracking.html')) {
        readfile(__DIR__ . '/../tracking.html');
    }
    ?>
</head>

<body class="text-center">

    <a class="github-fork-ribbon left-top" href="https://github.com/germain-italic/azerty-qwerty-password-generator/fork" data-ribbon="<?php echo $locale[$lang]['fork'] ?>" title="<?php echo $locale[$lang]['fork'] ?>" target="_blank"><?php echo $locale[$lang]['fork'] ?></a>

    <div class="cover-container d-flex h-100 p-3 mx-auto flex-column">
        <header class="masthead mb-auto">
            <div class="inner">
                <nav class="nav nav-masthead justify-content-center">
                    <a class="nav-link <?php echo $lang == 'FR' ? 'active' : '' ?>" href="/?lang=FR">FR</a>
                    <a class="nav-link <?php echo $lang == 'EN' ? 'active' : '' ?>" href="/?lang=EN">EN</a>
                </nav>
            </div>
        </header>

        <main role="main" class="inner cover">
            <h1 class="cover-heading"><?php echo $locale[$lang]['cover-heading'] ?></h1>
            <p class="lead"><?php echo $locale[$lang]['lead'] ?></p>


            <section class="step" aria-labelledby="step1-title">
                <h2 class="step-title" id="step1-title"><span class="step-num">1</span><?php echo $locale[$lang]['step1'] ?></h2>

            <form action="/?lang=<?php echo $lang ?>" method="POST" class="form-inline">

                <div class="d-flex justify-content-center mb-3 align-items-center full-width">
                    <div class="p-2 col-auto">
                        <label class="form-check-label" for="length"><?php echo $locale[$lang]['length'] ?></label>
                    </div>

                    <div class="p-2 col-auto">
                        <select class="form-control" id="length" name="length">
                            <?php
                            $default = isset($_POST['length']) ? (int) $_POST['length'] : 16;
                            foreach(PASSWORD_LENGTHS as $length) :
                                ?>
                            <option value="<?php echo $length ?>"
                                <?php echo $length == $default ? 'selected="selected"' : '' ?>><?php echo $length ?>
                            </option>
                            <?php
                            endforeach
                            ?>
                        </select>
                    </div>

                    <div class="p-2 col-auto">
                        <div class="form-check">
                            <?php
                            if ($_POST) {
                                if (isset($_POST['letters'])) {
                                    $checked = 'checked';
                                } else {
                                    $checked = '';
                                }
                            } else {
                                $checked = 'checked';
                            }
                            ?>
                            <input class="form-check-input" type="checkbox" id="letters" name="letters" value="1"
                                <?php echo $checked ?>>
                            <label class="form-check-label"
                                for="letters"><?php echo $locale[$lang]['letters'] ?></label>
                        </div>
                    </div>

                    <div class="p-2 col-auto">
                        <div class="form-check">
                            <?php
                            if ($_POST) {
                                if (isset($_POST['numbers'])) {
                                    $checked = 'checked';
                                } else {
                                    $checked = '';
                                }
                            } else {
                                $checked = 'checked';
                            }
                            ?>
                            <input class="form-check-input" type="checkbox" id="numbers" name="numbers" value="1"
                                <?php echo $checked ?>>
                            <label class="form-check-label"
                                for="numbers"><?php echo $locale[$lang]['numbers'] ?></label>
                        </div>
                    </div>

                    <div class="p-2 col-auto d-flex align-items-center">
                        <label class="form-check-label mr-2" for="specials"><?php echo $locale[$lang]['specials'] ?></label>
                        <select class="form-control" id="specials" name="specials">
                            <?php foreach (array('none', 'common', 'all') as $value) : ?>
                            <option value="<?php echo $value ?>" <?php echo $value === $specials ? 'selected="selected"' : '' ?>><?php echo $locale[$lang]['specials-' . $value] ?></option>
                            <?php endforeach ?>
                        </select>
                    </div>

                    <div class="p-2 col-auto">
                        <button type="submit" class="btn btn-primary" <?php if (!$_POST) : ?>autofocus<?php endif ?>><?php echo $locale[$lang]['submit'] ?></button>
                    </div>
                </div>
            </form>

                <div class="d-flex justify-content-center mt-3 full-width">
                    <div class="p-1 col-auto">
                        <div class="input-group">
                            <input id="password" class="form-control masked" type="text" autocomplete="off" autocapitalize="off" spellcheck="false" data-lpignore="true" data-1p-ignore data-bwignore maxlength="128" placeholder="<?php echo $locale[$lang]['pass-placeholder'] ?>" value="<?php echo htmlspecialchars($pass, ENT_QUOTES) ?>" size="<?php echo max(22, strlen($pass)) ?>">
                            <div class="input-group-append">
                            <button type="button" class="btn btn-outline-light reveal" data-reveal="password" aria-pressed="false" aria-label="<?php echo $locale[$lang]['show'] ?>" title="<?php echo $locale[$lang]['show'] ?>" data-show="<?php echo $locale[$lang]['show'] ?>" data-hide="<?php echo $locale[$lang]['hide'] ?>">
                                <svg class="eye-on" viewBox="0 0 24 24" aria-hidden="true"><path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12z"/><circle cx="12" cy="12" r="3"/></svg>
                                <svg class="eye-off" viewBox="0 0 24 24" aria-hidden="true"><path d="M3 3l18 18M10.6 5.1A10.9 10.9 0 0 1 12 5c7 0 11 7 11 7a18.6 18.6 0 0 1-3.2 4M6.6 6.6A18.4 18.4 0 0 0 1 12s4 7 11 7a10.6 10.6 0 0 0 5.4-1.6M9.9 9.9a3 3 0 0 0 4.2 4.2"/></svg>
                            </button>
                            </div>
                        </div>
                    </div>
                    <div class="p-1 col-auto">
                        <button onclick="copy()" class="btn mb-2" <?php if ($_POST) : ?>autofocus<?php endif ?>><?php echo $locale[$lang]['copy'] ?></button>
                    </div>
                </div>
                <?php if ($pass !== '') : ?>
                <p class="step-next"><a href="#kb"><?php echo $locale[$lang]['step-next'] ?> ↓</a></p>
                <?php endif ?>
            </section>

            <section id="kb" class="step kb text-left" data-i18n="<?php echo htmlspecialchars(json_encode($locale[$lang]['kb-js']), ENT_QUOTES) ?>">
                <h2 class="step-title"><span class="step-num">2</span><?php echo $locale[$lang]['kb-heading'] ?></h2>
                <p class="step-lead"><?php echo $locale[$lang]['kb-lead'] ?></p>

                <p class="kb-sentence"><?php echo strtr($locale[$lang]['kb-sentence'], array(
                    '{local}' => '<label class="sr-only" for="kb-local">' . $locale[$lang]['kb-local'] . '</label><select id="kb-local" class="form-control form-control-sm">
                            <option value="fr">' . $locale[$lang]['kb-fr'] . '</option>
                            <option value="us">' . $locale[$lang]['kb-us'] . '</option>
                        </select>',
                    '{computer}' => '<label class="sr-only" for="kb-computer">' . $locale[$lang]['kb-computer'] . '</label><select id="kb-computer" class="form-control form-control-sm"><option value="pc">PC</option><option value="mac">Mac</option></select>',
                    '{remote}' => '<label class="sr-only" for="kb-remote">' . $locale[$lang]['kb-remote'] . '</label><select id="kb-remote" class="form-control form-control-sm">
                            <option value="us">' . $locale[$lang]['kb-us'] . '</option>
                            <option value="fr-pc">' . $locale[$lang]['kb-fr-pc'] . '</option>
                        </select>',
                )) ?></p>

            </section>

            <section class="step kb text-left" aria-labelledby="step3-title">
                <h2 class="step-title" id="step3-title"><span class="step-num">3</span><?php echo $locale[$lang]['step3'] ?></h2>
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
            </section>

        </main>

        <footer class="mastfoot mt-auto">
            <div class="inner">
                <p><?php echo $locale[$lang]['credits'] ?></p>
            </div>
        </footer>
    </div>


    <script src="keyboard.js"></script>
    <script>
        // eye buttons: show or hide the field named in data-reveal; the field receives a "reveal" event.
        // Masked by CSS on a text field, not type="password": browsers never offer to save it.
        var cssMask = window.CSS && CSS.supports('-webkit-text-security', 'disc');
        Array.prototype.forEach.call(document.querySelectorAll('[data-reveal]'), function (button) {
            var field = document.getElementById(button.getAttribute('data-reveal'));
            if (!cssMask) {
                field.type = 'password'; // fallback where text-security is unsupported
            }
            button.addEventListener('click', function () {
                var shown = field.classList.contains('masked');
                field.classList.toggle('masked', !shown);
                if (!cssMask) {
                    field.type = shown ? 'text' : 'password';
                }
                button.classList.toggle('revealed', shown);
                button.setAttribute('aria-pressed', shown ? 'true' : 'false');
                button.title = button.getAttribute(shown ? 'data-hide' : 'data-show');
                button.setAttribute('aria-label', button.title);
                field.dispatchEvent(new CustomEvent('reveal', {detail: shown}));
            });
        });

        // after a generation (POST), the history entry becomes a plain GET: reloading shows an empty form
        // instead of the browser's "resubmit the form?" prompt, and the password is not generated again
        <?php if ($_SERVER['REQUEST_METHOD'] === 'POST') : ?>
        if (window.history && history.replaceState) {
            history.replaceState(null, '', location.href);
        }
        <?php endif ?>

        function copy() {
            var copyText = document.getElementById('password');

            copyText.select();
            copyText.setSelectionRange(0, 99999);

            navigator.clipboard.writeText(copyText.value);
        }
    </script>

</body>

</html>