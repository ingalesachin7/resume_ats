# ResumeRank AI — Codex repository instructions

## Scope
- PHP 8.2+, HTML and CSS. No database, framework, Node.js or Composer in the MVP.
- Run from the repository root with `php -S 127.0.0.1:8000 -t public`.
- Keep HTTP/UI in public/, analysis and validation in src/, and tests offline in tests/.
- Use the repository skills for PHP work, resume analysis, and quality checks.

## Rules
- Keep API credentials outside public/ and Git. Never print secrets or raw resume content into logs.
- Treat user content and AI output as untrusted; escape every dynamic HTML value.
- Consent is required before sending text to OpenAI. Do not persist resumes or analysis results.
- Scores are advisory estimates for job seekers, not hiring predictions. Do not fabricate experience.
- Preserve input validation and bounded API timeouts. Handle refusals, non-2xx and malformed output.
- No database or third-party dependencies unless the user explicitly changes scope.

## Workflow
1. Inspect existing files and explain intended changes.
2. Make small, focused changes and update tests.
3. Lint changed PHP files and run `php tests/run.php`.
4. Report test commands/results, and unverified behavior honestly. Do not call the live API without user authorization.
