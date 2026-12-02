/*
 * Remote keyboard helper: which key to press on my keyboard to get a character on a remote terminal
 * (KVM console, BIOS, virtual machine, remote desktop) that uses another layout.
 * A key press sends its position, not its label: the remote layout decides the character.
 */
(function () {
    'use strict';

    var layouts = JSON.parse(document.getElementById('keyboard-layouts').textContent);

    // ISO keyboard, widths in key units (15 per row). Keys without a layout entry are modifiers or blanks.
    var ROWS = [
        [['TLDE', 1], ['AE01', 1], ['AE02', 1], ['AE03', 1], ['AE04', 1], ['AE05', 1], ['AE06', 1], ['AE07', 1], ['AE08', 1], ['AE09', 1], ['AE10', 1], ['AE11', 1], ['AE12', 1], ['BKSP', 2]],
        [['TAB', 1.75], ['AD01', 1], ['AD02', 1], ['AD03', 1], ['AD04', 1], ['AD05', 1], ['AD06', 1], ['AD07', 1], ['AD08', 1], ['AD09', 1], ['AD10', 1], ['AD11', 1], ['AD12', 1], ['RTRN', 1.25, 2]],
        [['CAPS', 1.75], ['AC01', 1], ['AC02', 1], ['AC03', 1], ['AC04', 1], ['AC05', 1], ['AC06', 1], ['AC07', 1], ['AC08', 1], ['AC09', 1], ['AC10', 1], ['AC11', 1], ['BKSL', 1]],
        [['LFSH', 1.25], ['LSGT', 1], ['AB01', 1], ['AB02', 1], ['AB03', 1], ['AB04', 1], ['AB05', 1], ['AB06', 1], ['AB07', 1], ['AB08', 1], ['AB09', 1], ['AB10', 1], ['RTSH', 2.75]]
    ];
    // ANSI keyboards have no key next to left Shift, long Enter on the home row.
    var ROWS_ANSI = [
        ROWS[0],
        [['TAB', 1.5]].concat(ROWS[1].slice(1, 13), [['BKSL', 1.5]]),
        [['CAPS', 1.75]].concat(ROWS[2].slice(1, 12), [['RTRN', 2.25]]),
        [['LFSH', 2.25]].concat(ROWS[3].slice(2, 12), [['RTSH', 2.75]])
    ];
    var ROWS_JIS = {
        pc: [
            [['HZTG', 1]].concat(ROWS[0].slice(1, 13), [['AE13', 1], ['BKSP', 1]]),
            ROWS[1],
            ROWS[2],
            [['LFSH', 2.25]].concat(ROWS[3].slice(2, 12), [['AB11', 1], ['RTSH', 1.75]])
        ],
        mac: [
            ROWS[0].slice(1, 13).concat([['AE13', 1], ['BKSP', 2]]),
            ROWS[1],
            ROWS[2],
            [['LFSH', 1.75]].concat(ROWS[3].slice(2, 12), [['AB11', 1], ['RTSH', 2.25]])
        ]
    };
    var BOTTOM = {
        pc: [['LCTL', 1.5], ['LWIN', 1.25], ['LALT', 1.25], ['SPCE', 5.75], ['RALT', 1.25], ['RWIN', 1.25], ['MENU', 1.25], ['RCTL', 1.5]],
        mac: [['LCTL', 1.5], ['LALT', 1.5], ['LWIN', 1.75], ['SPCE', 6.5], ['RWIN', 1.75], ['RALT', 1.5], ['RCTL', 0.5]]
    };
    var BOTTOM_JIS = {
        pc: [['LCTL', 1.5], ['LWIN', 1.25], ['LALT', 1.25], ['NFER', 1.25], ['SPCE', 4], ['XFER', 1.25], ['HKTG', 1.25], ['RALT', 1.5], ['RCTL', 1.75]],
        mac: [['JCAP', 1], ['LALT', 1], ['LWIN', 1.25], ['NFER', 1.25], ['SPCE', 4.5], ['XFER', 1.25], ['RWIN', 1.25], ['RALT', 1.25], ['RCTL', 2.25]]
    };
    var JIS_LABELS = {
        pc: {HZTG: '半角', NFER: '無変換', XFER: '変換', HKTG: 'かな'},
        mac: {CAPS: 'Ctrl', JCAP: '⇪', NFER: '英数', XFER: 'かな', RALT: ''}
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
        remote: document.getElementById('kb-remote'),
        text: document.getElementById('kb-helper-text') // desired output on the target keyboard
    };
    var board = document.getElementById('kb-board');
    var steps = document.getElementById('kb-steps');
    var nav = {prev: document.getElementById('kb-prev'), next: document.getElementById('kb-next')};
    var selected = -1; // character whose keys are shown, -1: none
    var revealAll = false; // eye button: every character and its keys shown

    function plain(symbol) {
        return symbol && symbol.charAt(0) === '*' && symbol.length > 1 ? symbol.slice(1) : symbol;
    }
    function isDead(symbol) {
        return !!symbol && symbol.charAt(0) === '*' && symbol.length > 1;
    }
    function hasAltGr(layout) {
        return Object.values(layout.keys).some(function (levels) { return levels[2] || levels[3]; });
    }
    function isLetter(levels) {
        return levels && levels[0] && levels[1] && levels[0] !== levels[1] && levels[0].toUpperCase() === levels[1];
    }

    function localLayout() {
        return layouts[form.local.value];
    }
    function remoteLayout() {
        return layouts[form.remote.value];
    }

    var strokeIndexes = new WeakMap();

    function indexStrokes(layout) {
        if (strokeIndexes.has(layout)) return strokeIndexes.get(layout);
        var symbols = new Map(), composed = new Map();
        Object.keys(layout.keys).forEach(function (key) {
            layout.keys[key].forEach(function (symbol, level) {
                if (!symbol) return;
                if (!symbols.has(symbol)) symbols.set(symbol, []);
                symbols.get(symbol).push({key: key, level: level});
            });
        });
        symbols.forEach(function (strokes) {
            strokes.sort(function (a, b) { return a.level - b.level; });
        });
        symbols.set(' ', [{key: 'SPCE', level: 0}]);
        Object.keys(layout.compositions).forEach(function (sequence) {
            var output = layout.compositions[sequence];
            var parts = Array.from(sequence);
            var first = symbols.get('*' + parts[0]) || [];
            var second = symbols.get(parts[1]) || [];
            if (!composed.has(output)) composed.set(output, []);
            first.forEach(function (start) {
                second.forEach(function (end) { composed.get(output).push([start, end]); });
            });
        });
        var index = {symbols: symbols, composed: composed};
        strokeIndexes.set(layout, index);
        return index;
    }

    function outputForStroke(layout, stroke) {
        if (stroke.key === 'SPCE') return ' ';
        var levels = layout.keys[stroke.key];
        return levels && levels[stroke.level];
    }

    function replay(layout, strokes) {
        var first = outputForStroke(layout, strokes[0]);
        if (!first) return null;
        if (strokes.length === 1) return isDead(first) ? null : first;
        var second = outputForStroke(layout, strokes[1]);
        if (!second || isDead(second)) return null;
        if (!isDead(first)) return first + second;
        var sequence = plain(first) + second;
        return Object.prototype.hasOwnProperty.call(layout.compositions, sequence) ? layout.compositions[sequence] : null;
    }

    function sequencesFor(layout, character) {
        var index = indexStrokes(layout);
        var direct = index.symbols.get(character) || [];
        return direct.map(function (stroke) { return [stroke]; }).concat(index.composed.get(character) || []);
    }

    function convertCharacter(from, to, character) {
        var sequences = sequencesFor(from, character);
        for (var i = 0; i < sequences.length; i++) {
            var result = replay(to, sequences[i]);
            if (result !== null) return result;
        }
        return null;
    }

    window.TypeMundoKeyboards = {layouts: layouts, convertCharacter: convertCharacter, isDead: isDead, plain: plain};

    function findKey(ch) {
        if (ch === ' ') return [{key: 'SPCE', level: 0}];
        if (ch === '\n' || ch === '\r') return [{key: 'RTRN', level: 0}];
        if (ch === '\t') return [{key: 'TAB', level: 0}];
        var source = localLayout();
        var available = sequencesFor(remoteLayout(), ch).filter(function (strokes) {
            return strokes.every(function (stroke) { return stroke.key === 'SPCE' || source.keys[stroke.key]; });
        });
        return available.find(function (strokes) { return replay(source, strokes) === ch; }) || available[0];
    }
    function findKeypad(ch) {
        return Object.keys(KEYPAD_CHARS).filter(function (key) { return KEYPAD_CHARS[key] === ch; })[0] || null;
    }

    function keyName(key) {
        var levels = localLayout().keys[key];
        if (key === 'SPCE') {
            return T.space;
        }
        if (key === 'RTRN') {
            return T.enter;
        }
        if (key === 'TAB') {
            return T.tab;
        }
        if (isLetter(levels)) {
            return levels[1];
        }
        return [levels[1], levels[0]].filter(Boolean).map(plain).join(' ');
    }
    function modifier(level) {
        var source = localLayout();
        var alt = T['altgr-' + source.platform];
        if (source.platform === 'mac' && source.geometry === 'JIS') alt = '⌥';
        if (source.platform === 'pc' && !hasAltGr(source)) alt = T['altgr-us-pc'];
        if (level === 3) return T.shift + ' + ' + alt;
        return level === 1 ? T.shift : alt;
    }

    function kbd(text) {
        var el = document.createElement('kbd');
        el.textContent = text;
        return el;
    }

    function renderSteps() {
        var chars = Array.from(form.text.value).slice(0, 500);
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
            button.textContent = shown ? (ch === ' ' ? '␣' : (ch === '\n' || ch === '\r' ? '↵' : (ch === '\t' ? '⇥' : ch))) : '•';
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
                found.forEach(function (stroke, index) {
                    if (index) combo.appendChild(document.createTextNode(' ' + T.then + ' '));
                    if (stroke.level) {
                        combo.appendChild(kbd(modifier(stroke.level)));
                        combo.appendChild(document.createTextNode(' + '));
                    }
                    combo.appendChild(kbd(keyName(stroke.key)));
                });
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
        var count = Array.from(form.text.value).slice(0, 500).length;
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

    function cap(key, width, rows, altGr) {
        var el = document.createElement('div');
        el.className = 'kb-key';
        el.dataset.key = key;
        el.style.gridColumn = 'span ' + Math.round(width * 4);
        if (rows) {
            el.style.gridRow = 'span ' + rows;
        }
        var source = localLayout(), local = source.keys[key], remote = remoteLayout().keys[key];
        if (local === undefined) {
            el.classList.add('kb-mod');
            var mods = source.geometry === 'JIS' ? JIS_LABELS[source.platform] : {};
            var defaultLabel = key === 'RALT' && source.platform === 'pc' && !altGr ? 'Alt' : MOD_LABELS[source.platform][key];
            el.textContent = mods[key] === undefined ? defaultLabel || '' : mods[key];
            return el;
        }
        var letter = isLetter(local);
        var labels = letter ? [local[1], null] : [plain(local[0]), plain(local[1])];
        var latin = layouts['us-pc'].keys[key];
        if (source.latinLegends && letter && latin && /^[A-Z]$/.test(latin[1])) labels[1] = latin[1];
        var results = remote ? (isLetter(remote) ? [remote[1], null] : [plain(remote[0]), plain(remote[1])]) : ['?', null];
        label(el, 'kb-l1', labels[0]);
        label(el, 'kb-l2', labels[1]);
        label(el, 'kb-r1', results[0]);
        label(el, 'kb-r2', results[1]);
        return el;
    }

    function renderBoard() {
        var source = localLayout(), computer = source.platform, main = document.createElement('div'), pad = document.createElement('div');
        board.textContent = '';
        main.className = 'kb-main';
        var rows = source.geometry === 'ANSI' ? ROWS_ANSI : ROWS;
        var bottom = BOTTOM[computer];
        if (source.geometry === 'JIS') {
            rows = ROWS_JIS[computer];
            bottom = BOTTOM_JIS[computer];
        }
        var altGr = hasAltGr(source);
        rows.concat([bottom]).forEach(function (row) {
            row.forEach(function (k) { main.appendChild(cap(k[0], k[1], k[2], altGr)); });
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
        (found || []).forEach(function (stroke) {
            mark(stroke.key);
            if (stroke.level & 1) {
                mark('LFSH');
                mark('RTSH');
            }
            if (stroke.level & 2) {
                var source = localLayout();
                mark(source.platform === 'mac' && source.geometry === 'JIS' ? 'LALT' : 'RALT');
            }
        });
        if (pad) {
            mark(pad);
        }
    }

    form.local.addEventListener('change', renderBoard);
    form.remote.addEventListener('change', renderBoard);
    form.text.addEventListener('input', function () {
        selected = revealAll ? Array.from(form.text.value).slice(0, 500).length - 1 : -1;
        renderSteps();
    });
    form.text.addEventListener('reveal', function (e) {
        revealAll = e.detail;
        selected = -1;
        renderSteps();
    });
    window.TypeMundoKeyboards.render = renderBoard;
}());
