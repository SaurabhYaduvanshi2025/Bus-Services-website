<?php

header('Content-Type: application/json');

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';

$mail = new PHPMailer(true);

try {
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'saurabh.webtechdev@gmail.com';
    $mail->Password   = 'dvmfznredffpxscb';
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port       = 587;

    $travelFrom = $_POST['travelFrom'];
    $travelTo   = $_POST['travelTo'];
    $travelDate = $_POST['travelDate'];
    $adults     = $_POST['adults'];
    $children   = $_POST['children'];
    $seniors    = $_POST['seniors'];

    $mail->setFrom('saurabh.webtechdev@gmail.com', 'Travel Website');
    $mail->addAddress('saurabh.webtechdev@gmail.com');

    $mail->isHTML(true);
    $mail->Subject = 'New Travel Booking';
    $mail->Body    = "
        <h3>New Booking Details</h3>
        <p><strong>From:</strong> $travelFrom</p>
        <p><strong>To:</strong> $travelTo</p>
        <p><strong>Date:</strong> $travelDate</p>
        <p><strong>Adults:</strong> $adults</p>
        <p><strong>Children:</strong> $children</p>
        <p><strong>Seniors:</strong> $seniors</p>
    ";

    $mail->send();

    echo json_encode(["status" => "success"]);
    exit;

} catch (Exception $e) {

    echo json_encode([
        "status" => "error",
        "message" => $mail->ErrorInfo
    ]);
    exit;
}