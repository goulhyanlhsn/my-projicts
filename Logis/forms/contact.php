<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = htmlspecialchars($_POST['name']);
    $email = htmlspecialchars($_POST['email']);
    $subject = htmlspecialchars($_POST['subject']);
    $message = htmlspecialchars($_POST['message']);

    // تفاصيل البريد الإلكتروني
    $to = "example@domain.com"; // قم بتغيير هذا إلى عنوان بريدك الإلكتروني
    $headers = "From: " . $email . "\r\n";
    $headers .= "Reply-To: " . $email . "\r\n";
    $headers .= "Content-Type: text/html; charset=UTF-8\r\n";

    $body = "<h2>رسالة جديدة من نموذج الاتصال</h2>";
    $body .= "<p><strong>الاسم:</strong> $name</p>";
    $body .= "<p><strong>البريد الإلكتروني:</strong> $email</p>";
    $body .= "<p><strong>الموضوع:</strong> $subject</p>";
    $body .= "<p><strong>الرسالة:</strong></p><p>$message</p>";

    if (mail($to, $subject, $body, $headers)) {
        echo "تم إرسال رسالتك بنجاح!";
    } else {
        echo "حدث خطأ أثناء إرسال رسالتك. حاول مرة أخرى.";
    }
}
?>
