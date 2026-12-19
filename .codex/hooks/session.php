<?php
declare(strict_types=1);
stream_get_contents(STDIN);
echo json_encode(['hookSpecificOutput'=>['hookEventName'=>'SessionStart','additionalContext'=>'Read AGENTS.md. Plain PHP, no database. Use public/ as document root. Keep API keys private. Run php tests/run.php and never claim unexecuted checks passed.']]);
