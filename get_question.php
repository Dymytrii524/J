<?php
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');

$data = json_decode(file_get_contents(__DIR__ . '/questions.json'), true);
$questions = $data['questions'];
$n = isset($_GET['n']) ? (int)$_GET['n'] : 0;

if ($n >= count($questions)) {
    echo json_encode(['done' => true, 'total' => count($questions)]);
    exit;
}

$q = $questions[$n];
unset($q['correct']);
$q['total'] = count($questions);
echo json_encode($q, JSON_UNESCAPED_UNICODE);
