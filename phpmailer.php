<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';

if (isset($_POST['submit'])) 
{
    $nama_penerima = $_POST['nama'];
    $email_penerima = $_POST['email'];
    $pesan = $_POST['pesan'];

    $mailer = new PHPMailer(true);

    try 
    {
        $mailer->isSMTP();
        $mailer->Host = 'smtp.gmail.com';
        $mailer->SMTPAuth = true;
        $mailer->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mailer->Port = 587;
        $mailer->Username = 'MASUKKAN_EMAIL_ANDA_DISINI';
        $mailer->Password = 'MASUKKAN_PASSWORD_ANDA_DISINI';
        $mailer->setFrom("MASUKKAN_EMAIL_ANDA_DISINI");
        $mailer->addAddress($email_penerima, $nama_penerima);
        $mailer->isHTML(true);
        $mailer->Subject = 'Konfirmasi Pengiriman';
        $mailer->Body = $pesan;
        $mailer->send();
        echo "<script>alert('Email konfirmasi berhasil dikirim ke $email_penerima!'); window.location.href='index.php';</script>";
    }catch (Exception $e) {
        echo "Email gagal dikirim. Error dari Mailer: {$mailer->ErrorInfo}";
    }
}
?>