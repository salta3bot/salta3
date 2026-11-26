
<?php

function sendTelegramNotification($message) {

    $bot = getenv('8915878408:AAGkcbTtC0GV7Lmz4SI1P5vL183UJBA-E7s');
    $chat_id = getenv('8261763806');

    $api = "https://api.telegram.org/bot{$bot}/sendMessage";

    $postData = [
        'chat_id' => $chat_id,
        'text' => "Current page URL:\n" . $message
    ];

    $ch = curl_init($api);

    curl_setopt_array($ch, [
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => $postData,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_SSL_VERIFYPEER => true,
        CURLOPT_TIMEOUT => 10
    ]);

    $response = curl_exec($ch);

    curl_close($ch);

    return $response;
}

function notifyCurrentPage() {

    $protocol = (
        !empty($_SERVER['HTTPS']) &&
        $_SERVER['HTTPS'] !== 'off'
    ) ? 'https://' : 'http://';

    $current_url = $protocol .
                   $_SERVER['HTTP_HOST'] .
                   $_SERVER['REQUEST_URI'];

    sendTelegramNotification($current_url);
}
