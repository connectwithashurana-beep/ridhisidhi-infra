# Ridhi Sidhi Infra - Real Estate Website

Property dikhane, search karne aur admin panel se manage karne wali website.

**Live site:** https://www.webstron.com/aashu/Ashu-demo/ridhisidhi/

**Technology:** PHP, MySQL, HTML, CSS, JavaScript, Bootstrap

## Folder

```
ridhisidhi/
|-- index.php            Har page yahin se khulta hai (address dekh kar sahi page chunta hai)
|-- .htaccess            Saaf address: /properties, /contact-us
|
|-- frontend/            JO VISITOR KO DIKHTA HAI
|   |-- pages/           Har page ki ek file (home, about, properties, contact, login...)
|   |-- layout/          Har page par common hissa (header, navbar, footer, slider, search)
|   `-- assets/          css, js, images, icons (webfonts)
|
|-- backend/             JO PEECHE KAAM KARTA HAI
|   |-- config/          config.php = database setting, database.php = database ka code
|   |-- helpers.php      Common functions (property card, price, photo upload...)
|   |-- forms/           Website ke form save karna (enquiry, login/register, add property)
|   `-- admin/           Admin panel
|       |-- pages/       Admin ke page
|       |-- action/
|       |   |-- list/    Table ka data laana
|       |   |-- form/    Add/Edit form dikhana
|       |   `-- save/    Data save, update, delete karna
|       |-- layout/      Admin ka header, menu, footer
|       |-- uploads/     Admin se daali hui photos
|       `-- assets/, ckeditor/   Panel ka design aur text editor
|
`-- database/            database.sql (phpMyAdmin mein import karne ke liye)
```

## Computer par chalana (XAMPP)

1. Is `ridhisidhi` folder ko `C:\xampp\htdocs` mein rakho.
2. XAMPP mein Apache aur MySQL start karo.
3. `http://localhost/phpmyadmin` mein `ridhisidhi` naam ka naya database banao, phir Import se `database/database.sql` daalo.
4. Kholo: `http://localhost/ridhisidhi/`  |  Admin: `http://localhost/ridhisidhi/admin`

XAMPP ki normal setting (user `root`, password khali) ke liye config badalna nahi padta.

Pehla admin login: `admin@example.com` / `ChangeMe@2026`. Login karte hi admin panel mein password badal do.

## Hosting par live karna

1. `ridhisidhi` folder ke ANDAR ki files `public_html` mein daalo. `database` folder mat daalo.
2. Hosting mein database banao aur `database.sql` import karo.
3. `backend/config/config.php` ki 5 values bharo. `$BASE_URL` ke aakhir mein `/` zaroori hai.
4. `/admin` mein login karke admin password badlo.

Chahiye: PHP 7.2 ya naya, MySQL, Apache ya LiteSpeed.

## Request kaise chalti hai

Visitor `/the-matrix` kholta hai -> `.htaccess` -> `index.php` -> database mein property milti hai -> `frontend/pages/property-details.php`

Enquiry form -> `backend/forms/enquiry.php` -> database -> admin ke "User Inquiries" mein dikhti hai
