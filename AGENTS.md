# AGENTS.md

Main instruction file for AI agents and contributors. `CLAUDE.md` only links here.

## What this repo is

A small plain-PHP site that shows the Al-Haiatul Ulya Dawrah-e-Hadith (Takmil) exam result, 1442 Hijri / 2021.
Search by roll number (`result/index.php`) or by madrasah code (`result/madrasha.php`). Data lives in one MySQL table, `takmil_1442`.
Full picture: [docs/project-analysis.md](docs/project-analysis.md), [docs/architecture.md](docs/architecture.md), [docs/structure.md](docs/structure.md).

## Rules

- Never commit `result/config/conn.php` or any real database password. Use `conn-sample.php` with placeholder values.
- Never commit real student data (CSV or SQL dumps with names and marks).
- The repo root is the web root. Anything you add is public on the server unless it is blocked.
- Keep the Bengali text as it is. Names in the data are written for the ANSI (Bijoy) fonts and shown with the `ansi_font` class.
- Edit the `.scss` files, then compile to the `.css` next to them. Root `sass/` builds `css/style.css`; `result/sass/` builds `result/css/style.css`.
- Do not edit `result/js/htmlToPdf.js`; it is a vendored minified library.
- Any SQL that uses user input must use prepared statements. Any value printed into HTML must be escaped with `htmlspecialchars`.

## Run locally

See the "Run it locally" steps in [README.md](README.md). Short version: copy `conn-sample.php` to `conn.php`, `php -S 127.0.0.1:8000`, open `/result/config/install.php` once, import data, open `/`.

## Tasks, plans and logs

- Plans: `docs/plans/`. Tasks: `docs/tasks/index.md` plus one file per task. Logs: `docs/logs/index.md` plus one file per finished task.
- Prepare backend and frontend tasks before starting work.
- Follow [skills/task-log-manage/SKILL.md](skills/task-log-manage/SKILL.md) to start, finish and log a task.
- Do not read log files by default. Open a log only when the logs index or a task points to it.

## Skills

Project skills live in `skills/`. Currently: `task-log-manage`.
