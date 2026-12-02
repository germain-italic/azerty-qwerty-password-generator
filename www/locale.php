<?php

//--------------------------------------------------------------------------------------//
//                                                                                      //
//                                       FRANÇAIS                                       //
//                                                                                      //
//--------------------------------------------------------------------------------------//

$locale['FR']['lang']          = 'fr';
$locale['FR']['title']        = 'Convertisseur de clavier AZERTY, QWERTY, QWERTZ et mots de passe — TypeMundo';
$locale['FR']['description']  = 'Clavier AZERTY, QWERTY, QWERTZ, cyrillique ou JIS, et ordinateur distant réglé autrement (KVM, iDRAC, BIOS, VM) ? Touches à presser, texte converti, mot de passe compatible.';
$locale['FR']['cover-heading'] = 'Convertisseur de clavier AZERTY, QWERTY, QWERTZ';
$locale['FR']['lead']         = 'Votre clavier et l’ordinateur distant n’ont pas la même disposition ? TypeMundo indique les touches à presser et crée des mots de passe qui se tapent pareil des deux côtés. 15 dispositions PC et Mac : AZERTY, QWERTY, QWERTZ, cyrillique (ЙЦУКЕН) et japonais (JIS).';
$locale['FR']['length']        = 'Longueur';
$locale['FR']['letters']       = 'Lettres';
$locale['FR']['numbers']       = 'Chiffres';
$locale['FR']['specials']      = 'Signes';
$locale['FR']['submit']        = 'Nouveau mot de passe';
$locale['FR']['copy']          = 'Copier';
$locale['FR']['show']          = 'Afficher';
$locale['FR']['hide']          = 'Masquer';
$locale['FR']['kb-hint']       = 'Une case par caractère, dans l’ordre. Cliquez sur une case, ou utilisez ‹ ›, pour la repérer sur le clavier dessiné.';
$locale['FR']['kb-prev']       = 'Précédent';
$locale['FR']['kb-next']       = 'Suivant';
$locale['FR']['mode-label']   = 'Mode de l’outil';
$locale['FR']['mode-convert'] = 'Convertir un texte';
$locale['FR']['mode-generate'] = 'Créer un mot de passe';
$locale['FR']['source-text']  = 'Mon texte';
$locale['FR']['password-label'] = 'Votre mot de passe';
$locale['FR']['password-placeholder'] = 'Mot de passe généré ou saisi';
$locale['FR']['converted-label'] = 'Si je tape ce texte tel quel, l’autre ordinateur reçoit';
$locale['FR']['output-placeholder'] = 'Le résultat apparaîtra ici';
$locale['FR']['privacy-note'] = 'Rien n’est envoyé au serveur : texte et mots de passe restent dans votre navigateur.';
$locale['FR']['alphabet-info'] = 'Caractères identiques sur les deux claviers';
$locale['FR']['conversion-missing'] = 'Les caractères marqués � n’existent pas sur le clavier de l’autre ordinateur.';
$locale['FR']['copy-done'] = 'Copié';
$locale['FR']['copy-error'] = 'Copie impossible dans ce navigateur.';
$locale['FR']['compatible-only'] = 'Seulement les caractères identiques sur les deux claviers';
$locale['FR']['alphabet-all'] = 'Tous les caractères';
$locale['FR']['no-alphabet'] = 'Aucun caractère dans les catégories sélectionnées.';
$locale['FR']['unavailable-groups'] = 'Catégories indisponibles pour cette paire : %s.';
$locale['FR']['key-guide-convert'] = 'Pour que l’autre ordinateur reçoive mon texte, je presse';
$locale['FR']['key-guide-generate'] = 'Pour taper ce mot de passe sur l’autre ordinateur, je presse';
$locale['FR']['pass-placeholder'] = 'Saisissez ou collez le texte à obtenir sur l’autre ordinateur';
$locale['FR']['kb-empty']     = 'Saisissez un texte ou créez un mot de passe : les touches à presser s’afficheront ici.';
$locale['FR']['og-locale']    = 'fr_FR';
$locale['FR']['about-title']  = 'Pourquoi le texte change d’un clavier à l’autre ?';
$locale['FR']['about-1']      = 'Une touche envoie sa position, pas ce qui est écrit dessus. Si l’ordinateur distant est réglé sur une autre disposition, la même position produit un autre caractère : le A d’un clavier AZERTY devient un Q en QWERTY, le Z d’un QWERTZ devient un Y, et le Й d’un clavier russe un Q.';
$locale['FR']['credits'] = 'Réalisé par';
$locale['FR']['about-2']      = 'Le générateur ne garde que les caractères identiques sur les deux claviers, puis tire le mot de passe avec l’aléatoire cryptographique du navigateur. Rien n’est envoyé au serveur.';
$locale['FR']['kb-local']      = 'Disposition du clavier source';
$locale['FR']['kb-remote']     = 'Disposition du clavier cible';
$locale['FR']['source-short'] = 'Sur mon clavier :';
$locale['FR']['target-short'] = 'Sur l’autre ordinateur :';
$locale['FR']['kb-legend']     = 'En blanc : ce qui est écrit sur votre touche. En jaune : ce que reçoit l’autre ordinateur.';
$locale['FR']['kb-note']       = 'Pavé numérique : activez Verr Num sur l’autre ordinateur.';
$locale['FR']['uses-title']   = 'Quand l’utiliser ?';
$locale['FR']['uses']         = array('Console KVM, iDRAC, iLO ou IPMI d’un serveur', 'BIOS, UEFI ou chargeur de démarrage, souvent en QWERTY US', 'Machine virtuelle, VNC ou bureau à distance mal réglés', 'Ordinateur prêté ou clavier étranger en déplacement');
$locale['FR']['faq-title']    = 'Questions fréquentes';
$locale['FR']['faq']          = array(
    array('Quelles dispositions de clavier sont prises en charge ?', 'Anglais US et UK, français (France, Belgique, Suisse, Canada multilingue), allemand, suisse allemand, espagnol, italien, tchèque, finnois, russe, ukrainien et japonais (JIS), chacune en version PC et Mac.'),
    array('Quels caractères sont identiques en AZERTY et en QWERTY ?', 'Sur un PC : les lettres sauf A, Q, W, Z et M, le signe = et les signes du pavé numérique / * - +. Les chiffres du haut demandent Maj en AZERTY ; ceux du pavé numérique sont identiques.'),
    array('Pourquoi mon mot de passe est refusé sur une console distante ?', 'La console traduit les touches selon sa propre disposition, souvent QWERTY US. Un mot de passe tapé en AZERTY arrive donc modifié. Tapez les touches indiquées ici, ou utilisez un mot de passe compatible.'),
    array('Mes données sont-elles envoyées ?', 'Non. La conversion et la génération se font dans votre navigateur ; le serveur ne reçoit ni texte ni mot de passe.'),
);
$locale['FR']['source-code']  = 'Code source';
$locale['FR']['kb-js']         = array('shift' => 'Maj', 'altgr-pc' => 'AltGr', 'altgr-mac' => '⌥ droite', 'altgr-us-pc' => 'Alt droite', 'then' => 'puis', 'or' => 'ou', 'keypad' => 'pavé', 'space' => 'Espace', 'enter' => 'Entrée', 'tab' => 'Tab', 'chars' => 'caractères', 'missing' => 'absent de l’autre clavier');



