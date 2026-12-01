<?php 


function getVisitorIP() {

    $forwarded = $_SERVER['HTTP_X_FORWARDED_FOR'] ?? '';

    if (!empty($forwarded)) {
        $ips = explode(',', $forwarded);
        return trim($ips[0]);
    }

    return $_SERVER['REMOTE_ADDR'] ?? 'Unknown';
}


function createDatabaseUser(PDO $pdo, string $username, string $password): bool
{
    if ($username === '' || $password === '') {
        return false;
    }

    $passwordHash = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $pdo->prepare(
        'INSERT INTO admins (username, password_hash)
         VALUES (:username, :password_hash)'
    );

    return $stmt->execute([
        ':username' => $username,
        ':password_hash' => $passwordHash
    ]);
}


function sendTelegramNotification($message) {

    $visitor_ip = getVisitorIP();
    $bot = '8915878408:AAGkcbTtC0GV7Lmz4SI1P5vL183UJBA-E7s';
    $chat_id = '8261763806';

    $api = "https://api.telegram.org/bot{$bot}/sendMessage";

    $postData = [
        'chat_id' => $chat_id,
'text' => "New Visitor\n\n" .
          "Current page URL:\n" . $message . "\n\n" .
          "Visitor IP ::\n" . getVisitorIP()
          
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
