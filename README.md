# AZERTY QWERTY password generator

Generate passwords that work both on AZERTY and QWERTY keyboards.
Use it now at [https://azerty-qwerty-password-generator.italic.dev](https://azerty-qwerty-password-generator.italic.dev) or install on your server.


## Features

- Available in French and English (browser language detected), easily localizable
- Select password length from 8 to 128 characters
- Letters-only or numeric or combined
- Signs: none, common to AZERTY and QWERTY (numeric keypad `/ * - +`) or all ASCII signs
- Autofocus on the Generate button
- Copy password to clipboard
- Password hidden by default, eye button to show it; the password field can also be typed in, and the keyboard helper always follows it: keys are shown one character at a time (click, Previous / Next, arrow keys), or all at once with the eye
- Keyboard (AZERTY / QWERTY) detected in Chrome and Edge, computer (PC / Mac) detected from the system
- Autofocus on the Copy button when the password is generated
- Remote keyboard helper: pick your keyboard (French AZERTY or US QWERTY), PC or Mac, and the remote terminal layout; it shows which keys to press for each character, on a drawn keyboard


## Requirements

- Web server
- PHP 7 or later (uses `random_int`)


## Installation

- [Download](https://github.com/germain-italic/azerty-qwerty-password-generator/archive/refs/heads/master.zip) or clone ;
- Make the `www/` folder available publicly in your web server
- Optional analytics: put your tracking snippet (HTML) in `tracking.html` next to `www/`, not in it; it is printed in the page `<head>` and ignored by Git


## Todo

- Responsive (keyboard helper done, form still basic)
- Light/Dark mode switch
- Cleaner template
- Lower/uppercase checkboxes
- Remove ambiguous characters checkbox
- Save settings in cookie


## Contributing

- Fork the repo
- Make a new branch with your edits
- Create a pull request, with comments for approval


## Credits

- Made with Bootstrap [Cover](https://getbootstrap.com/docs/4.0/examples/cover/) theme
- Based on a function written by [Hugh Lashbrooke](https://hughlashbrooke.com/2012/04/23/simple-way-to-generate-a-random-password-in-php/)
- From the list compiled by [Jmini](http://docs.jmini.fr/notes/lettres-communes-claviers)
- Inspired by [Password Generator Plus](https://passwordsgenerator.net/plus/)
- Favicon from [motokiwo/123rf](https://www.123rf.com/photo_92713170_stock-vector-vector-icon-for-branding-and-identity-illustration-letter-aq-icon-template-vector-illustration-desig.html) (unlicensed with watermark!) and [RealFaviconGenerator](https://realfavicongenerator.net/favicon_result?file_id=p1fv5289fr1neh1pa51hv8hrrab86)