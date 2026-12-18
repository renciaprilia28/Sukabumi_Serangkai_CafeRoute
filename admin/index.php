
<?php
require '../config/database.php';
require '../includes/functions.php';

session_start();

if (!isset($_SESSION['admin'])) {

    if (
        $_SERVER['REQUEST_METHOD'] === 'POST' &&
        ($_POST['password'] ?? '') === 'admin123'
    ) {
        $_SESSION['admin'] = true;

        header('Location:index.php');
        exit;
    }

    $login = true;

} else {
    $login = false;
}

// LOGOUT ADMIN
if (isset($_GET['logout'])) {
    session_destroy();

    header('Location:index.php');
    exit;
}

// HAPUS / NONAKTIFKAN CAFE
if (!$login && isset($_GET['delete'])) {

    $pdo->prepare(
        "UPDATE cafes SET is_active=0 WHERE id=?"
    )->execute([
        (int) $_GET['delete']
    ]);

    header('Location:index.php');
    exit;
}

// SIMPAN DATA CAFE
if (
    !$login &&
    $_SERVER['REQUEST_METHOD'] === 'POST' &&
    isset($_POST['save'])
) {

    $id = (int) ($_POST['id'] ?? 0);

    $data = [
        trim($_POST['name']),
        trim($_POST['address']),
        trim($_POST['category']),
        trim($_POST['description']),
        trim($_POST['price_range']),
        trim($_POST['opening_hours']),
        (float) $_POST['lat'],
        (float) $_POST['lng'],
        isset($_POST['wifi']) ? 1 : 0,
        isset($_POST['power_outlet']) ? 1 : 0,
        isset($_POST['quiet']) ? 1 : 0
    ];

    // UPDATE DATA CAFE
    if ($id) {

        $data[] = $id;

        $pdo->prepare("
            UPDATE cafes
            SET
                name=?,
                address=?,
                category=?,
                description=?,
                price_range=?,
                opening_hours=?,
                lat=?,
                lng=?,
                wifi=?,
                power_outlet=?,
                quiet=?
            WHERE id=?
        ")->execute($data);

    } else {

        // TAMBAH DATA CAFE
        $pdo->prepare("
            INSERT INTO cafes(
                name,
                address,
                category,
                description,
                price_range,
                opening_hours,
                lat,
                lng,
                wifi,
                power_outlet,
                quiet
            )
            VALUES(?,?,?,?,?,?,?,?,?,?,?)
        ")->execute($data);
    }

    header('Location:index.php');
    exit;
}

// MENGAMBIL DATA CAFE
$rows = $login
    ? []
    : $pdo->query("
        SELECT *
        FROM cafes
        WHERE is_active=1
        ORDER BY id DESC
    ")->fetchAll();

// DATA CAFE YANG AKAN DIEDIT
$edit = null;

if (!$login && isset($_GET['edit'])) {

    foreach ($rows as $r) {

        if ($r['id'] == $_GET['edit']) {
            $edit = $r;
        }
    }
}
?>

<!doctype html>
<html lang="id">

<head>

    <meta charset="utf-8">

    <meta
        name="viewport"
        content="width=device-width,initial-scale=1"
    >

    <title>
        Admin Sukabumi Serangkai CafeRoute
    </title>

    <link
        rel="stylesheet"
        href="../assets/style.css"
    >

</head>

<body>

    <main class="container admin-wrap">

        <?php if ($login): ?>

            <!-- HALAMAN LOGIN ADMIN -->
            <div class="login-card">

                <div class="brand">

                    <span class="brand-icon">
                        ☕
                    </span>

                    <b>
                        Sukabumi Serangkai CafeRoute Admin
                    </b>

                </div>

                <h1>
                    Selamat datang.
                </h1>

                <p>
                    Masuk untuk mengelola data cafe.
                </p>

                <form method="post">

                    <label class="field-label">
                        Password admin
                    </label>

                    <input
                        type="password"
                        name="password"
                        required
                        placeholder="Masukkan password"
                    >

                    <button class="btn btn-primary btn-wide">
                        Masuk Admin →
                    </button>

                </form>

                <small>
                    Password demo: admin123.
                </small>

                <a
                    href="../index.php"
                    class="text-link"
                >
                    ← Kembali ke website
                </a>

            </div>

        <?php else: ?>

            <!-- HEADER ADMIN -->
            <div class="admin-head">

                <div>

                    <span class="eyebrow">
                        CONTROL CENTER
                    </span>

                    <h1>
                        Kelola cafe
                    </h1>

                    <p>
                        Tambah, ubah, dan nonaktifkan data cafe.
                    </p>

                </div>

                <a
                    href="?logout=1"
                    class="btn btn-outline"
                >
                    Keluar
                </a>

            </div>

            <!-- GRID ADMIN -->
            <div class="admin-grid">

                <!-- FORM TAMBAH DAN EDIT CAFE -->
                <form
                    class="admin-form"
                    method="post"
                >

                    <h2>
                        <?= $edit ? 'Edit cafe' : 'Tambah cafe' ?>
                    </h2>

                    <input
                        type="hidden"
                        name="id"
                        value="<?= h($edit['id'] ?? '') ?>"
                    >

                    <!-- INPUT DATA CAFE -->
                    <?php
                    foreach ([
                        'name' => 'Nama cafe',
                        'address' => 'Alamat',
                        'category' => 'Kategori',
                        'description' => 'Deskripsi',
                        'price_range' => 'Kisaran harga',
                        'opening_hours' => 'Jam operasional',
                        'lat' => 'Latitude',
                        'lng' => 'Longitude'
                    ] as $key => $label):
                    ?>

                        <label class="field-label">
                            <?= $label ?>
                        </label>

                        <input
                            name="<?= $key ?>"
                            required
                            value="<?= h($edit[$key] ?? '') ?>"
                        >

                    <?php endforeach; ?>

                    <!-- CHECKBOX FASILITAS -->
                    <div class="check-row">

                        <?php
                        foreach ([
                            'wifi' => 'WiFi',
                            'power_outlet' => 'Stopkontak',
                            'quiet' => 'Suasana tenang'
                        ] as $key => $label):
                        ?>

                            <label>

                                <input
                                    type="checkbox"
                                    name="<?= $key ?>"
                                    <?= !empty($edit[$key]) ? 'checked' : '' ?>
                                >

                                <?= $label ?>

                            </label>

                        <?php endforeach; ?>

                    </div>

                    <!-- TOMBOL SIMPAN -->
                    <button
                        class="btn btn-primary btn-wide"
                        name="save"
                    >
                        Simpan Cafe
                    </button>

                    <?php if ($edit): ?>

                        <a
                            href="index.php"
                            class="text-link"
                        >
                            Batal edit
                        </a>

                    <?php endif; ?>

                </form>

                <!-- TABEL DATA CAFE -->
                <div class="admin-table">

                    <h2>
                        Data cafe (<?= count($rows) ?>)
                    </h2>

                    <div class="table-scroll">

                        <table>

                            <tr>
                                <th>Nama</th>
                                <th>Area</th>
                                <th>Aksi</th>
                            </tr>

                            <?php foreach ($rows as $r): ?>

                                <tr>

                                    <td>
                                        <?= h($r['name']) ?>
                                    </td>

                                    <td>
                                        <?= h($r['address']) ?>
                                    </td>

                                    <td>

                                        <a href="?edit=<?= $r['id'] ?>">
                                            Edit
                                        </a>

                                        ·

                                        <a
                                            onclick="return confirm('Nonaktifkan cafe ini?')"
                                            href="?delete=<?= $r['id'] ?>"
                                        >
                                            Hapus
                                        </a>

                                    </td>

                                </tr>

                            <?php endforeach; ?>

                        </table>

                    </div>

                </div>

            </div>

        <?php endif; ?>

    </main>

</body>
</html>
