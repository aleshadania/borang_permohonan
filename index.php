 <?php
session_start();

// Function to avoid HTML injection
function clean($value) {
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

// Data kosong sebagai default
$data = [
    'nama_penuh' => '',
    'no_ic' => '',
    'email' => '',
    'no_telefon' => '',
    'tujuan' => ''
];

$errors = [];

// Pilih sumber data
$view = $_GET['view'] ?? 'session';

// Ambil data daripada SESSION
if ($view == 'session' && isset($_SESSION['permohonan'])) {
    $data = array_merge($data, $_SESSION['permohonan']);
}

// Ambil data daripada COOKIES
elseif ($view == 'cookies' && isset($_COOKIE['permohonan'])) {
    $cookieData = json_decode($_COOKIE['permohonan'], true);

    if (is_array($cookieData)) {
        $data = array_merge($data, $cookieData);
    }
}

// Ambil data daripada MYSQL
elseif ($view == 'mysql') {
    $conn = new mysqli("localhost", "root", "", "sistem_permohonan");

    if (!$conn->connect_error) {
        $result = $conn->query(
            "SELECT * FROM permohonan WHERE id = 1"
        );

        if ($result && $result->num_rows > 0) {
            $data = array_merge($data, $result->fetch_assoc());
        }

        $conn->close();
    }
}

// Ambil semula input dan error jika validasi gagal
if (isset($_SESSION['old_input'])) {
    $data = array_merge($data, $_SESSION['old_input']);
    $errors = $_SESSION['errors'] ?? [];

    unset($_SESSION['old_input']);
    unset($_SESSION['errors']);
}
require 'borang.view.php';
?>
