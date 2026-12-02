#!/usr/bin/env python3
"""Build the TypeMundo catalogue from Unicode CLDR 42 keyboards.zip."""
import json
import re
import sys
from pathlib import Path
from xml.etree import ElementTree

# id, French and English labels, CLDR Windows and Mac locales, PC and Mac geometry.
REGIONS = [
    ('us', 'Anglais US', 'English US', 'en', 'en', 'ANSI', 'ANSI'),
    ('fr', 'Français (France)', 'French (France)', 'fr', 'fr', 'ISO', 'ISO'),
    ('be', 'Français (Belgique)', 'French (Belgium)', 'fr-BE', 'fr-BE', 'ISO', 'ISO'),
    ('de', 'Allemand (DE / AT)', 'German (DE / AT)', 'de', 'de', 'ISO', 'ISO'),
    ('ch-fr', 'Suisse romand', 'Swiss French', 'fr-CH', 'fr-CH', 'ISO', 'ISO'),
    ('ch-de', 'Suisse allemand', 'Swiss German', 'de-CH', 'de-CH', 'ISO', 'ISO'),
    ('gb', 'Anglais UK', 'English UK', 'en-GB', 'en-GB', 'ISO', 'ISO'),
    ('es', 'Espagnol (Espagne)', 'Spanish (Spain)', 'es', 'es', 'ISO', 'ISO'),
    ('it', 'Italien', 'Italian', 'it', 'it', 'ISO', 'ISO'),
    ('cs', 'Tchèque', 'Czech', 'cs', 'cs', 'ISO', 'ISO'),
    ('ca', 'Canadien multilingue', 'Canadian multilingual', 'fr-CA', 'fr-CA', 'ISO', 'ISO'),
    ('fi', 'Finnois', 'Finnish', 'fi', 'fi', 'ISO', 'ISO'),
    ('ru', 'Russe (cyrillique)', 'Russian (Cyrillic)', 'ru', 'ru', 'ANSI', 'ISO'),
    ('ua', 'Ukrainien (cyrillique)', 'Ukrainian (Cyrillic)', 'uk-extended', 'uk', 'ANSI', 'ISO'),
    ('jp', 'Japonais (latin)', 'Japanese (Latin)', None, None, 'JIS', 'JIS'),
]

POSITIONS = {
    **{f'{row}{i:02d}': f'A{row}{i:02d}' for row, count in [('E', 12), ('D', 12), ('C', 11), ('B', 10)]
       for i in range(1, count + 1)},
    'E00': 'TLDE', 'B00': 'LSGT', 'D13': 'BKSL', 'C12': 'BKSL',
}

CLDR = 'https://unicode.org/Public/cldr/42/keyboards.zip'
APPLE = 'https://support.apple.com/en-us/102743'


def decode(value):
    return re.sub(r'\\u\{([0-9a-fA-F]+)\}', lambda match: chr(int(match[1], 16)), value)


def modifier_level(modifiers, system):
    if not modifiers:
        return 0
    for combination in modifiers.split():
        required = set(part for part in combination.split('+') if not part.endswith('?'))
        if system == 'osx':
            required = {re.sub(r'^(opt|shift)[LR]$', r'\1', key) for key in required}
        alternate = {'altR'} if system == 'windows' else {'opt'}
        for level, keys in enumerate([set(), {'shift'}, alternate, alternate | {'shift'}]):
            if required == keys:
                return level
    return None


