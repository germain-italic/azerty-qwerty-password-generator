(function () {
    'use strict';

    var T = JSON.parse(document.getElementById('app-config').textContent);
    var keyboards = window.TypeMundoKeyboards;
    var layouts = keyboards.layouts;
    var textField = document.getElementById('source-text');
    var passwordField = document.getElementById('password');
    var helper = document.getElementById('kb-helper-text');
    var output = document.getElementById('converted-text');
    var note = document.getElementById('conversion-note');
    var local = document.getElementById('kb-local');
    var remote = document.getElementById('kb-remote');
    var generatorOptions = document.getElementById('generator-options');
    var convertResult = document.getElementById('conversion-result');
    var alphabetInfo = document.getElementById('alphabet-info');
    var alphabetCharacters = document.getElementById('alphabet-characters');
    var generateButton = document.getElementById('generate-password');
    var copyStatus = document.getElementById('copy-status');
    var copyButton = document.getElementById('copy-result');
    var copyConvertedButton = document.getElementById('copy-converted');
    var reveal = document.getElementById('password-reveal');
    var pairControls = document.getElementById('pair-controls');
    var mode = null;
    var passwordVisible = false;
    var missingGlyph = '\uFFFD';
    var regenerationTimer = null;
    var keyboardChoiceChanged = false;

    function readPreferences() {
        try {
            var value = JSON.parse(localStorage.getItem('typemundo-preferences') || 'null');
            if (!value || typeof value !== 'object') return null;
            return {
                mode: value.mode === 'generate' ? 'generate' : 'convert',
                local: ['fr', 'us', 'de'].includes(value.local)
                    ? value.local + (value.computer === 'mac' ? '-mac' : '-pc') : value.local,
                remote: value.remote === 'us' ? 'us-pc' : value.remote,
                length: [8, 12, 16, 24, 32, 48, 64, 128].indexOf(Number(value.length)) !== -1 ? Number(value.length) : 16,
                letters: value.letters !== false,
                numbers: value.numbers !== false,
                signs: value.signs !== false,
                compatibleOnly: value.compatibleOnly !== false,
                noKeypad: value.noKeypad === true,
                noAmbiguous: value.noAmbiguous === true,
                keyboardChosen: value.keyboardChosen === true
            };
        } catch (error) {
            return null;
        }
    }

    function savePreferences() {
        try {
            localStorage.setItem('typemundo-preferences', JSON.stringify({
                mode: mode,
                local: local.value,
                remote: remote.value,
                length: parseInt(document.getElementById('length').value, 10),
                letters: document.getElementById('include-letters').checked,
                numbers: document.getElementById('include-numbers').checked,
                signs: document.getElementById('include-signs').checked,
                compatibleOnly: document.getElementById('compatible-only').checked,
                noKeypad: document.getElementById('no-keypad').checked,
                noAmbiguous: document.getElementById('no-ambiguous').checked,
                keyboardChosen: keyboardChoiceChanged
            }));
        } catch (error) {
            // The tool remains usable when browser storage is disabled.
        }
    }

    function sourceLayout() {
        return layouts[local.value];
    }

    function targetLayout() {
        return layouts[remote.value];
    }

    function convert(text) {
        var from = sourceLayout(), to = targetLayout(), missing = false;
        var converted = Array.from(text.normalize('NFC')).map(function (character) {
            if (character === ' ' || character === '\n' || character === '\r' || character === '\t') {
                return character;
            }
            var result = keyboards.convertCharacter(from, to, character);
            if (result === null) {
                missing = true;
                return missingGlyph;
            }
            return result;
        }).join('');
        return {text: converted, missing: missing};
    }

    function compatibleAlphabet() {
        var from = sourceLayout(), to = targetLayout(), chars = {};
        Object.keys(from.keys).forEach(function (key) {
            var left = from.keys[key], right = to.keys[key] || [];
            left.forEach(function (symbol, level) {
                if (typeof symbol !== 'string' || keyboards.isDead(symbol) || symbol.length !== 1) return;
                if (right[level] === symbol && /[\x21-\x7E]/.test(symbol)) {
                    chars[symbol] = true;
                }
            });
        });
        // digits and / * - + of the numeric keypad are the same on every layout
        if (!document.getElementById('no-keypad').checked) {
            '0123456789/*-+'.split('').forEach(function (symbol) { chars[symbol] = true; });
        }
        return Object.keys(chars).sort().join('');
    }

    function allPrintableCharacters() {
        var characters = '';
        for (var code = 33; code <= 126; code++) characters += String.fromCharCode(code);
        return characters;
    }

    function updateHelper(value) {
        helper.value = value;
        helper.dispatchEvent(new Event('input', {bubbles: true}));
    }

    function updateConversion() {
        if (mode === 'convert') {
            var result = convert(textField.value);
            output.textContent = result.text || T.outputPlaceholder;
            note.textContent = result.missing ? T.missing : '';
            updateHelper(textField.value);
            copyButton.disabled = !result.text;
            copyConvertedButton.disabled = !result.text;
        } else {
            updateHelper(passwordField.value);
            copyButton.disabled = !passwordField.value;
        }
        updateAlphabet();
        updateStrength();
    }

    // Strength in bits: length × log2(alphabet); the generator's alphabet when every character belongs to it,
    // otherwise the character classes present (typed or pasted password)
    function updateStrength() {
        var value = Array.from(passwordField.value), alphabet = generateButton.dataset.alphabet || '', pool = 0;
        if (value.length && value.every(function (character) { return alphabet.includes(character); })) {
            pool = alphabet.length;
        } else {
            [[/[a-z]/, 26], [/[A-Z]/, 26], [/[0-9]/, 10], [/[^a-zA-Z0-9]/, 33]].forEach(function (group) {
                if (value.some(function (character) { return group[0].test(character); })) pool += group[1];
            });
        }
        var bits = pool > 1 ? Math.round(value.length * Math.log2(pool)) : 0;
        var level = bits < 40 ? 0 : bits < 60 ? 1 : bits < 80 ? 2 : 3;
        var bar = document.getElementById('strength-bar');
        bar.style.width = Math.min(100, bits / 1.28) + '%';
        bar.dataset.level = value.length ? level : '';
        document.getElementById('strength-label').textContent = value.length
            ? T.strength[level] + ' · ' + T.bits.replace('%d', bits) : '';
    }

    function updateAlphabet() {
        var compatibleOnly = document.getElementById('compatible-only').checked;
        var alphabet = compatibleOnly ? compatibleAlphabet() : allPrintableCharacters();
        // characters easy to confuse when read: I l 1 |, O o 0
        if (document.getElementById('no-ambiguous').checked) alphabet = alphabet.replace(/[Il1|Oo0]/g, '');
        var requested = [
            {id: 'include-letters', label: T.letters, pool: alphabet.replace(/[^a-z]/gi, '')},
            {id: 'include-numbers', label: T.numbers, pool: alphabet.replace(/[^0-9]/g, '')},
            {id: 'include-signs', label: T.specials, pool: alphabet.replace(/[a-z0-9]/gi, '')}
        ].filter(function (group) { return document.getElementById(group.id).checked; });
        var available = requested.filter(function (group) { return group.pool.length > 0; });
        var unavailable = requested.filter(function (group) { return !group.pool; });
        var selected = available.map(function (group) { return group.pool; }).join('').split('').sort().join('');
        var groups = available.map(function (group) { return group.label; });
        var summary = selected.length
            ? (compatibleOnly ? T.alphabet : T.alphabetAll) + T.colon + selected.length + ' (' + groups.join(', ') + ')'
            : T.noAlphabet;
        if (unavailable.length) {
            summary += ' ' + T.unavailableGroups.replace('%s', unavailable.map(function (group) { return group.label; }).join(', '));
        }
        alphabetInfo.textContent = summary;
        alphabetCharacters.textContent = selected;
        generateButton.disabled = selected.length === 0;
        generateButton.dataset.alphabet = selected;
        generateButton.dataset.groups = JSON.stringify(available.map(function (group) { return group.pool; }));
    }

    function setGuideVisible(shown) {
        helper.dispatchEvent(new CustomEvent('reveal', {detail: shown}));
    }

    function setPasswordVisible(shown) {
        passwordVisible = shown;
        reveal.classList.toggle('revealed', shown);
        reveal.setAttribute('aria-pressed', shown ? 'true' : 'false');
        reveal.setAttribute('aria-label', shown ? reveal.dataset.hide : reveal.dataset.show);
        reveal.title = shown ? reveal.dataset.hide : reveal.dataset.show;
        if (cssMaskSupported) {
            passwordField.type = 'text';
            passwordField.classList.toggle('masked', !shown);
        } else {
            passwordField.classList.remove('masked');
            passwordField.type = shown ? 'text' : 'password';
        }
        setGuideVisible(shown);
    }

    function randomInteger(max) {
        if (!window.crypto || !window.crypto.getRandomValues) throw new Error('Secure randomness is unavailable');
        var range = 0x100000000;
        var limit = Math.floor(range / max) * max;
        var value = new Uint32Array(1);
        do { window.crypto.getRandomValues(value); } while (value[0] >= limit);
        return value[0] % max;
    }

    function securePassword(length, alphabet, groups) {
        if (!alphabet.length) return '';
        var chars = [];
        if (length >= groups.length) {
            groups.forEach(function (group) { chars.push(group.charAt(randomInteger(group.length))); });
        }
        while (chars.length < length) chars.push(alphabet.charAt(randomInteger(alphabet.length)));
        for (var i = chars.length - 1; i > 0; i--) {
            var j = randomInteger(i + 1), temp = chars[i];
            chars[i] = chars[j];
            chars[j] = temp;
        }
        return chars.join('');
    }

    function setMode(next) {
        if (mode === next) return;
        mode = next;
        var converting = mode === 'convert';
        if (converting && regenerationTimer !== null) {
            window.clearTimeout(regenerationTimer);
            regenerationTimer = null;
            generateButton.removeAttribute('aria-busy');
        }
        document.getElementById('mode-convert').classList.toggle('active', converting);
        document.getElementById('mode-generate').classList.toggle('active', !converting);
        document.getElementById('mode-convert').setAttribute('aria-selected', converting ? 'true' : 'false');
        document.getElementById('mode-generate').setAttribute('aria-selected', converting ? 'false' : 'true');
        document.querySelector('.key-guide-title').textContent = converting ? T.keyGuideConvert : T.keyGuideGenerate;
        generatorOptions.hidden = converting;
        convertResult.hidden = !converting;
        document.getElementById('convert-entry').hidden = !converting;
        document.getElementById('password-entry').hidden = converting;
        pairControls.parentNode.insertBefore(pairControls, document.getElementById('convert-entry'));
        reveal.hidden = converting;
        if (converting) setGuideVisible(true);
        else setPasswordVisible(passwordVisible);
        updateConversion();
        if (!converting && !passwordField.value) generatePassword();
        savePreferences();
    }

    function generatePassword() {
        if (generateButton.disabled) {
            passwordField.value = '';
            updateConversion();
            return;
        }
        var alphabet = generateButton.dataset.alphabet || '';
        var groups = JSON.parse(generateButton.dataset.groups || '[]');
        try {
            passwordField.value = securePassword(parseInt(document.getElementById('length').value, 10), alphabet, groups);
            updateConversion();
        } catch (error) {
            alphabetInfo.textContent = error.message;
        }
    }

    document.getElementById('mode-convert').addEventListener('click', function () { setMode('convert'); });
    document.getElementById('mode-generate').addEventListener('click', function () { setMode('generate'); });
    var cssMaskSupported = !!(window.CSS && CSS.supports('-webkit-text-security', 'disc'));
    textField.addEventListener('input', updateConversion);
    passwordField.addEventListener('input', function () { copyStatus.textContent = ''; updateConversion(); });
    var detecting = false;
    [local, remote].forEach(function (select) {
        select.addEventListener('change', function () {
            if (!detecting) keyboardChoiceChanged = true;
            updateConversion();
            if (mode === 'generate') {
                generatePassword();
            } else if (document.getElementById('compatible-only').checked &&
                Array.from(passwordField.value).some(function (character) {
                    return !compatibleAlphabet().includes(character);
                })) {
                passwordField.value = '';
            }
            savePreferences();
        });
    });
    ['include-letters', 'include-numbers', 'include-signs', 'compatible-only', 'no-keypad', 'no-ambiguous'].forEach(function (id) {
        document.getElementById(id).addEventListener('change', function () {
            updateAlphabet();
            if (mode === 'generate') generatePassword();
            savePreferences();
        });
    });
    // length pills mirror the hidden <select id="length">
    var lengthSelect = document.getElementById('length');
    var lengthPills = Array.from(document.querySelectorAll('.length-pills [data-length]'));
    function syncLengthPills() {
        lengthPills.forEach(function (pill) {
            pill.setAttribute('aria-checked', pill.dataset.length === lengthSelect.value ? 'true' : 'false');
            pill.tabIndex = pill.dataset.length === lengthSelect.value ? 0 : -1;
        });
    }
    lengthPills.forEach(function (pill, index) {
        pill.addEventListener('click', function () {
            lengthSelect.value = pill.dataset.length;
            lengthSelect.dispatchEvent(new Event('change', {bubbles: true}));
        });
        pill.addEventListener('keydown', function (event) {
            var step = {ArrowRight: 1, ArrowDown: 1, ArrowLeft: -1, ArrowUp: -1}[event.key];
            if (!step) return;
            event.preventDefault();
            var next = lengthPills[(index + step + lengthPills.length) % lengthPills.length];
            next.focus();
            next.click();
        });
    });
    lengthSelect.addEventListener('change', syncLengthPills);
    document.getElementById('length').addEventListener('change', function () {
        updateAlphabet();
        if (mode === 'generate') generatePassword();
        savePreferences();
    });
    generateButton.addEventListener('click', function () {
        setPasswordVisible(false);
        passwordField.value = '';
        updateConversion();
        generateButton.setAttribute('aria-busy', 'true');
        if (regenerationTimer !== null) window.clearTimeout(regenerationTimer);
        regenerationTimer = window.setTimeout(function () {
            if (mode === 'generate') generatePassword();
            generateButton.removeAttribute('aria-busy');
            regenerationTimer = null;
        }, 180);
    });

    reveal.addEventListener('click', function () {
        setPasswordVisible(!passwordVisible);
    });

    function copyText(copyValue) {
        if (!copyValue) return;
        var done = function () { copyStatus.textContent = T.copyDone; };
        if (navigator.clipboard && window.isSecureContext) {
            navigator.clipboard.writeText(copyValue).then(done).catch(function () { copyStatus.textContent = T.copyError; });
        } else {
            var temporary = document.createElement('textarea');
            temporary.value = copyValue;
            temporary.style.position = 'fixed';
            temporary.style.opacity = '0';
            document.body.appendChild(temporary);
            temporary.select();
            try { document.execCommand('copy') ? done() : (copyStatus.textContent = T.copyError); }
            catch (error) { copyStatus.textContent = T.copyError; }
            temporary.remove();
        }
    }

    copyButton.addEventListener('click', function () { copyText(passwordField.value); });
    copyConvertedButton.addEventListener('click', function () {
        copyText(textField.value ? convert(textField.value).text : '');
    });

    function detectSourceLayout() {
        if (!navigator.keyboard || !navigator.keyboard.getLayoutMap) return;
        var positions = {
            KeyQ: 'AD01', KeyW: 'AD02', KeyY: 'AD06', KeyZ: 'AB01',
            Digit1: 'AE01', Digit2: 'AE02', Digit6: 'AE06', Digit8: 'AE08',
            Minus: 'AE11', BracketLeft: 'AD11', Semicolon: 'AC10', Quote: 'AC11',
            Comma: 'AB08', Period: 'AB09', Slash: 'AB10'
        };
        navigator.keyboard.getLayoutMap().then(function (map) {
            if (keyboardChoiceChanged) return;
            var keys = Object.keys(positions).filter(function (code) { return map.get(code); });
            if (keys.length < 10) return;
            var matches = Object.keys(layouts).filter(function (id) {
                var candidate = layouts[id];
                return candidate.platform === sourceLayout().platform && keys.every(function (code) {
                    var symbols = candidate.keys[positions[code]];
                    return symbols && keyboards.plain(symbols[0]) === map.get(code);
                });
            });
            if (matches.length !== 1 || matches[0] === local.value) return;
            var language = function (id) { return id.replace(/-(pc|mac)$/, ''); };
            if (language(matches[0]) === language(remote.value)) {
                remote.value = language(matches[0]) === 'us' ? 'fr-pc' : 'us-pc';
            }
            local.value = matches[0];
            detecting = true;
            local.dispatchEvent(new Event('change', {bubbles: true}));
            detecting = false;
        }).catch(function () { /* layout map unavailable */ });
    }

    var preferences = readPreferences();
    var platform = (navigator.userAgentData && navigator.userAgentData.platform) || navigator.platform || navigator.userAgent;
    if (/mac/i.test(platform)) local.value = local.value.replace('-pc', '-mac');
    if (preferences) {
        if (Object.prototype.hasOwnProperty.call(layouts, preferences.local)) local.value = preferences.local;
        if (Object.prototype.hasOwnProperty.call(layouts, preferences.remote)) remote.value = preferences.remote;
        document.getElementById('length').value = preferences.length;
        document.getElementById('include-letters').checked = preferences.letters;
        document.getElementById('include-numbers').checked = preferences.numbers;
        document.getElementById('include-signs').checked = preferences.signs;
        document.getElementById('compatible-only').checked = preferences.compatibleOnly;
        document.getElementById('no-keypad').checked = preferences.noKeypad;
        document.getElementById('no-ambiguous').checked = preferences.noAmbiguous;
        keyboardChoiceChanged = preferences.keyboardChosen;
    }
    syncLengthPills();
    keyboards.render();
    setMode(preferences ? preferences.mode : 'convert');
    if (!keyboardChoiceChanged) detectSourceLayout();

    // H1: every 2 s one layout name slides one or two places left or right (FLIP animation)
    var heroLayouts = document.querySelector('.hero-layouts');
    if (heroLayouts && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        window.setInterval(function () {
            if (document.hidden) return;
            var items = Array.from(heroLayouts.children);
            var from = Math.floor(Math.random() * items.length);
            var to = from + (Math.random() < .5 ? -1 : 1) * (1 + Math.floor(Math.random() * 2));
            to = Math.max(0, Math.min(items.length - 1, to));
            if (to === from) return;
            var before = items.map(function (item) { return item.getBoundingClientRect(); });
            heroLayouts.insertBefore(items[from], to > from ? items[to].nextSibling : items[to]);
            items.forEach(function (item, index) {
                var after = item.getBoundingClientRect();
                var dx = before[index].left - after.left, dy = before[index].top - after.top;
                if (!dx && !dy) return;
                item.style.transition = 'none';
                item.style.transform = 'translate(' + dx + 'px, ' + dy + 'px)';
                item.getBoundingClientRect();
                item.style.transition = 'transform .7s cubic-bezier(.2, .8, .2, 1)';
                item.style.transform = '';
            });
        }, 2000);
    }
}());
