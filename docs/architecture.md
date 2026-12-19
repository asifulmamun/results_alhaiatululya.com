# Architecture

## Overview

Plain PHP pages, no router and no framework. Each page includes the config files it needs and prints HTML directly.

```
Browser
  │
  ├─ GET /                         index.php
  │     ├─ includes result/config/config.php (titles only, no DB)
  │     └─ includes template-part/index-form_individual.php  (default)
  │        or template-part/index-form_madrasha.php          (?result=form_madrasha)
  │
  ├─ GET /result/?roll=N           result/index.php
  │     ├─ result/config/conn.php   → $conn (mysqli)
  │     ├─ result/config/config.php → result_data(), division(), titles
  │     └─ result_data('col') = SELECT * FROM takmil_1442 WHERE roll = N  (one query per field)
  │
  ├─ GET /result/madrasha.php?madrasah_code=N
  │     ├─ conn.php, config.php
  │     ├─ count:  SELECT division FROM takmil_1442 WHERE madrasah_code = N
  │     └─ rows:   SELECT * FROM takmil_1442 WHERE madrasah_code = N
  │
  └─ GET /result/config/install.php   (one time)
        └─ CREATE TABLE IF NOT EXISTS takmil_1442
```

Every page also loads `https://asifulmamun.info/data/access/route_alhaiatululya.com.js` from the developer's own site. That script can fill the empty `#notice` and `#route*` divs (notices, messages, or turning the site off) without a deploy.

## Forms

- Roll form: `GET` to `result` (the `result/` folder, which serves `result/index.php`) with `roll`, plus hidden `result_type` and `result` fields that the PHP does not use.
- Madrasah form: `GET` to `./result/madrasha.php` with `madrasah_code`, plus the same unused hidden fields.

## Data model

One table, created by `result/config/install.php` (same SQL in `result/config/db.sql`):

| Column | Type | Meaning |
|---|---|---|
| `madrasah_code` | varchar(50) | Madrasah code |
| `roll` | varchar(50) | Roll number |
| `bukhari_101`, `bukhari_102` | varchar(250) | Bukhari part 1 and 2 marks |
| `muslim_103`, `muslim_104` | varchar(250) | Muslim part 1 and 2 |
| `tirmizi_105`, `tirmizi_106` | varchar(250) | Tirmizi part 1 and 2 |
| `abu_daud_107` | varchar(250) | Abu Dawud |
| `nasai_108` | varchar(250) | Nasai and Ibn Majah |
| `tohavi_109` | varchar(250) | Sharh Ma'ani al-Athar (Tahawi) |
| `muatta_110` | varchar(250) | Muwatta (both) |
| `kiriyat_111` | varchar(250) | Qirat |
| `total` | varchar(250) | Total marks |
| `division` | varchar(250) | `Star`, `1st`, `2nd`, `3rd`, anything else = fail (রাসিব) |
| `name` | longtext | Student name, stored as ANSI (Bijoy) text |

No primary key and no index. Data was prepared in Google Sheets, exported as CSV and imported with phpMyAdmin.

## Configuration

- `result/config/conn.php` (not in git): creates `$conn = new mysqli(...)`, sets charset `utf8`, and must define `$dbname` (used by `install.php`). Template: `conn-sample.php`.
- `result/config/config.php`: site title, exam title and year, `result_data()` and `division()`.

## Front end

- Home page CSS: `sass/` → `css/style.css`. Result pages CSS: `result/sass/` → `result/css/style.css`. Compiled, minified, with source maps (compiler not recorded in the repo; a VS Code Live Sass Compiler or `sass` CLI gives the same output).
- Names and marks use the `ansi_font` class (AdorNiorrit V2 Light) because the data is ANSI-encoded Bengali.
- PDF: `pdf()` in `result/index.php` calls html2pdf.js on `#root`, A4 portrait, scale 2, file name `<roll>_Madrasha_<code>_Takmil_1442_Hijri.pdf`. Print uses `window.print()`.
