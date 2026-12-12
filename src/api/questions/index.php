
<?php

error_reporting(E_ALL & ~E_WARNING & ~E_NOTICE);
ini_set('display_errors', '0');


header('Content-Type: application/json; charset=utf-8');

$data = [
    "question_id" => 1,
    "question" => "Đâu là kết quả của phép tính 5 + 3?",
    "options" => [
        "A" => "https://my-php-website-1rxg.onrender.com/images/a.jpg",
        "B" => "https://my-php-website-1rxg.onrender.com/images/b.jpg",
        "C" => "https://my-php-website-1rxg.onrender.com/images/c.jpg",
        "D" => "https://my-php-website-1rxg.onrender.com/images/d.jpg"
    ],
    "answer" => "A",
    "explanation" => "5 + 3 = 8."
];

echo json_encode(
    $data,
    JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT
);
?>
