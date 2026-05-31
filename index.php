<?php
// إجبار السيرفر على استقبال الرسائل
header("HTTP/1.1 200 OK");
$token = "8530161694:AAGV_8ImFRuaourJCFa50ufWwqLgqcihNmI";
$content = file_get_contents("php://input");
// ... باقي الكود الخاص بك
$update = json_decode($content, TRUE);

if(isset($update["message"])) {
    $chatId = $update["message"]["chat"]["id"];
    $text = $update["message"]["text"];

    if($text == "/start") {
        $response = "أهلاً بك يا بطل في بوت مختار للبرمجة والتعليم!";
    } else {
        $response = "لقد أرسلت لي: " . $text;
    }

    file_get_contents($website . "/sendMessage?chat_id=" . $chatId . "&text=" . urlencode($response));
    exit; // نخرج هنا حتى لا يظهر كود الموقع للزائر من تليجرام
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>موقع مختار للبرمجة</title>
</head>
<body>
    <h1>أهلاً بك في موقع مختار للبرمجة والتعليم</h1>
    <p>البوت يعمل الآن بنجاح على هذا الموقع.</p>
</body>
</html>