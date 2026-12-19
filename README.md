# results_alhaiatululya.com

Online exam result lookup for **Al-Haiatul Ulya Lil-Jamiatil Qawmia Bangladesh** (আল-হাইআতুল উলয়া লিল-জামি‘আতিল কওমিয়া বাংলাদেশ), the Qawmi madrasah board.
It shows the **Dawrah-e-Hadith (Takmil) exam result for 1442 Hijri / 2021** in Bengali.

Students search by roll number. Madrasahs search by madrasah code and get a table of all their students.
A single result can be printed or downloaded as an A4 PDF in the browser.

## Who made it and when

- Built by **Al Mamun ([asifulmamun](https://github.com/asifulmamun))**.
- Git history: 28 commits from **15 July 2021** (`init`) to **6 January 2022**. Most work was done 15 to 18 July 2021 (version 2 and 3 on 18 July), with small updates in September and December 2021.
- All commits are by the same author.

## Tech

- PHP (no framework), MySQL / MariaDB through `mysqli`
- Plain HTML, CSS compiled from Sass (`.scss` sources are committed next to the CSS)
- [html2pdf.js](https://github.com/eKoopmans/html2pdf.js) bundle (`result/js/htmlToPdf.js`) for the PDF download
- Bengali fonts: Hind Siliguri (Google Fonts) and the AdorNiorrit / SutonnyMJ fonts shipped in `result/fonts/`

## Pages

| URL | What it does |
|---|---|
| `/` or `/?result=form_individual` | Home page with the roll number form |
| `/?result=form_madrasha` | Madrasah code form |
| `/result/?roll=123` | One student's result card, print and PDF buttons |
| `/result/madrasha.php?madrasah_code=45` | All students of one madrasah |
| `/result/config/install.php` | One-time script that creates the `takmil_1442` table |

## Run it locally

You need PHP 7.4 or newer (tested to load on PHP 8.3) with the `mysqli` extension, and MySQL or MariaDB.

1. Clone the repo.
   ```bash
   git clone https://github.com/asifulmamun/results_alhaiatululya.com.git
   cd results_alhaiatululya.com
   ```
2. Create a database and a user in MySQL.
   ```sql
   CREATE DATABASE takmil2021 CHARACTER SET utf8 COLLATE utf8_general_ci;
   CREATE USER 'results'@'localhost' IDENTIFIED BY 'choose-a-password';
   GRANT ALL ON takmil2021.* TO 'results'@'localhost';
   ```
3. Copy the sample connection file and put your own database details in it. `conn.php` is in `.gitignore`, so it is never committed.
   ```bash
   cp result/config/conn-sample.php result/config/conn.php
   ```
4. Start PHP's built-in server from the repo root.
   ```bash
   php -S 127.0.0.1:8000
   ```
5. Open `http://127.0.0.1:8000/result/config/install.php` once. It creates the `takmil_1442` table.
6. Import the result data. The original workflow was: export the result sheet from Google Sheets as CSV, then import it into `takmil_1442` with phpMyAdmin. Column names must match the table (see `docs/architecture.md`).
7. Open `http://127.0.0.1:8000/` and search by roll number or madrasah code.

Without `result/config/conn.php` the home page still loads, but the result pages fail with a fatal error.

## Deploy (shared hosting)

Upload the whole folder to the web root, create `result/config/conn.php` on the server, run `install.php` once, import the CSV, then delete or block `install.php`.
The repo root is the web root, so `docs/`, `skills/` and the Markdown files are public too unless you block them.

## Known problems

The code has security problems (SQL injection, unescaped output, public install script, a script loaded from another domain).
They are listed in [docs/project-analysis.md](docs/project-analysis.md). Fix them before running the site on a public server.

## Project docs

- [AGENTS.md](AGENTS.md): rules for AI agents and contributors
- [docs/README.md](docs/README.md): index of all docs

The previous README in this repo was text copied from another project (createPdf). It did not describe this site and was replaced.
