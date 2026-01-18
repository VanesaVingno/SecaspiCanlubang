<?php
include '../../../config/connection.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require __DIR__ . '/../../../vendor/autoload.php';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $adoptionId = $_POST['adoptionId'];
    $status = $_POST['status'];

    if (!empty($adoptionId) && !empty($status)) {
        $query = "UPDATE adoption SET status = ? WHERE adoptionId = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("si", $status, $adoptionId);
        $fetch_adopt = "SELECT * FROM adoption where adoptionId = $adoptionId";
        $result = mysqli_query($conn, $fetch_adopt);
        $row = mysqli_fetch_assoc($result);
        $email = $row["emailAddress"];
        $mail = new PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = 'vanesavingno@gmail.com';
            $mail->Password = 'yihhpwximogpptap'; // Gmail App Password
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = 587;

            $mail->setFrom('vanesavingno@gmail.com', 'SECASPI Adoption Status');
            $mail->addAddress($email);
            $mail->isHTML(true);
            $mail->Subject = 'Pet Adoption Application Status - SECASPI';
            if ($status == "Approved") {
                $mail->Body = "<p>Hello <b>{$row['firstName']}</b>,</p>
                            <p>We are pleased to inform you that your <b>pet adoption application</b> with <b>SECASPI</b> has been <b>APPROVED</b>.</p>
               <p>Your application is now confirmed and is currently being processed.</p>
               <p>Please wait for further instructions regarding the adoption schedule and requirements.</p>";
            } else {
                $mail->Body = "<p>Hello <b>{$row['firstName']}</b>,</p>
              <p>We regret to inform you that your <b>pet adoption application</b> with <b>SECASPI</b> has been <b>DISAPPROVED</b>.</p>
               <p>You may correct the issue and submit a new application, or contact our office for further clarification.</p>";
            }

            $mail->send();
        } catch (Exception $e) {
            $errors[] = "Mailer Error: " . $mail->ErrorInfo;
        }
        if ($stmt->execute()) {
            echo "success";
        } else {
            echo "error: " . $stmt->error;
        }
        $stmt->close();
    } else {
        echo "error: Missing parameters";
    }
}
