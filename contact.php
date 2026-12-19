<?php
    /*
    فیلدهای فرم تماس:
    name, email, message
    */
    header('Content-Type: text/plain; charset=utf-8');

    // فقط درخواست‌های POST پردازش می‌شوند.
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // دریافت و پاک‌سازی فیلدهای فرم
        $name = isset($_POST["name"]) ? strip_tags(trim($_POST["name"])) : "";
        $name = str_replace(array("\r", "\n"), array(" ", " "), $name);
        $email = isset($_POST["email"]) ? filter_var(trim($_POST["email"]), FILTER_SANITIZE_EMAIL) : "";
        $message = isset($_POST["message"]) ? trim($_POST["message"]) : "";

        // اعتبارسنجی ورودی‌ها
        if (empty($name) || empty($message) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            http_response_code(400);
            echo "لطفاً تمام فیلدها را به درستی تکمیل کرده و یک ایمیل معتبر وارد کنید.";
            exit;
        }

        // آدرس ایمیل گیرنده را به ایمیل خودتان تغییر دهید
        $recipient = "info@digiazimi.ir";

        // موضوع ایمیل
        $subject = "پیام جدید از فرم تماس وب‌سایت از طرف $name";

        // متن ایمیل
        $email_content = "نام و نام خانوادگی: $name\n";
        $email_content .= "ایمیل: $email\n\n";
        $email_content .= "متن پیام:\n$message\n";

        // هدرهای ایمیل با پشتیبانی از UTF-8
        $email_headers = "MIME-Version: 1.0\r\n";
        $email_headers .= "Content-Type: text/plain; charset=UTF-8\r\n";
        $email_headers .= "From: $name <$email>\r\n";
        $email_headers .= "Reply-To: $email\r\n";

        // ارسال ایمیل
        if (mail($recipient, $subject, $email_content, $email_headers)) {
            http_response_code(200);
            echo "سپاسگزاریم! پیام شما با موفقیت ارسال شد.";
        } else {
            http_response_code(500);
            echo "متأسفانه خطایی در ارسال پیام رخ داد. لطفاً دوباره تلاش کنید.";
        }

    } else {
        http_response_code(403);
        echo "مشکلی در ارسال فرم وجود دارد، لطفاً مجدداً تلاش کنید.";
    }
?>
