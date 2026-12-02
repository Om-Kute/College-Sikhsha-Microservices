<?php

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['message' => 'Method not allowed']);
    exit;
}

$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

if ($path !== '/predict') {
    http_response_code(404);
    echo json_encode(['message' => 'Endpoint not found']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);

if (!is_array($data)) {
    http_response_code(400);
    echo json_encode(['message' => 'Invalid JSON request']);
    exit;
}

$required = ['board', 'jee'];

foreach ($required as $field) {
    if (!isset($data[$field]) || $data[$field] === '' || !is_numeric($data[$field])) {
        http_response_code(400);
        echo json_encode(['message' => "Valid $field score is required"]);
        exit;
    }
}

$board = (float)$data['board'];
$jee = (float)$data['jee'];

$bits = isset($data['bits']) && $data['bits'] !== '' && is_numeric($data['bits'])
    ? (float)$data['bits'] : 0;

$srm = isset($data['srm']) && $data['srm'] !== '' && is_numeric($data['srm'])
    ? (float)$data['srm'] : 0;

$vit = isset($data['vit']) && $data['vit'] !== '' && is_numeric($data['vit'])
    ? (float)$data['vit'] : 0;

if ($board < 0 || $board > 100 || $jee < 0 ||
    $bits < 0 || $srm < 0 || $vit < 0) {
    http_response_code(400);
    echo json_encode(['message' => 'Scores must be non-negative and board percentage must not exceed 100']);
    exit;
}

$eligible = [];
$average = null;

if ($board < 60) {
    $message = "Colleges won't accept your application";
} else {
    $average = (($board * 60) + (($jee * 100 / 360) * 40)) / 100;

    if ($average > 87) {
        $eligible[] = 'Indian Institute of Technology';
    } elseif ($average > 60) {
        $eligible[] = 'National Institute of Technology';
    }

    if ($bits > 280) {
        $eligible[] = 'Birla Institute of Technology and Science';
    }

    if ($srm > 140) {
        $eligible[] = 'Sri Ramaswamy Memorial';
    }

    if ($vit > 80) {
        $eligible[] = 'Vellore Institute of Technology';
    }

    $message = empty($eligible)
        ? 'No colleges matched the existing prediction criteria'
        : 'Prediction completed successfully';
}

echo json_encode([
    'message' => $message,
    'average' => $average,
    'eligible_colleges' => $eligible
]);
