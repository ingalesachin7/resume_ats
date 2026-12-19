<?php
declare(strict_types=1);
$input = json_decode(stream_get_contents(STDIN), true) ?: [];
$root = dirname(__DIR__, 2);
$files = [];
foreach (['src','public','tests','.codex/hooks'] as $dir) {
    foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root.'/'.$dir, FilesystemIterator::SKIP_DOTS)) as $file) {
        if ($file->isFile() && $file->getExtension() === 'php') $files[] = $file->getPathname();
    }
}
$files[] = $root.'/config.example.php';
$errors = [];
foreach ($files as $file) {
    exec(escapeshellarg(PHP_BINARY).' -l '.escapeshellarg($file).' 2>&1', $output, $status);
    if ($status !== 0) $errors[] = 'Syntax check failed: '.basename($file);
    $output = [];
}
exec(escapeshellarg(PHP_BINARY).' '.escapeshellarg($root.'/tests/run.php').' 2>&1', $output, $status);
if ($status !== 0) $errors[] = 'Offline tests failed. Run php tests/run.php';
if ($errors && empty($input['stop_hook_active'])) {
    echo json_encode(['decision'=>'block','reason'=>implode('; ', $errors).'. Fix the failures or report an actual blocker.']);
} else {
    echo json_encode(['systemMessage'=>$errors ? implode('; ', $errors) : 'PHP syntax and offline tests passed. Live AI was not tested.']);
}
