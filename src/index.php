
<?php

error_reporting(E_ALL & ~E_WARNING & ~E_NOTICE);
ini_set('display_errors', '0');

header('Content-Type: application/json; charset=utf-8');

$data = [
    "question_id" => 1,
    "question" => "Đâu là kết quả của phép tính 5 + 3?",
    "options" => [
        "A" => "https://server.com/images/a.png",
        "B" => "https://server.com/images/b.png",
        "C" => "https://server.com/images/c.png",
        "D" => "https://server.com/images/d.png"
    ],
    "answer" => "A",
    "explanation" => "5 + 3 = 8."
];

echo json_encode(
    $data,
    JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT
);
?>
