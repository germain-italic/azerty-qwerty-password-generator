<?php

const PASSWORD_LENGTHS = array(1, 2, 8, 12, 16, 32, 64, 128);
// signs: none, common to AZERTY and QWERTY (numeric keypad), or every ASCII sign
const PASSWORD_SIGNS = array('none' => '', 'common' => '/*-+', 'all' => '!"#$%&\'()*+,-./:;<=>?@[\\]^_`{|}~');

/**
 * Random password from the given character sets, drawn with a CSPRNG (random_int).
 * Contains at least one character of each non-empty set when the length allows it.
 */
function random_password($length, array $sets)
{
    $sets = array_values(array_filter($sets, 'strlen'));
    if (!$sets || $length < 1) {
        return '';
    }
    $all = implode('', $sets);
    $chars = array();
    if ($length >= count($sets)) {
        foreach ($sets as $set) {
            $chars[] = $set[random_int(0, strlen($set) - 1)];
        }
    }
    while (count($chars) < $length) {
        $chars[] = $all[random_int(0, strlen($all) - 1)];
    }
    for ($i = count($chars) - 1; $i > 0; $i--) { // Fisher-Yates
        $j = random_int(0, $i);
        list($chars[$i], $chars[$j]) = array($chars[$j], $chars[$i]);
    }
    return implode('', $chars);
}

// request on submission: length and signs limited to the listed values
$pass = '';
$specials = isset($_POST['specials']) && is_string($_POST['specials']) ? $_POST['specials'] : ($_POST ? 'none' : 'common');
$specials = $specials === '1' ? 'common' : $specials; // former checkbox
$specials = array_key_exists($specials, PASSWORD_SIGNS) ? $specials : 'none';
if (isset($_SERVER['REQUEST_METHOD']) && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $length = isset($_POST['length']) && is_string($_POST['length']) ? (int) $_POST['length'] : 0;
    if (in_array($length, PASSWORD_LENGTHS, true)) {
        $pass = random_password($length, array(
            !empty($_POST['letters'])  ? 'ertuiopsdfghjklxcvbnERTUIOPSDFGHJKLXCVBN' : '',
            !empty($_POST['numbers'])  ? '0123456789' : '',
            PASSWORD_SIGNS[$specials],
        ));
    }
}
