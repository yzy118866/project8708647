
<?php
// === НАСТРОЙКИ ===
$bot_token = "";
$chat_id = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = strip_tags(trim($_POST["name"]));
    $email = filter_var(trim($_POST["email"]), FILTER_SANITIZE_EMAIL);
    $message = trim($_POST["message"]);

    if (empty($name) || !filter_var($email, FILTER_VALIDATE_EMAIL) || empty($message)) {
        http_response_code(400);
        echo "Пожалуйста, заполните все поля корректно.";
        exit;
    }

    $text = "📬 Новое сообщение с формы:

";
    $text .= "👤 Имя: $name
";
    $text .= "📧 Email: $email
";
    $text .= "💬 Сообщение:
$message";

    $send_url = "https://api.telegram.org/bot$bot_token/sendMessage";

    $response = file_get_contents($send_url . "?chat_id=$chat_id&text=" . urlencode($text));

    if ($response) {
        http_response_code(200);
        echo "Спасибо! Ваше сообщение отправлено.";
    } else {
        http_response_code(500);
        echo "Ошибка отправки.";
    }
} else {
    http_response_code(403);
    echo "Ошибка запроса.";
}
?>
