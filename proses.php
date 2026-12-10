<?php

session_start();

// Database connection
$host = "localhost";
$dbname = "permohonan_db";
$username = "root";
$password = "";

// Receive form data
$data = [
    "nama" => trim($_POST['nama'] ?? ''),
    "ic" => trim($_POST['ic'] ?? ''),
    "email" => trim($_POST['email'] ?? ''),
    "tarikh" => trim($_POST['tarikh'] ?? ''),
    "sebab" => trim($_POST['sebab'] ?? '')
];

$errors = [];

// Validate Full Name
if ($data['nama'] == "") {

    $errors['nama'] = "Please enter your full name.";

}

// Validate Identity Card Number
if ($data['ic'] == "") {

    $errors['ic'] = "Please enter your identity card number.";

} elseif (!preg_match('/^[0-9]+$/', $data['ic'])) {

    $errors['ic'] = "Identity card number must contain numbers only.";

} elseif (strlen($data['ic']) != 12) {

    $errors['ic'] = "Identity card number must be exactly 12 digits.";

}

// Validate Email
if ($data['email'] == "") {

    $errors['email'] = "Please enter your email address.";

} elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {

    $errors['email'] = "Your email address is incomplete or invalid.";

}

// Validate Application Date
if ($data['tarikh'] == "") {

    $errors['tarikh'] = "Please select an application date.";

} else {

    $date = DateTime::createFromFormat(
        '!Y-m-d',
        $data['tarikh']
    );

    if (!$date || $date->format('Y-m-d') !== $data['tarikh']) {

        $errors['tarikh'] = "Please enter a valid date.";

    }

}

// Validate Reason
if ($data['sebab'] == "") {

    $errors['sebab'] = "Please state your reason for application.";

}

// If there are validation errors
if (!empty($errors)) {

    $_SESSION['errors'] = $errors;
    $_SESSION['old'] = $data;

    header("Location: index.php");
    exit();

}

try {

    // Connect to database
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
        ]
    );

    // Check existing record
    $check = $pdo->prepare(
        "SELECT id FROM permohonan WHERE id = 1"
    );

    $check->execute();

    if ($check->fetch()) {

        // UPDATE existing application
        $sql = "UPDATE permohonan SET
                nama = ?,
                ic = ?,
                email = ?,
                tarikh = ?,
                sebab = ?
                WHERE id = 1";

    } else {

        // INSERT first application
        $sql = "INSERT INTO permohonan
                (id, nama, ic, email, tarikh, sebab)
                VALUES (1, ?, ?, ?, ?, ?)";

    }

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        $data['nama'],
        $data['ic'],
        $data['email'],
        $data['tarikh'],
        $data['sebab']
    ]);

    // Save data into SESSION
    $_SESSION['permohonan'] = $data;

    // Save data into COOKIES for 3 minutes
    setcookie(
        'permohonan',
        json_encode($data),
        [
            'expires' => time() + 180,
            'path' => '/',
            'httponly' => true,
            'samesite' => 'Lax'
        ]
    );

    $_SESSION['message'] = "Application successfully saved.";

} catch (PDOException $e) {

    $_SESSION['message'] = "Unable to save application. Please check the database.";

}

// Return to index.php
header("Location: index.php?view=session");
exit();

?>