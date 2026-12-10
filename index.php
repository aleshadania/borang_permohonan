<?php
session_start();

$host = "localhost";
$dbname = "permohonan_db";
$username = "root";
$password = "";

$data = [
    "nama" => "",
    "ic" => "",
    "email" => "",
    "tarikh" => "",
    "sebab" => ""
];

$errors = [];
$message = "";

$view = $_GET['view'] ?? 'session';

// Display messages
if (isset($_SESSION['message'])) {
    $message = $_SESSION['message'];
    unset($_SESSION['message']);
}

// Display validation errors and previous input
if (isset($_SESSION['errors'])) {

    $errors = $_SESSION['errors'];
    $data = $_SESSION['old'];

    unset($_SESSION['errors']);
    unset($_SESSION['old']);

} else {

    try {

        // SESSION
        if ($view == "session") {

            if (isset($_SESSION['permohonan'])) {
                $data = $_SESSION['permohonan'];
            }

        }

        // COOKIES
        elseif ($view == "cookies") {

            if (isset($_COOKIE['permohonan'])) {

                $cookieData = json_decode(
                    $_COOKIE['permohonan'], true
                );

                if (is_array($cookieData)) {
                    $data = array_merge($data, $cookieData);
                }
            }

        }

        // MYSQL
        elseif ($view == "mysql") {

            $pdo = new PDO(
                "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
                $username,
                $password
            );

            $stmt = $pdo->query(
                "SELECT * FROM permohonan WHERE id = 1"
            );

            $result = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($result) {
                $data = array_merge($data, $result);
            }

        }

    } catch (PDOException $e) {

        $message = "Unable to connect to the database.";

    }
}

// Secure output
function clean($value) {
    return htmlspecialchars(
        (string)$value,
        ENT_QUOTES,
        'UTF-8'
    );
}

require 'borang.view.php';