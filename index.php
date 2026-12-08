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
?>

<!DOCTYPE html>
<html lang="ms">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Borang Permohonan Sewa Laptop</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body>

<div class="container mt-4">

    <!-- 3 BUTTON -->
    <div class="d-flex justify-content-end gap-2 mb-4">

        <a href="index.php?view=session"
           class="btn btn-primary">
            Session
        </a>

        <a href="index.php?view=cookies"
           class="btn btn-success">
            Cookies
        </a>

        <a href="index.php?view=mysql"
           class="btn btn-warning">
            MySQL
        </a>

    </div>

    <!-- TAJUK BORANG -->
    <div class="card shadow-sm">

        <div class="card-body">

            <h3 class="text-center mb-4">
                BORANG PERMOHONAN SEWA LAPTOP
            </h3>

            <form action="proses.php" method="POST">

                <h5 class="mb-3">Butiran Permohonan</h5>

                <!-- NAMA PENUH -->
                <div class="mb-3">

                    <label class="form-label">
                        Nama Penuh
                        <span class="text-danger">*</span>
                    </label>

                    <input type="text"
                           name="nama_penuh"
                           class="form-control"
                           value="<?= clean($data['nama_penuh']) ?>">

                    <?php if (isset($errors['nama_penuh'])): ?>
                        <div class="text-danger small">
                            <?= clean($errors['nama_penuh']) ?>
                        </div>
                    <?php endif; ?>

                </div>

                <!-- NO IC -->
                <div class="mb-3">

                    <label class="form-label">
                        Nombor Kad Pengenalan
                        <span class="text-danger">*</span>
                    </label>

                    <input type="text"
                           name="no_ic"
                           class="form-control"
                           maxlength="12"
                           value="<?= clean($data['no_ic']) ?>">

                    <?php if (isset($errors['no_ic'])): ?>
                        <div class="text-danger small">
                            <?= clean($errors['no_ic']) ?>
                        </div>
                    <?php endif; ?>

                </div>

                <!-- EMAIL -->
                <div class="mb-3">

                    <label class="form-label">
                        E-mel
                        <span class="text-danger">*</span>
                    </label>

                    <input type="text"
                           name="email"
                           class="form-control"
                           value="<?= clean($data['email']) ?>">

                    <?php if (isset($errors['email'])): ?>
                        <div class="text-danger small">
                            <?= clean($errors['email']) ?>
                        </div>
                    <?php endif; ?>

                </div>

                <!-- NO TELEFON -->
                <div class="mb-3">

                    <label class="form-label">
                        Nombor Telefon
                        <span class="text-danger">*</span>
                    </label>

                    <input type="text"
                           name="no_telefon"
                           class="form-control"
                           value="<?= clean($data['no_telefon']) ?>">

                    <?php if (isset($errors['no_telefon'])): ?>
                        <div class="text-danger small">
                            <?= clean($errors['no_telefon']) ?>
                        </div>
                    <?php endif; ?>

                </div>

                <!-- TUJUAN PERMOHONAN -->
                <div class="mb-3">

                    <label class="form-label">
                        Tujuan Permohonan
                        <span class="text-danger">*</span>
                    </label>

                    <textarea name="tujuan"
                              class="form-control"
                              rows="3"><?= clean($data['tujuan']) ?></textarea>

                    <?php if (isset($errors['tujuan'])): ?>
                        <div class="text-danger small">
                            <?= clean($errors['tujuan']) ?>
                        </div>
                    <?php endif; ?>

                </div>

                <!-- SUBMIT -->
                <div class="d-grid">

                    <button type="submit"
                            class="btn btn-primary">
                        Submit
                    </button>

                </div>

            </form>

        </div>
    </div>

</div>

</body>
</html>
