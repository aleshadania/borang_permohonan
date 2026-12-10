
<?php
session_start();

// Get form input
$nama_penuh = trim($_POST['nama_penuh'] ?? '');
$no_ic = trim($_POST['no_ic'] ?? '');
$email = trim($_POST['email'] ?? '');
$no_telefon = trim($_POST['no_telefon'] ?? '');
$tujuan = trim($_POST['tujuan'] ?? '');

// Store input in an array
$data = [
    'nama_penuh' => $nama_penuh,
    'no_ic' => $no_ic,
    'email' => $email,
    'no_telefon' => $no_telefon,
    'tujuan' => $tujuan
];

// Validation
$errors = [];

if (empty($nama_penuh)) {
    $errors[] = "Nama penuh diperlukan.";
}

if (empty($no_ic)) {
    $errors[] = "No. IC diperlukan.";
}

if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Email tidak sah.";
}

if (empty($no_telefon)) {
    $errors[] = "No. telefon diperlukan.";
}

if (empty($tujuan)) {
    $errors[] = "Tujuan permohonan diperlukan.";
}

// If validation fails
if (!empty($errors)) {

    $_SESSION['old_input'] = $data;
    $_SESSION['errors'] = $errors;

    header("Location: index.php");
    exit;
}

// Save into SESSION
$_SESSION['permohonan'] = $data;

// Save into COOKIES
setcookie(
    'permohonan',
    json_encode($data),
    time() + (86400 * 7),
    '/'
);

// Save into MYSQL
$conn = new mysqli(
    "localhost",
    "root",
    "",
    "sistem_permohonan"
);

if ($conn->connect_error) {

    $_SESSION['old_input'] = $data;
    $_SESSION['errors'] = ["Database connection failed."];

    header("Location: index.php");
    exit;
}

$sql = "INSERT INTO permohonan
        (id, nama_penuh, no_ic, email, no_telefon, tujuan)
        VALUES (1, ?, ?, ?, ?, ?)
        ON DUPLICATE KEY UPDATE
        nama_penuh = VALUES(nama_penuh),
        no_ic = VALUES(no_ic),
        email = VALUES(email),
        no_telefon = VALUES(no_telefon),
        tujuan = VALUES(tujuan)";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    $_SESSION['old_input'] = $data;
    $_SESSION['errors'] = ["Unable to prepare database query."];

    $conn->close();
    header("Location: index.php");
    exit;
}

$stmt->bind_param(
    "sssss",
    $nama_penuh,
    $no_ic,
    $email,
    $no_telefon,
    $tujuan
);

if ($stmt->execute()) {

    // Successful submission
    $_SESSION['success'] = true;

    $stmt->close();
    $conn->close();

    header("Location: index.php");
    exit;

} else {

    $_SESSION['old_input'] = $data;
    $_SESSION['errors'] = ["Failed to save application."];

    $stmt->close();
    $conn->close();

    header("Location: index.php");
    exit;
}
