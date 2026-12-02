# Papp Zoltán · Full-stack fejlesztő

2022 óta fejlesztek üzleti alkalmazásokat. Az Oxford One-nál medior full-stack fejlesztőként Laravelben és Pythonban dolgozom. A REST API-k és fizetési szolgáltatások integrációja mellett DevOps-feladatokkal, automatizálással és AI-integrációval foglalkozom. A főállásom mellett a SzoftLabnál éttermi rendelési, időpontfoglalási és szervizügyviteli rendszereket tervezek, fejlesztek és üzemeltetek.

Távmunkában keresek backend vagy full-stack fejlesztői szerepet, munkaviszonyban vagy B2B együttműködésben. **Kapcsolat:** munka@szoftlab.hu.

[Magyar portfólió](https://pzoli.com/) · [English portfolio](https://pzoli.com/?lang=en) · [Magyar CV](public/docs/Papp_Zoltan_CV_HU.pdf) · [English CV](public/docs/Papp_Zoltan_CV_EN.pdf)

## A kódban

Ez a tároló a kétnyelvű portfólió Laravel 12 és Blade alapú forráskódját tartalmazza.

- A [portfólió vezérlője](app/Http/Controllers/PortfolioController.php) állítja össze a magyar és angol oldalakat, a nyelvi URL-eket és a keresőknek szánt metaadatokat.
- A [tartalom](resources/content/portfolio.json) és a [Blade nézetek](resources/views/portfolio) külön szerkeszthetők.
- A [kapcsolati űrlap](app/Http/Controllers/ContactController.php) validálja az üzenetet. Az [útvonalak](routes/web.php) korlátozzák a küldések gyakoriságát.
- A [funkcionális tesztek](tests/Feature) többek között a nyelvváltást, a projektlinkeket, az űrlapot és a statisztikák hozzáférését ellenőrzik.

## Helyi futtatás

PHP 8.2 vagy újabb, Composer és a tesztekhez a PDO SQLite bővítmény szükséges. A portfólió saját CSS- és JavaScript-fájljai a public könyvtárban találhatók.

```sh
composer install
```

Másold a `.env.example` fájlt `.env` néven. Helyi futtatáshoz állítsd be az `APP_ENV=local`, `APP_URL=http://127.0.0.1:8000` és `MAIL_MAILER=log` értékeket.

```sh
php artisan key:generate
php artisan test
php artisan serve
```

A portfólió a [helyi kezdőlapon](http://127.0.0.1:8000) érhető el. Az üzemeltetés részletei a [kiadási útmutatóban](docs/RELEASE_CHECKLIST.md), a külön meghívómodul leírása a [modul dokumentációjában](docs/RANDI_SETUP.md) található.
