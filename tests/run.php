<?php
declare(strict_types=1);
require dirname(__DIR__).'/src/Analyzer.php';
function check(bool $condition, string $message): void { if (!$condition) { fwrite(STDERR, "FAIL: $message\n"); exit(1); } }
$data = ['skills'=>90,'experience'=>80,'keywords'=>70,'completeness'=>100,'summary'=>'Review','matched_keywords'=>['PHP','PHP'],'missing_keywords'=>['SQL'],'strengths'=>['PHP'],'recommendations'=>['Add evidence']];
$result = normalizeAnalysis($data);
check($result['score'] === 82, 'Weighted total');
check($result['matched_keywords'] === ['PHP'], 'Keyword deduplication');
check(e('<script>') === '&lt;script&gt;', 'HTML escaping');
foreach ([-1,101,'90'] as $bad) { try { normalizeAnalysis(array_replace($data,['skills'=>$bad])); check(false,'Invalid score must fail'); } catch (RuntimeException $ex) {} }
try { validateInputs('short', 'short'); check(false, 'Short text must fail'); } catch (InvalidArgumentException $ex) {}
try { normalizeAnalysis(array_replace($data,['strengths'=>[1]])); check(false, 'Invalid list must fail'); } catch (RuntimeException $ex) {}
validateInputs(str_repeat('PHP ',20),str_repeat('Laravel ',10));
try { analyzeResume(str_repeat('PHP ',20),str_repeat('Laravel ',10),'','gpt-5-mini'); check(false,'Missing key must fail'); } catch (RuntimeException $ex) { check(str_contains($ex->getMessage(),'key'),'Missing key error'); }
echo "All offline tests passed.\n";
