<?php
declare(strict_types=1);
require dirname(__DIR__).'/src/Analyzer.php';
header('Cache-Control: no-store');
header("Content-Security-Policy: default-src 'self'; style-src 'self'; form-action 'self'; frame-ancestors 'none'; base-uri 'none'");
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: no-referrer');
$configPath = dirname(__DIR__).'/config.local.php';
$config = is_file($configPath) ? require $configPath : [];
$key = getenv('GEMINI_API_KEY') ?: ($config['api_key'] ?? '');
$model = getenv('GEMINI_MODEL') ?: ($config['model'] ?? 'gpt-5-mini');
$resume = is_string($_POST['resume'] ?? null) ? trim($_POST['resume']) : '';
$job = is_string($_POST['job'] ?? null) ? trim($_POST['job']) : '';
$result = null; $error = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        if (($_POST['consent'] ?? '') !== 'yes') throw new InvalidArgumentException('Confirm that you agree to send the text to Gemini.');
        $file = $_FILES['resume_file'] ?? null;
        if ($file && ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
            if ($resume !== '') throw new InvalidArgumentException('Paste your resume or upload a TXT file, not both.');
            if (($file['error'] ?? null) !== UPLOAD_ERR_OK || !is_uploaded_file($file['tmp_name'] ?? '') || !is_scalar($file['size'] ?? null) || $file['size'] > 30000 || strtolower(pathinfo($file['name'] ?? '', PATHINFO_EXTENSION)) !== 'txt') throw new InvalidArgumentException('Upload a valid UTF-8 TXT file up to 30 KB.');
            $text = file_get_contents($file['tmp_name'], false, null, 0, 30001);
            if ($text === false) throw new InvalidArgumentException('Could not read your upload.');
            $resume = trim($text);
        }
        $result = analyzeResume($resume, $job, (string)$key, (string)$model);
    } catch (InvalidArgumentException|RuntimeException $ex) { $error = $ex->getMessage(); }
    catch (Throwable $ex) { $error = 'Analysis could not be completed. Check your PHP and API configuration.'; }
}
?><!doctype html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>ResumeRank AI – ATS Resume Checker</title><link rel="stylesheet" href="style.css"></head><body>
<header><div class="wrap nav"><a class="brand" href="./"><span class="brandmark">R</span> ResumeRank <span class="accent">AI</span></a><span class="local">Local workspace</span></div></header>
<main class="wrap"><section class="intro"><p class="eyebrow">RESUME REVIEW</p><h1>Make your resume match the role.</h1><p>Compare your resume against a job description and get a tailored review with AI-powered suggestions.</p></section>
<?php if ($error): ?><div class="alert" role="alert"><?= e($error) ?></div><?php endif; ?>
<form method="post" enctype="multipart/form-data" class="panel"><div class="formgrid"><section><label for="resume">Your resume</label><p class="hint">Paste your resume or upload a UTF-8 TXT file.</p><textarea id="resume" name="resume" maxlength="30000" placeholder="Experience, skills, education..."><?= e($resume) ?></textarea><label class="filelabel" for="resume_file">Or upload TXT <span>(max 30 KB)</span></label><input type="file" id="resume_file" name="resume_file" accept=".txt,text/plain"></section><section><label for="job">Target job description</label><p class="hint">Include responsibilities and required qualifications.</p><textarea id="job" name="job" maxlength="15000" required placeholder="Paste the full job description here..."><?= e($job) ?></textarea></section></div><div class="actions"><label class="consent"><input type="checkbox" name="consent" value="yes" required> I agree to send these texts to Gemini for analysis. Remove personal details first.</label><button type="submit">Analyze resume →</button></div><p class="hint foot">No database or resume history. API usage may incur charges; provider data policies apply.</p></form>
<?php if ($result): ?><section class="results" aria-label="Analysis results"><div class="panel overview"><div><p class="eyebrow">ESTIMATED MATCH</p><div class="score"><?= $result['score'] ?><span>/100</span></div><p class="hint">AI-assisted estimate, not an actual ATS decision.</p></div><div><h2>Resume assessment</h2><p><?= e($result['summary']) ?></p></div></div><div class="panel"><h2>Score breakdown</h2><?php foreach (['skills'=>'Skills match','experience'=>'Experience relevance','keywords'=>'Keyword match','completeness'=>'Content completeness'] as $code=>$label): ?><div class="metric"><span><?= e($label) ?></span><strong><?= $result['scores'][$code] ?>%</strong><progress max="100" value="<?= $result['scores'][$code] ?>"><?= $result['scores'][$code] ?>%</progress></div><?php endforeach; ?></div><div class="resultgrid"><?php foreach (['matched_keywords'=>'Matched keywords','missing_keywords'=>'Missing keywords','strengths'=>'Your strengths','recommendations'=>'What to improve'] as $code=>$label): ?><div class="panel"><h2><?= e($label) ?></h2><?php if (!$result[$code]): ?><p class="hint">No items identified.</p><?php else: ?><ul class="<?= str_contains($code,'keywords') ? 'tags' : 'items' ?>"><?php foreach ($result[$code] as $item): ?><li><?= e($item) ?></li><?php endforeach; ?></ul><?php endif; ?></div><?php endforeach; ?></div><p class="hint">Review AI suggestions carefully. Add missing skills or achievements only if accurate.</p></section><?php endif; ?></main><footer class="wrap">ResumeRank AI · PHP + Gemini</footer></body></html>