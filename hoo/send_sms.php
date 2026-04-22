<?php
require __DIR__ . '/vendor/autoload.php';

use Twilio\Rest\Client;

// إعداد حساب Twilio
$account_sid = 'YOUR_ACCOUNT_SID';
$auth_token = 'YOUR_AUTH_TOKEN';
$twilio_number = 'YOUR_TWILIO_PHONE_NUMBER';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $to = htmlspecialchars($_POST['phoneNumber']);
    $message = htmlspecialchars($_POST['message']);

    try {
        $client = new Client($account_sid, $auth_token);
        $client->messages->create(
            $to,
            [
                'from' => $twilio_number,
                'body' => $message
            ]
        );
        echo "تم إرسال الرسالة بنجاح إلى $to!";
    } catch (Exception $e) {
        echo "خطأ: " . $e->getMessage();
    }
} else {
    echo "طلب غير صحيح.";
}
?>