def import_cldr(directory, system, locale, geometry):
    language, variant_separator, _ = locale.partition('-extended')
    name = f'{language}-t-k0-{system}' + ('-extended' if variant_separator else '')
    root = ElementTree.parse(directory / system / f'{name}.xml').getroot()
    transforms = {}
    for transform in root.findall('.//transform'):
        sequence = decode(transform.get('from', ''))
        if sequence:
            transforms[sequence] = decode(transform.attrib['to'])
    dead_keys = {sequence[0] for sequence in transforms}
    compositions = {sequence: output for sequence, output in transforms.items()
                    if len(sequence) == 2 and len(output) == 1}
    keys = {}
    imported_levels = set()
    for key_map in root.findall('keyMap'):
        level = modifier_level(key_map.get('modifiers'), system)
        if level is None or level in imported_levels:
            continue
        imported_levels.add(level)
        for mapping in key_map.findall('map'):
            position = POSITIONS.get(mapping.attrib['iso'])
            if system == 'osx' and geometry == 'ISO':
                # CLDR records the macOS virtual codes. On Apple ISO hardware
                # the physical keys at these two positions send swapped codes.
                position = {'TLDE': 'LSGT', 'LSGT': 'TLDE'}.get(position, position)
            if not position or (position == 'LSGT' and geometry == 'ANSI'):
                continue
            output = decode(mapping.attrib['to'])
            if not output or any(ord(char) < 32 for char in output):
                continue
            if output in dead_keys and mapping.get('transform') != 'no':
                output = '*' + output
            keys.setdefault(position, [None] * 4)[level] = output
    return keys, compositions, {
        'url': CLDR, 'id': name, 'platformVersion': root.find('version').get('platform')
    }


def japanese(us, platform):
    # Direct Latin mode. PC follows the JIS 106 table; Mac follows the Apple
    # Magic Keyboard legends with the Apple Yen key set to produce ¥.
    keys = {key: levels.copy() for key, levels in us.items() if key not in ('TLDE', 'BKSL')}
    punctuation = {
        'AE02': ['2', '"'], 'AE06': ['6', '&'], 'AE07': ['7', "'"],
        'AE08': ['8', '('], 'AE09': ['9', ')'], 'AE10': ['0', None],
        'AE11': ['-', '='], 'AE12': ['^', '~'], 'AE13': ['¥', '|'],
        'AD11': ['@', '`'], 'AD12': ['[', '{'], 'AC10': [';', '+'],
        'AC11': [':', '*'], 'BKSL': [']', '}'], 'AB11': ['\\', '_'],
    }
    if platform == 'pc':
        punctuation['AE10'][1] = '~'
        punctuation['AE13'][0] = '\\'
    else:
        # The Apple JIS key to the right of slash generates underscore.
        punctuation['AB11'] = ['_', '_']
    keys = {key: levels[:2] for key, levels in keys.items()}
    keys.update(punctuation)
    source = {'url': APPLE, 'id': 'Apple JIS, mode latin'} if platform == 'mac' else {
        'url': 'https://xkeyboard-config.freedesktop.org/layouts/', 'id': 'jp(106), mode latin'
    }
    return keys, {}, source


def main(directory):
    catalogue = {}
    for platform, system, locale_index, geometry_index in [('pc', 'windows', 3, 5), ('mac', 'osx', 4, 6)]:
        for region in REGIONS:
            region_id, fr, en = region[:3]
            geometry = region[geometry_index]
            if region_id == 'jp':
                keys, compositions, source = japanese(catalogue['us-' + platform]['keys'], platform)
            else:
                keys, compositions, source = import_cldr(directory, system, region[locale_index], geometry)
            catalogue[f'{region_id}-{platform}'] = {
                'label': {'FR': fr, 'EN': en}, 'platform': platform, 'geometry': geometry,
                'source': source, 'keys': keys, 'compositions': compositions,
                'latinLegends': region_id in ('ru', 'ua'),
            }

    output = Path(__file__).resolve().parents[1] / 'www' / 'keyboard-layouts.json'
    with output.open('w', encoding='utf-8') as file:
        file.write('{\n')
        file.write(',\n'.join(
            f'  "{name}": ' + json.dumps(entry, ensure_ascii=False)
            for name, entry in catalogue.items()
        ))
        file.write('\n}\n')


if __name__ == '__main__':
    main(Path(sys.argv[1]))
