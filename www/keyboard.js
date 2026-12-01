/*
 * Remote keyboard helper: which key to press on my keyboard to get a character on a remote terminal
 * (KVM console, BIOS, virtual machine, remote desktop) that uses another layout.
 * A key press sends its position, not its label: the remote layout decides the character.
 * Layouts: levels [base, Shift, AltGr], "*x" = dead key. Source: xkb tables (fr, fr(mac), us),
 * FR PC aligned on Windows (AltGr + é / è are dead keys).
 */
(function () {
    'use strict';

    var LAYOUTS = {
    "fr-pc": {"TLDE":["²",null],"AE01":["&","1"],"AE02":["é","2","*~"],"AE03":["\"","3","#"],"AE04":["'","4","{"],"AE05":["(","5","["],"AE06":["-","6","|"],"AE07":["è","7","*`"],"AE08":["_","8","\\"],"AE09":["ç","9","^"],"AE10":["à","0","@"],"AE11":[")","°","]"],"AE12":["=","+","}"],"AD01":["a","A"],"AD02":["z","Z"],"AD03":["e","E","€"],"AD04":["r","R"],"AD05":["t","T"],"AD06":["y","Y"],"AD07":["u","U"],"AD08":["i","I"],"AD09":["o","O"],"AD10":["p","P"],"AD11":["*^","*¨"],"AD12":["$","£","¤"],"AC01":["q","Q","@"],"AC02":["s","S"],"AC03":["d","D"],"AC04":["f","F"],"AC05":["g","G"],"AC06":["h","H"],"AC07":["j","J"],"AC08":["k","K"],"AC09":["l","L"],"AC10":["m","M","µ"],"AC11":["ù","%"],"BKSL":["*","µ"],"LSGT":["<",">","|"],"AB01":["w","W"],"AB02":["x","X"],"AB03":["c","C"],"AB04":["v","V"],"AB05":["b","B"],"AB06":["n","N"],"AB07":[",","?"],"AB08":[";","."],"AB09":[":","/"],"AB10":["!","§"]},
    "fr-mac": {"TLDE":["@","#"],"AE01":["&","1"],"AE02":["é","2"],"AE03":["\"","3"],"AE04":["'","4"],"AE05":["(","5"],"AE06":["§","6"],"AE07":["è","7"],"AE08":["!","8"],"AE09":["ç","9"],"AE10":["à","0"],"AE11":[")","°"],"AE12":["-","_"],"AD01":["a","A"],"AD02":["z","Z"],"AD03":["e","E"],"AD04":["r","R"],"AD05":["t","T"],"AD06":["y","Y"],"AD07":["u","U"],"AD08":["i","I"],"AD09":["o","O"],"AD10":["p","P"],"AD11":["*^","*¨"],"AD12":["$","*"],"AC01":["q","Q"],"AC02":["s","S"],"AC03":["d","D"],"AC04":["f","F"],"AC05":["g","G"],"AC06":["h","H"],"AC07":["j","J"],"AC08":["k","K"],"AC09":["l","L"],"AC10":["m","M"],"AC11":["ù","%"],"BKSL":["*`","£"],"LSGT":["<",">"],"AB01":["w","W"],"AB02":["x","X"],"AB03":["c","C"],"AB04":["v","V"],"AB05":["b","B"],"AB06":["n","N"],"AB07":[",","?"],"AB08":[";","."],"AB09":[":","/"],"AB10":["=","+"]},
    "us": {"TLDE":["`","~"],"AE01":["1","!"],"AE02":["2","@"],"AE03":["3","#"],"AE04":["4","$"],"AE05":["5","%"],"AE06":["6","^"],"AE07":["7","&"],"AE08":["8","*"],"AE09":["9","("],"AE10":["0",")"],"AE11":["-","_"],"AE12":["=","+"],"AD01":["q","Q"],"AD02":["w","W"],"AD03":["e","E"],"AD04":["r","R"],"AD05":["t","T"],"AD06":["y","Y"],"AD07":["u","U"],"AD08":["i","I"],"AD09":["o","O"],"AD10":["p","P"],"AD11":["[","{"],"AD12":["]","}"],"AC01":["a","A"],"AC02":["s","S"],"AC03":["d","D"],"AC04":["f","F"],"AC05":["g","G"],"AC06":["h","H"],"AC07":["j","J"],"AC08":["k","K"],"AC09":["l","L"],"AC10":[";",":"],"AC11":["'","\""],"BKSL":["\\","|"],"LSGT":[null,null],"AB01":["z","Z"],"AB02":["x","X"],"AB03":["c","C"],"AB04":["v","V"],"AB05":["b","B"],"AB06":["n","N"],"AB07":["m","M"],"AB08":[",","<"],"AB09":[".",">"],"AB10":["/","?"]},
    };

    // ISO keyboard, widths in key units (15 per row). Keys without a layout entry are modifiers or blanks.
    var ROWS = [
        [['TLDE', 1], ['AE01', 1], ['AE02', 1], ['AE03', 1], ['AE04', 1], ['AE05', 1], ['AE06', 1], ['AE07', 1], ['AE08', 1], ['AE09', 1], ['AE10', 1], ['AE11', 1], ['AE12', 1], ['BKSP', 2]],
        [['TAB', 1.75], ['AD01', 1], ['AD02', 1], ['AD03', 1], ['AD04', 1], ['AD05', 1], ['AD06', 1], ['AD07', 1], ['AD08', 1], ['AD09', 1], ['AD10', 1], ['AD11', 1], ['AD12', 1], ['RTRN', 1.25, 2]],
        [['CAPS', 1.75], ['AC01', 1], ['AC02', 1], ['AC03', 1], ['AC04', 1], ['AC05', 1], ['AC06', 1], ['AC07', 1], ['AC08', 1], ['AC09', 1], ['AC10', 1], ['AC11', 1], ['BKSL', 1]],
        [['LFSH', 1.25], ['LSGT', 1], ['AB01', 1], ['AB02', 1], ['AB03', 1], ['AB04', 1], ['AB05', 1], ['AB06', 1], ['AB07', 1], ['AB08', 1], ['AB09', 1], ['AB10', 1], ['RTSH', 2.75]]
    ];
    // US keyboards are ANSI: no key next to left Shift, long Enter on the home row.
    var ROWS_ANSI = [
        ROWS[0],
        [['TAB', 1.5]].concat(ROWS[1].slice(1, 13), [['BKSL', 1.5]]),
        [['CAPS', 1.75]].concat(ROWS[2].slice(1, 12), [['RTRN', 2.25]]),
        [['LFSH', 2.25]].concat(ROWS[3].slice(2, 12), [['RTSH', 2.75]])
    ];
    var BOTTOM = {
        pc: [['LCTL', 1.5], ['LWIN', 1.25], ['LALT', 1.25], ['SPCE', 5.75], ['RALT', 1.25], ['RWIN', 1.25], ['MENU', 1.25], ['RCTL', 1.5]],
        mac: [['LCTL', 1.5], ['LALT', 1.5], ['LWIN', 1.75], ['SPCE', 6.5], ['RWIN', 1.75], ['RALT', 1.5], ['RCTL', 0.5]]
    };
    var MOD_LABELS = {
        pc: {BKSP: '⌫', TAB: '⇥', RTRN: '↵', CAPS: '⇪', LFSH: '⇧', RTSH: '⇧', LCTL: 'Ctrl', LWIN: '⊞', LALT: 'Alt', SPCE: '', RALT: 'AltGr', RWIN: '⊞', MENU: '☰', RCTL: 'Ctrl'},
        mac: {BKSP: '⌫', TAB: '⇥', RTRN: '↵', CAPS: '⇪', LFSH: '⇧', RTSH: '⇧', LCTL: 'ctrl', LALT: '⌥', LWIN: '⌘', SPCE: '', RWIN: '⌘', RALT: '⌥', RCTL: ''}
    };
    // Numeric keypad: [key, label, column, row, column span, row span]. Same characters on every layout.
    var KEYPAD = {
        pc: [['KPNL', '⇭', 1, 1], ['KPDV', '/', 2, 1], ['KPMU', '*', 3, 1], ['KPSU', '-', 4, 1], ['KP7', '7', 1, 2], ['KP8', '8', 2, 2], ['KP9', '9', 3, 2], ['KPAD', '+', 4, 2, 1, 2],
            ['KP4', '4', 1, 3], ['KP5', '5', 2, 3], ['KP6', '6', 3, 3], ['KP1', '1', 1, 4], ['KP2', '2', 2, 4], ['KP3', '3', 3, 4], ['KPEN', '↵', 4, 4, 1, 2], ['KP0', '0', 1, 5, 2], ['KPDL', '.', 3, 5]],
        mac: [['KPCL', '⌧', 1, 1], ['KPEQ', '=', 2, 1], ['KPDV', '/', 3, 1], ['KPMU', '*', 4, 1], ['KP7', '7', 1, 2], ['KP8', '8', 2, 2], ['KP9', '9', 3, 2], ['KPSU', '-', 4, 2],
            ['KP4', '4', 1, 3], ['KP5', '5', 2, 3], ['KP6', '6', 3, 3], ['KPAD', '+', 4, 3], ['KP1', '1', 1, 4], ['KP2', '2', 2, 4], ['KP3', '3', 3, 4], ['KPEN', '↵', 4, 4, 1, 2], ['KP0', '0', 1, 5, 2], ['KPDL', ',', 3, 5]]
    };
    var KEYPAD_CHARS = {KPDV: '/', KPMU: '*', KPSU: '-', KPAD: '+', KPDL: '.', KP0: '0', KP1: '1', KP2: '2', KP3: '3', KP4: '4', KP5: '5', KP6: '6', KP7: '7', KP8: '8', KP9: '9'};

    var root = document.getElementById('kb');
    if (!root) {
        return;
    }
    var T = JSON.parse(root.getAttribute('data-i18n'));
    var form = {
        local: document.getElementById('kb-local'),
        computer: document.getElementById('kb-computer'),
        remote: document.getElementById('kb-remote'),
        text: document.getElementById('password') // the step 1 password is the text to type
    };
    var board = document.getElementById('kb-board');
    var steps = document.getElementById('kb-steps');
    var nav = {prev: document.getElementById('kb-prev'), next: document.getElementById('kb-next')};
    var selected = -1; // character whose keys are shown, -1: none
    var revealAll = false; // eye button: every character and its keys shown

    function store(key, value) {
        try { localStorage.setItem('kb-' + key, value); } catch (e) { /* storage unavailable */ }
    }
    function stored(key) {
        try { return localStorage.getItem('kb-' + key); } catch (e) { return null; }
    }

    function plain(symbol) {
        return symbol && symbol.charAt(0) === '*' && symbol.length > 1 ? symbol.slice(1) : symbol;
    }
    function isDead(symbol) {
        return !!symbol && symbol.charAt(0) === '*' && symbol.length > 1;
    }
    function isLetter(levels) {
        return levels && levels[0] && levels[1] && levels[0] !== levels[1] && levels[0].toUpperCase() === levels[1];
    }

    function localLayout() {
        return LAYOUTS[form.local.value === 'us' ? 'us' : form.local.value + '-' + form.computer.value];
    }
    function isAnsi() {
        return form.local.value === 'us';
    }
    function remoteLayout() {
        return LAYOUTS[form.remote.value];
    }

    /** Key and level that give the character on the remote layout; a dead key only if nothing else does. */
    function findKey(ch) {
        var layout = remoteLayout(), best = null;
        if (ch === ' ') {
            return {key: 'SPCE', level: 0};
        }
        Object.keys(layout).forEach(function (key) {
            if (isAnsi() && key === 'LSGT') {
                return; // no such key on a US keyboard
            }
            (layout[key] || []).forEach(function (symbol, level) {
                if (plain(symbol) !== ch) {
                    return;
                }
                var hit = {key: key, level: level, dead: isDead(symbol)};
                if (!best || (best.dead && !hit.dead) || (best.dead === hit.dead && level < best.level)) {
                    best = hit;
                }
            });
        });
        return best;
    }
    function findKeypad(ch) {
        return Object.keys(KEYPAD_CHARS).filter(function (key) { return KEYPAD_CHARS[key] === ch; })[0] || null;
    }

    function keyName(key) {
        var levels = localLayout()[key];
        if (key === 'SPCE') {
            return T.space;
        }
        if (isLetter(levels)) {
            return levels[1];
        }
        return [levels[1], levels[0]].filter(Boolean).map(plain).join(' ');
    }
    function modifier(level) {
        var altgr = T['altgr-' + form.local.value + '-' + form.computer.value] || T['altgr-' + form.computer.value];
        return level === 1 ? T.shift : (level === 2 ? altgr : '');
    }

    function kbd(text) {
        var el = document.createElement('kbd');
        el.textContent = text;
        return el;
    }

    function renderSteps() {
        var chars = Array.from(form.text.value).slice(0, 128);
        steps.textContent = '';
        document.getElementById('kb-empty').hidden = chars.length > 0;
        if (selected >= chars.length) {
            selected = -1;
        }
        steps.classList.toggle('kb-masked', !revealAll);
        chars.forEach(function (ch, i) {
            var li = document.createElement('li'), found = findKey(ch), pad = findKeypad(ch);
            var shown = revealAll || i === selected;
            var button = document.createElement('button');
            button.type = 'button';
            button.className = 'kb-char' + (i === selected ? ' active' : '');
            button.textContent = shown ? (ch === ' ' ? '␣' : ch) : '•';
            button.setAttribute('aria-pressed', i === selected ? 'true' : 'false');
            button.setAttribute('aria-label', (i + 1) + ' / ' + chars.length);
            // one character at a time: a click shows it and hides the others, a second click hides it
            button.addEventListener('click', function () { selected = selected === i ? -1 : i; renderSteps(); });
            li.className = i === selected ? 'active' : '';
            var rank = li.appendChild(document.createElement('span'));
            rank.className = 'kb-rank';
            rank.textContent = (i + 1) + '.';
            li.addEventListener('click', function (e) { if (e.target === li || e.target.closest('.kb-combo, .kb-rank')) { button.click(); } });
            li.appendChild(button);
            var combo = li.appendChild(document.createElement('span'));
            combo.className = 'kb-combo';
            if (!shown) {
                combo.className += ' kb-hidden';
                combo.textContent = '• • •';
            } else if (!found && !pad) {
                combo.className += ' kb-missing';
                combo.textContent = T.missing;
            } else if (found) {
                if (found.level) {
                    combo.appendChild(kbd(modifier(found.level)));
                    combo.appendChild(document.createTextNode(' + '));
                }
                combo.appendChild(kbd(keyName(found.key)));
                if (found.dead) {
                    combo.appendChild(document.createTextNode(' ' + T.then + ' '));
                    combo.appendChild(kbd(T.space));
                }
            }
            if (pad && shown) {
                var alt = combo.appendChild(document.createElement('span'));
                alt.className = 'kb-alt';
                alt.textContent = (found ? T.or + ' ' : '') + T.keypad + ' ';
                alt.appendChild(kbd(ch));
            }
            steps.appendChild(li);
        });
        highlight(selected < 0 ? undefined : chars[selected]);
        nav.prev.disabled = selected <= 0;
        nav.next.disabled = selected >= chars.length - 1;
        slide(chars.length);
    }

    // carousel: only VISIBLE characters on screen, centred on the selected one
    var VISIBLE = 3;
    function slide(count) {
        var first = Math.max(0, Math.min(selected - 1, count - VISIBLE));
        steps.style.transform = 'translateX(calc(' + (-first) + ' * (100% + .4rem) / ' + VISIBLE + '))';
        Array.prototype.forEach.call(steps.children, function (li, i) {
            var visible = i >= first && i < first + VISIBLE;
            li.setAttribute('aria-hidden', visible ? 'false' : 'true');
            li.querySelector('.kb-char').tabIndex = visible ? 0 : -1;
        });
        document.getElementById('kb-position').textContent = count ? (selected < 0 ? '' : (selected + 1) + ' / ') + count + ' ' + T.chars : '';
    }

    // step by step: previous / next character, buttons or arrow keys
    function move(delta) {
        var count = Array.from(form.text.value).slice(0, 128).length;
        selected = Math.min(count - 1, Math.max(0, selected + delta));
        renderSteps();
        var active = steps.querySelector('.kb-char.active');
        if (active && steps.contains(document.activeElement)) {
            active.focus();
        }
    }
    nav.prev.addEventListener('click', function () { move(-1); });
    nav.next.addEventListener('click', function () { move(1); });
    steps.addEventListener('keydown', function (e) {
        if (e.key === 'ArrowRight' || e.key === 'ArrowLeft') {
            e.preventDefault();
            move(e.key === 'ArrowRight' ? 1 : -1);
        }
    });

    function label(el, className, text) {
        if (text) {
            var span = document.createElement('span');
            span.className = className;
            span.textContent = text;
            el.appendChild(span);
        }
    }

    function cap(key, width, rows) {
        var el = document.createElement('div');
        el.className = 'kb-key';
        el.dataset.key = key;
        el.style.gridColumn = 'span ' + Math.round(width * 4);
        if (rows) {
            el.style.gridRow = 'span ' + rows;
        }
        var local = localLayout()[key], remote = remoteLayout()[key];
        if (local === undefined) {
            el.classList.add('kb-mod');
            el.textContent = key === 'RALT' && isAnsi() && form.computer.value === 'pc' ? 'Alt' : MOD_LABELS[form.computer.value][key] || '';
            return el;
        }
        var letter = isLetter(local);
        var labels = letter ? [local[1], null] : [plain(local[0]), plain(local[1])];
        var results = remote ? (isLetter(remote) ? [remote[1], null] : [plain(remote[0]), plain(remote[1])]) : ['?', null];
        label(el, 'kb-l1', labels[0]);
        label(el, 'kb-l2', labels[1]);
        label(el, 'kb-r1', results[0]);
        label(el, 'kb-r2', results[1]);
        return el;
    }

    function renderBoard() {
        var computer = form.computer.value, main = document.createElement('div'), pad = document.createElement('div');
        board.textContent = '';
        main.className = 'kb-main';
        (isAnsi() ? ROWS_ANSI : ROWS).concat([BOTTOM[computer]]).forEach(function (row) {
            row.forEach(function (k) { main.appendChild(cap(k[0], k[1], k[2])); });
        });
        pad.className = 'kb-pad';
        KEYPAD[computer].forEach(function (k) {
            var el = document.createElement('div');
            el.className = 'kb-key' + (KEYPAD_CHARS[k[0]] ? '' : ' kb-mod');
            el.dataset.key = k[0];
            el.style.gridColumn = k[2] + ' / span ' + (k[4] || 1);
            el.style.gridRow = k[3] + ' / span ' + (k[5] || 1);
            label(el, 'kb-l1', k[1]);
            if (KEYPAD_CHARS[k[0]] && KEYPAD_CHARS[k[0]] !== k[1]) {
                label(el, 'kb-r1', KEYPAD_CHARS[k[0]]);
            }
            pad.appendChild(el);
        });
        board.appendChild(main);
        board.appendChild(pad);
        renderSteps();
    }

    function highlight(ch) {
        Array.prototype.forEach.call(board.querySelectorAll('.kb-hit'), function (el) { el.classList.remove('kb-hit'); });
        if (ch === undefined) {
            return;
        }
        var found = findKey(ch), pad = findKeypad(ch), mark = function (key) {
            var el = board.querySelector('[data-key="' + key + '"]');
            if (el) {
                el.classList.add('kb-hit');
            }
        };
        if (found) {
            mark(found.key);
            if (found.level === 1) {
                mark('LFSH');
                mark('RTSH');
            }
            if (found.level === 2) {
                mark('RALT');
            }
            if (found.dead) {
                mark('SPCE');
            }
        }
        if (pad) {
            mark(pad);
        }
    }

    // my keyboard follows the page language, the terminal is the other layout; PC or Mac is remembered
    function pairRemote() {
        form.remote.value = form.local.value === 'us' ? 'fr-pc' : 'us';
    }
    form.local.value = document.documentElement.lang === 'fr' ? 'fr' : 'us';
    pairRemote();
    var computer = stored('computer');
    // system of the visitor (Client Hints when available, older properties otherwise); a saved choice wins
    var platform = (navigator.userAgentData && navigator.userAgentData.platform) || navigator.platform || navigator.userAgent;
    form.computer.value = computer === 'pc' || computer === 'mac' ? computer : (/mac/i.test(platform) ? 'mac' : 'pc');
    var localTouched = false;
    form.local.addEventListener('change', function () { localTouched = true; pairRemote(); renderBoard(); });

    // actual layout when the browser exposes it (Chrome, Edge): AZERTY or US-style QWERTY, otherwise page language
    if (navigator.keyboard && navigator.keyboard.getLayoutMap) {
        navigator.keyboard.getLayoutMap().then(function (map) {
            var keys = ['KeyQ', 'KeyW', 'KeyY', 'Semicolon'].map(function (code) { return map.get(code); }).join('');
            var detected = keys === 'azym' ? 'fr' : (keys === 'qwy;' ? 'us' : null);
            if (detected && !localTouched && detected !== form.local.value) {
                form.local.value = detected;
                pairRemote();
                renderBoard();
            }
        }).catch(function () { /* not allowed here: keep the page language */ });
    }
    form.remote.addEventListener('change', renderBoard);
    form.computer.addEventListener('change', function () { store('computer', form.computer.value); renderBoard(); });
    form.text.addEventListener('input', function () {
        selected = revealAll ? Array.from(form.text.value).length - 1 : -1;
        renderSteps();
    });
    form.text.addEventListener('reveal', function (e) {
        revealAll = e.detail;
        selected = -1;
        renderSteps();
    });
    renderBoard();
}());
