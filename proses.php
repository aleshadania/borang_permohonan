
<?php

session_start();

// Pastikan borang dihantar menggunakan POST
if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    header("Location: index.php");
    exit;
}

// Ambil data daripada borang
$data = [
    'nama_penuh' => trim($_POST['nama_penuh'] ?? ''),
    'no_ic' => trim($_POST['no_ic'] ?? ''),
    'email' => trim($_POST['email'] ?? ''),
    'no_telefon' => trim($_POST['no_telefon'] ?? ''),
    'tujuan' => trim($_POST['tujuan'] ?? '')
];

// ARRAY UNTUK ERROR
$errors = [];

// VALIDASI NAMA
if ($data['nama_penuh'] == '') {
    $errors['nama_penuh'] = "Sila isi nama penuh.";
}

// VALIDASI IC
if ($data['no_ic'] == '') {
    $errors['no_ic'] = "Sila isi nombor kad pengenalan.";
}
elseif (!ctype_digit($data['no_ic'])) {
    $errors['no_ic'] = "Nombor kad pengenalan mestilah angka semata-mata.";
}
elseif (strlen($data['no_ic']) != 12) {
    $errors['no_ic'] = "Nombor kad pengenalan mestilah 12 digit.";
}

// VALIDASI EMAIL
if ($data['email'] == '') {
    $errors['email'] = "Sila isi alamat e-mel.";
}
elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
    $errors['email'] = "E-mel anda tidak lengkap atau tidak sah.";
}

// VALIDASI TELEFON
if ($data['no_telefon'] == '') {
    $errors['no_telefon'] = "Sila isi nombor telefon.";
}
elseif (!ctype_digit($data['no_telefon'])) {
    $errors['no_telefon'] = "Nombor telefon mestilah angka semata-mata.";
}

// VALIDASI TUJUAN
if ($data['tujuan'] == '') {
    $errors['tujuan'] = "Sila nyatakan tujuan permohonan.";
}

// IF ADA ERROR
if (!empty($errors)) {

    $_SESSION['old_input'] = $data;
    $_SESSION['errors'] = $errors;

    header("Location: index.php");
    exit;
}

// 1. SIMPAN DALAM SESSION
$_SESSION['permohonan'] = $data;

// 2. SIMPAN DALAM COOKIES
setcookie(
    'permohonan',
    json_encode($data),
    time() + 120,
    '/'
);

// 3. SIMPAN DALAM MYSQL
$conn = new mysqli("localhost", "root", "", "sistem_permohonan");

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

// Semak sama ada rekod sudah wujud
$check = $conn->query(
    "SELECT id FROM permohonan WHERE id = 1"
);

if ($check->num_rows == 0) {

    // Kali pertama: INSERT
    $stmt = $conn->prepare(
        "INSERT INTO permohonan
        (id, nama_penuh, no_ic, email, no_telefon, tujuan)
        VALUES (1, ?, ?, ?, ?, ?)"
    );

    $stmt->bind_param(
        "sssss",
        $data['nama_penuh'],
        $data['no_ic'],
        $data['email'],
        $data['no_telefon'],
        $data['tujuan']
    );

    $stmt->execute();

}
else {

    // Seterusnya: UPDATE
    $stmt = $conn->prepare(
        "UPDATE permohonan SET
        nama_penuh = ?,
        no_ic = ?,
        email = ?,
        no_telefon = ?,
        tujuan = ?
        WHERE id = 1"
    );

    $stmt->bind_param(
        "sssss",
        $data['nama_penuh'],
        $data['no_ic'],
        $data['email'],
        $data['no_telefon'],
        $data['tujuan']
    );

    $stmt->execute();

}

// Tutup database
$stmt->close();
$conn->close();

// Kembali ke borang
header("Location: index.php?view=session");
exit;

?>
