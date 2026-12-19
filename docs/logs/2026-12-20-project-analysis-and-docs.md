# 2026-12-20 Project analysis and docs

> Do not read this log unless a task or the logs index points to it.

## What was done

- Read every file and the full git history (28 commits, 2021-07-15 to 2022-01-06).
- Linted all PHP files on PHP 8.3 (no syntax errors). Ran the site with `php -S`: home page and forms load; result pages need `conn.php` and a database.
- Checked history for committed secrets and student data.
- Added the docs system and replaced the unrelated README.

## Files added or changed

- `README.md` (rewritten), `AGENTS.md`, `CLAUDE.md`
- `skills/task-log-manage/SKILL.md`
- `docs/README.md`, `docs/project-analysis.md`, `docs/architecture.md`, `docs/structure.md`
- `docs/plans/index.md`, `docs/tasks/index.md`, `docs/logs/index.md`, this log

No PHP, CSS, JS or data files were changed.

## Result

The repo now explains what the site is, who built it and when, how to run it, and its problems.

## Open issues

All 18 problems in `docs/project-analysis.md` are still open, including SQL injection, XSS, the public install script and the remote script on every page.
