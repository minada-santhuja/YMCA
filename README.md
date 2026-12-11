# YMCA of Pamunugama — Website + Admin Dashboard

## අවශ්‍ය දේ
PHP 8.1 හෝ ඊට අලුත් PHP තියෙන hosting එකක් (cPanel වැනි). Database ඕන නැහැ.
Blogger, GitHub Pages, Netlify වැනි static hosting වල PHP වැඩ කරන්නේ නැහැ.

## Upload කිරීම
1. ZIP එක hosting File Manager එකෙන් `public_html` එකට upload කර Extract කරන්න.
   `ymca-site` folder එක ඇතුළේ තියෙන දේවල් `public_html` එකට දාන්න. Hidden files (`.htaccess`) ද තිබිය යුතුයි.
2. පරණ `index.html` එකක් තිබේ නම් ඉවත් කරන්න (නැත්නම් ඒක මුලින් පෙන්විය හැක).
3. `data/` සහ `uploads/` folders වලට write permission තිබිය යුතුයි (සාමාන්‍යයෙන් 755 ප්‍රමාණවත්).
4. SSL (https) on කරන්න.

## පළමු වතාවට
1. ඔබේ upload එක අවසන් වූ වහාම `https://ඔබේ-domain/admin/` වෙත යන්න.
2. File Manager එකෙන් `data/setup-code.php` open කර code එක copy කරන්න.
3. Code, username, password දමා account එක හදන්න.

## Dashboard එකෙන් කළ හැකි දේ
- සියලු sections වල text, photos, links වෙනස් කිරීම
- Programs, blog stories, events, menu items එකතු කිරීම / මැකීම / පිළිවෙළ වෙනස් කිරීම
- Sections සැඟවීම, පිළිවෙළ වෙනස් කිරීම, අලුත් sections හැදීම
- Colors, logo, SEO title වෙනස් කිරීම
- Membership applications සහ RSVP බැලීම, CSV (Excel) download
- Backup download / restore (අන්තිම save 30 ස්වයංක්‍රීයව තබාගනී)

අලුත් section එකක් menu එකට දාන්න: section එකට ID එකක් (`gallery`) දී, menu link එක `#gallery` කරන්න.
එක් අලුත් section එකකට තියෙන්නේ title, විස්තරය, photo එකක් සහ button එකක්. වෙනත් layout (gallery grid වැනි) සඳහා code වෙනස් කළ යුතුයි.

## Password අමතක වුණොත්
`data/auth.php` මකා `/admin/` වෙත යන්න. අලුත් setup code එකක් හැදේ. (Content මැකෙන්නේ නැහැ.)

## ආරක්ෂාව
- `data/` folder එකේ පුද්ගලික තොරතුරු (නම්, phone numbers) ඇත. එය කිසිවිටෙක share නොකරන්න.
- Update කරද්දී `data/` සහ `uploads/` overwrite නොකරන්න.
- Nginx server එකක නම් `uploads/` තුළ PHP execute වීම server config එකෙන් block කරන්න.

## Computer එකේ test කිරීම
PHP install කර මේ folder එකේ: `php -S localhost:8000` → http://localhost:8000
(මේක test කිරීමට පමණයි.)
