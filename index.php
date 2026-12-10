 <?php
session_start();

function clean($value) {
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

$data = [
    'nama_penuh' => '',
    'no_ic' => '',
    'email' => '',
    'no_telefon' => '',
    'tujuan' => ''
];

$errors = [];

$view = $_GET['view'] ?? 'session';

if ($view == 'session' && isset($_SESSION['permohonan'])) {
    $data = array_merge($data, $_SESSION['permohonan']);
}

elseif ($view == 'cookies' && isset($_COOKIE['permohonan'])) {
    $cookieData = json_decode($_COOKIE['permohonan'], true);

    if (is_array($cookieData)) {
        $data = array_merge($data, $cookieData);
    }
}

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

if (isset($_SESSION['old_input'])) {
    $data = array_merge($data, $_SESSION['old_input']);
    $errors = $_SESSION['errors'] ?? [];

    unset($_SESSION['old_input']);
    unset($_SESSION['errors']);
}
require 'borang.view.php';
?>