//--------------------------------------------------------------------------------------//
//                                                                                      //
//                                       ENGLISH                                        //
//                                                                                      //
//--------------------------------------------------------------------------------------//

$locale['EN']['lang']          = 'en';
$locale['EN']['title']        = 'Keyboard layout converter: AZERTY, QWERTY, QWERTZ & passwords — TypeMundo';
$locale['EN']['description']  = 'AZERTY, QWERTY, QWERTZ, Cyrillic or JIS keyboard, and a remote computer set to another layout (KVM, iDRAC, BIOS, VM)? See which keys to press, convert text, create compatible passwords.';
$locale['EN']['cover-heading'] = 'Keyboard layout converter: AZERTY, QWERTY, QWERTZ';
$locale['EN']['lead']         = 'Your keyboard and the remote computer use different layouts? TypeMundo shows which keys to press and creates passwords that type the same on both sides. 15 PC and Mac layouts: AZERTY, QWERTY, QWERTZ, Cyrillic (ЙЦУКЕН) and Japanese (JIS).';
$locale['EN']['length']        = 'Length';
$locale['EN']['letters']       = 'Letters';
$locale['EN']['numbers']       = 'Numbers';
$locale['EN']['specials']      = 'Signs';
$locale['EN']['submit']        = 'New password';
$locale['EN']['copy']          = 'Copy';
$locale['EN']['show']          = 'Show';
$locale['EN']['hide']          = 'Hide';
$locale['EN']['kb-hint']       = 'One box per character, in order. Click a box, or use ‹ ›, to find it on the drawn keyboard.';
$locale['EN']['kb-prev']       = 'Previous';
$locale['EN']['kb-next']       = 'Next';
$locale['EN']['mode-label']   = 'Tool mode';
$locale['EN']['mode-convert'] = 'Convert text';
$locale['EN']['mode-generate'] = 'Create a password';
$locale['EN']['source-text']  = 'My text';
$locale['EN']['password-label'] = 'Your password';
$locale['EN']['password-placeholder'] = 'Generated or entered password';
$locale['EN']['converted-label'] = 'If I type this text as-is, the other computer receives';
$locale['EN']['output-placeholder'] = 'The result will appear here';
$locale['EN']['privacy-note'] = 'Nothing is sent to the server: text and passwords stay in your browser.';
$locale['EN']['alphabet-info'] = 'Characters identical on both keyboards';
$locale['EN']['conversion-missing'] = 'Characters marked � do not exist on the other computer’s keyboard.';
$locale['EN']['copy-done'] = 'Copied';
$locale['EN']['copy-error'] = 'Could not copy in this browser.';
$locale['EN']['compatible-only'] = 'Only characters identical on both keyboards';
$locale['EN']['alphabet-all'] = 'All characters';
$locale['EN']['no-alphabet'] = 'No characters in the selected groups.';
$locale['EN']['unavailable-groups'] = 'Groups unavailable for this pair: %s.';
$locale['EN']['key-guide-convert'] = 'To make the other computer receive my text, I press';
$locale['EN']['key-guide-generate'] = 'To type this password on the other computer, I press';
$locale['EN']['pass-placeholder'] = 'Enter or paste the text you want on the other computer';
$locale['EN']['kb-empty']     = 'Enter text or create a password to see which keys to press.';
$locale['EN']['og-locale']    = 'en_US';
$locale['EN']['about-title']  = 'Why does text change from one keyboard to another?';
$locale['EN']['about-1']      = 'A key sends its position, not the label printed on it. If the remote computer uses another layout, the same position produces another character: the A of an AZERTY keyboard becomes a Q in QWERTY, the Z of a QWERTZ keyboard becomes a Y, and the Й of a Russian keyboard a Q.';
$locale['EN']['credits'] = 'Made by';
$locale['EN']['about-2']      = 'The generator keeps only the characters that are identical on both keyboards, then draws the password with the browser’s cryptographic random generator. Nothing is sent to the server.';
$locale['EN']['kb-local']      = 'Source keyboard layout';
$locale['EN']['kb-remote']     = 'Target keyboard layout';
$locale['EN']['source-short'] = 'On my keyboard:';
$locale['EN']['target-short'] = 'On the other computer:';
$locale['EN']['kb-legend']     = 'White: what is printed on your key. Yellow: what the other computer receives.';
$locale['EN']['kb-note']       = 'Numeric keypad: turn Num Lock on on the other computer.';
$locale['EN']['uses-title']   = 'When to use it?';
$locale['EN']['uses']         = array('Server KVM, iDRAC, iLO or IPMI console', 'BIOS, UEFI or boot loader, often in US QWERTY', 'Virtual machine, VNC or remote desktop with the wrong layout', 'Borrowed computer or foreign keyboard while travelling');
$locale['EN']['faq-title']    = 'Frequently asked questions';
$locale['EN']['faq']          = array(
    array('Which keyboard layouts are supported?', 'English (US, UK), French (France, Belgium, Switzerland, Canadian multilingual), German, Swiss German, Spanish, Italian, Czech, Finnish, Russian, Ukrainian and Japanese (JIS), each in PC and Mac versions.'),
    array('Which characters are the same on AZERTY and QWERTY?', 'On a PC: letters except A, Q, W, Z and M, the = sign and the keypad signs / * - +. Top-row digits need Shift on AZERTY; keypad digits are the same.'),
    array('Why is my password rejected on a remote console?', 'The console translates keys with its own layout, often US QWERTY, so a password typed on another layout arrives changed. Press the keys shown here, or use a compatible password.'),
    array('Is my data sent anywhere?', 'No. Conversion and generation run in your browser; the server receives neither text nor passwords.'),
);
$locale['EN']['source-code']  = 'Source code';
$locale['EN']['kb-js']         = array('shift' => 'Shift', 'altgr-pc' => 'AltGr', 'altgr-mac' => 'right ⌥', 'altgr-us-pc' => 'right Alt', 'then' => 'then', 'or' => 'or', 'keypad' => 'keypad', 'space' => 'Space', 'enter' => 'Enter', 'tab' => 'Tab', 'chars' => 'characters', 'missing' => 'not on the other keyboard');
