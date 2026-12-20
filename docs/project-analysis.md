# Project analysis

Analysed on 2026-12-20 (Asia/Dhaka). Docs only; no app code was changed.

## Summary

`results_alhaiatululya.com` is a small result-lookup website for **Al-Haiatul Ulya Lil-Jamiatil Qawmia Bangladesh**, the board for Qawmi madrasahs.
It publishes one exam: **Dawrah-e-Hadith (Takmil), 1442 Hijri / 1427 Bangla / 2021**.

- Individual result: a student enters a roll number and gets a result card with marks per book, total, division and qirat marks. The card can be printed or saved as an A4 PDF in the browser.
- Madrasah-wise result: a madrasah code gives a table of every student of that madrasah and a count.
- A side-menu link goes to a Google Form for reporting problems.
- All interface text is Bengali. Division codes in the data (`Star`, `1st`, `2nd`, `3rd`, other) are shown as মুমতায, জায়্যিদ জিদ্দান, জায়্যিদ, মাকবূল, রাসিব.

## History (from git)

- 28 commits, 15 July 2021 to 6 January 2022, all by Al Mamun (asifulmamun). Three commits on 17 July 2021 were made through the GitHub web editor.
- 15 to 16 July 2021: first version, fonts, download button, table and field names.
- 17 July 2021: home page, notice area, `madrasha.php` (madrasah-wise result).
- 18 July 2021: responsive home page, "version 2.0.0" and "version 3 update madrasha wari", roll shown on the card, test page `check.php` removed.
- 7 September 2021: Bengali (ANSI font) display change for names.
- 3 December 2021: `set_charset("utf8")` added to the sample connection file.
- 6 January 2022: last commit (message "none", no file changes).
- No branches other than `master`, no tags.

## Stack

- PHP without a framework, `mysqli` object API.
- MySQL / MariaDB, one table `takmil_1442`.
- HTML written inline in the PHP files (mostly minified onto one line).
- Sass sources committed with compiled, minified CSS and source maps.
- html2pdf.js bundle (vendored, about 960 KB) for client-side PDF.
- Fonts: Hind Siliguri from Google Fonts; AdorNiorrit V2 Light (used) and SutonnyMJ (only in commented-out CSS) shipped as files.

## Run check

- All PHP files pass `php -l` on PHP 8.3.
- With `php -S`, the home page and both forms load (HTTP 200).
- The result pages need `result/config/conn.php` and a database. Without it they stop with a fatal error (expected; the file is not in git).

## Secrets and personal data

- `result/config/conn.php` is in `.gitignore` and was never committed in any commit.
- `result/config/conn-sample.php` contains a host, a user name and a short password value in plain text. It looks like a local sample, but treat it as a password: if it was ever used on a real server, change it there.
- `result/config/db.sql` names a database `alhasmtq_results1442`, which looks like a real cPanel database name. It differs from the sample file's `takmil2021`.
- No student data (CSV or SQL inserts) is in the repo or its history.
- The developer's phone number and email are in HTML comments of every page, in `install.php` messages and in `developer/about.md`. They are public.

## Problems found

Recorded only. Nothing here was fixed.

### Security

1. **SQL injection.** `$_GET['roll']` (result/config/config.php `result_data`) and `$_GET['madrasah_code']` (result/madrasha.php, both the main query and `total_count`) go straight into SQL with no quotes and no escaping.
2. **Reflected XSS.** `result/madrasha.php` prints `$madrasah_code` from the URL without escaping. Database values are also printed without `htmlspecialchars`.
3. **Public install script.** `result/config/install.php` can be opened by anyone and runs `CREATE TABLE IF NOT EXISTS`. Its error message shows the raw MySQL error.
4. **Public config folder.** `result/config/db.sql` and `conn-sample.php` are served as files (there is no `.htaccess` blocking the folder).
5. **Remote script on every page.** All pages load `https://asifulmamun.info/data/access/route_alhaiatululya.com.js`. Whoever controls that domain controls these pages. If the domain is lost, someone else could serve any script here.
6. **Error output.** `die("Connection failed: ...")` shows connection errors to visitors.

### Correctness and quality

7. Roll and madrasah code are compared to `varchar` columns without quotes, so MySQL compares them as numbers. This is why the madrasah form asks users to drop leading zeros. It also means codes like `0003` and `3` match the same rows.
8. `result_data()` runs a full `SELECT *` for every field it prints: about 16 identical queries per result card.
9. `index.php` reads `$_GET['result']` without `isset`, which gives a warning on PHP 8 when the parameter is missing.
10. `result/madrasha.php` has a header cell opened with `<th>` and closed with `</td>`, and defines a function in the middle of the HTML.
11. Exam name, year and table name (`takmil_1442`) are hard-coded in `config.php` and the SQL. A new exam means code changes.
12. Charset is `utf8` (3-byte), not `utf8mb4`.
13. `developer/route.js` contains `aleart('Hello')` (typo; would throw if loaded) and is not used. `js/route.js` is empty.
14. Empty placeholder divs (`#route`, `#route2` to `#route6`, `#notice`) are filled only by the remote script.
15. Two separate Sass trees (`sass/` and `result/sass/`) duplicate the same globals.
16. `developer/about.md` has typos in links (`githube.com/asifullmamun`, "Linkeding").
17. Font licensing: SutonnyMJ and AdorNiorrit are Bijoy/ANSI fonts; check their licence before shipping them in a public repo.
18. The old `README.md` was copied from another project (createPdf) and did not describe this site. Replaced in this change.

## Fixes (2026-12-20)

- 1: roll and madrasah code are kept to digits and looked up with prepared statements.
- 2: every database value and the madrasah code are escaped with `htmlspecialchars` (helper `e()`); the PDF file name is built with `json_encode`.
- 3: `result/config/install.php` runs from the command line only (`php result/config/install.php`).
- 4: `result/config/.htaccess` blocks web access to the folder (Apache 2.4). On nginx, add a matching `location` rule.
- 5: the remote script from asifulmamun.info is removed from every page. The empty `#notice` and `#route*` divs are left in place.
- 6: connection errors go to the PHP error log; visitors see a short Bengali message. The sample password in `conn-sample.php` is replaced with placeholders.
- 7: lookups use `CAST(... AS UNSIGNED)`, so codes with or without leading zeros both work. The "drop the zeros" note on the madrasah form is removed.
- 8: one query per result page instead of about 16.
- 9: `index.php` checks `isset($_GET['result'])`.
- 10: `<th>` closing tag fixed; the count function is gone (uses the fetched rows).
- 12: `install.php` and `db.sql` use `utf8mb4`; the connection sets `utf8mb4`.
- 13, 16: `alert` typo fixed in `developer/route.js`; GitHub and LinkedIn typos fixed in `developer/about.md`.

Not changed: 11 (exam name and table hard-coded), 14, 15, 17 (font licence).
