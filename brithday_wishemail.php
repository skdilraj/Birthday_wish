<?php

// Import PHPMailer classes
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Required files
require 'phpmailer/src/Exception.php';
require 'phpmailer/src/PHPMailer.php';
require 'phpmailer/src/SMTP.php';

include 'connect.php';
date_default_timezone_set('Asia/Kolkata');

// Create PHPMailer instance
$mail = new PHPMailer(true);

// SMTP settings
$mail->isSMTP();
$mail->Host       = 'smtp.gmail.com';
$mail->SMTPAuth   = true;
$mail->Username   = 'anud7067@gmail.com'; // Your email
$mail->Password   = 'nbwu iiir aiif besx'; // App password
$mail->SMTPSecure = 'ssl';
$mail->Port       = 465;

$today_date = date('d-m');
$wish = "Happy Birthday, my dear friend! On your special day, may the sun shine brightly on your path, may laughter fill the air, and may every moment be etched with happiness. Here's to celebrating you and all the wonderful memories we've shared. May this year bring you abundant blessings, love, and success. Cheers to you and the adventures that await! Have a fantastic birthday!";

// Fetch all users
$sql = "SELECT * FROM `details`";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $specific_date = date('d-m', strtotime($row['dob']));
        $message = 'Your friend ' . $row['name'] . ' has a birthday today. Wish them!';

        if ($today_date == $specific_date) {
            // Send email
            $email = $row['email'];
            $mail->setFrom('anud7067@gmail.com', 'Dilraj');
            $mail->addAddress($email);
            $mail->isHTML(true);
            $mail->Subject = 'Good morning Dear ' . $row['name'];
            $mail->Body    = $wish;
            $mail->send();
            echo '✅ Successfully wished ' . $row['name'] . '<br>';
            $mail->ClearAddresses();

            // Send SMS via Fast2SMS
            $apiKey = "V0caU2D4kJmKjl1QCoFPZqMHT9yfdvAYu8Li7nI6E3wtr5RWbeHjTutzlNQ7Cxaf5FZyUr1V4BXD2Gpo";
            $adminMobile = "9907617407"; // Admin's phone number

            $fields = array(
                "sender_id" => "FSTSMS",
                "message" => "Hi Admin, " . $message,
                "language" => "english",
                "route" => "p", // 't' for transactional
                "numbers" => $adminMobile
            );

            $curl = curl_init();

            curl_setopt_array($curl, array(
                CURLOPT_URL => "https://www.fast2sms.com/dev/bulkV2",
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => "",
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_TIMEOUT => 30,
                CURLOPT_SSL_VERIFYHOST => 0,
                CURLOPT_SSL_VERIFYPEER => 0,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => "POST",
                CURLOPT_POSTFIELDS => json_encode($fields),
                CURLOPT_HTTPHEADER => array(
                    "authorization: $apiKey",
                    "accept: */*",
                    "cache-control: no-cache",
                    "content-type: application/json"
                ),
            ));

            $response = curl_exec($curl);
            $err = curl_error($curl);

            curl_close($curl);

            if ($err) {
                echo "❌ SMS Error: " . $err . "<br>";
            } else {
                echo "📱 SMS sent to admin<br>";
            }
        }
    }
}

?>
