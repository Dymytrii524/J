<?php
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

$data = json_decode(file_get_contents(__DIR__ . '/questions.json'), true);
$questions = $data['questions'];

$input = json_decode(file_get_contents('php://input'), true);
$qIndex = isset($input['question_index']) ? (int)$input['question_index'] : -1;
$selected = isset($input['selected']) ? $input['selected'] : [];

if ($qIndex < 0 || $qIndex >= count($questions)) {
    echo json_encode(['error' => 'Invalid question index']);
    exit;
}

$correct = $questions[$qIndex]['correct'];
sort($selected);
sort($correct);

$isCorrect = ($selected === $correct);
echo json_encode(['correct' => $isCorrect, 'correct_answers' => $correct]);
