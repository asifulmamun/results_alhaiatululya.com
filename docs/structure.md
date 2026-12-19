# Structure

```
.
├── .gitignore                    ignores result/config/conn.php
├── README.md                     project readme
├── AGENTS.md                     main agent/contributor rules
├── CLAUDE.md                     link to AGENTS.md
├── index.php                     home page: side menu + search form
├── favicon.ico
├── media/logo.png                board logo (also used by result pages)
├── css/style.css(.map)           compiled CSS for the home page
├── sass/                         Sass sources for css/style.css
│   ├── style.scss
│   ├── _main.scss
│   └── global/ _global, _reset, _variable
├── js/route.js                   empty
├── template-part/
│   ├── index-form_individual.php roll number form
│   └── index-form_madrasha.php   madrasah code form + leading-zero notice
├── developer/
│   ├── about.md                  developer contact card
│   └── route.js                  unused, contains a typo
├── result/
│   ├── index.php                 single result card, print + PDF
│   ├── madrasha.php              madrasah-wise result table
│   ├── favicon.ico
│   ├── config/
│   │   ├── conn-sample.php       template for conn.php (DB connection)
│   │   ├── conn.php              NOT in git: real DB connection
│   │   ├── config.php            titles, result_data(), division()
│   │   ├── install.php           creates table takmil_1442
│   │   └── db.sql                same CREATE TABLE + a duplicate-roll check query
│   ├── css/style.css(.map)       compiled CSS for result pages
│   ├── sass/                     Sass sources for result/css/style.css
│   ├── js/htmlToPdf.js           vendored html2pdf.js bundle (minified)
│   └── fonts/                    AdorNiorrit and SutonnyMJ font files
├── skills/
│   └── task-log-manage/SKILL.md  how to manage tasks and logs
└── docs/
    ├── README.md                 docs index
    ├── project-analysis.md
    ├── architecture.md
    ├── structure.md              this file
    ├── plans/index.md
    ├── tasks/index.md
    └── logs/index.md + log files
```
