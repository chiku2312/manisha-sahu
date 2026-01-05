<?php
$payload = file_get_contents("php://input");

file_put_contents(
    __DIR__ . "/webhook.log",
    date('c') . " " . $payload . PHP_EOL,
    FILE_APPEND
);

http_response_code(200);
echo "OK";
