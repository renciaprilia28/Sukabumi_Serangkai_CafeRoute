<?php
require 'config/database.php';
require 'includes/functions.php';

$pageTitle = 'Rencanakan Rute';
$all = cafes($pdo);
$result = null;
$error = '';

$startId = (int)($_POST['start'] ?? $_GET['start'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $ids = array_map('intval', $_POST['destinations'] ?? []);
    $start = null;

    foreach ($all as $c) {
        if ((int)$c['id'] === $startId) {
            $start = $c;
        }
    }

    if (!$start) {
        $error = 'Pilih lokasi awal yang valid.';
    } elseif (!$ids) {
        $error = 'Pilih minimal satu destinasi cafe.';
    } else {
        $result = plan_multi_route($start, $ids, $all);

        if (!$result['ordered']) {
            $error = 'Pilih destinasi yang berbeda dari titik awal.';
        }
    }
}

include 'includes/header.php';
?>

<section class="page-head">

    <span class="eyebrow">PLAN YOUR CAFE ADVENTURE</span>

    <h1>
        Rute terbaik, <em>cerita baru.</em>
    </h1>

    <p>
        Pilih titik awal dan beberapa cafe tujuan. Sistem menyusun urutan kunjungan menggunakan algoritma A*.
    </p>

</section>

<div class="planner-layout">

    <form method="post" class="planner-panel">

        <div class="panel-title">

            <span class="step">01</span>

            <div>
                <h2>Atur perjalananmu</h2>
                <p>Pilih lokasi awal dan destinasi.</p>
            </div>

        </div>

        <?php if ($error): ?>
            <div class="alert">
                <?= h($error) ?>
            </div>
        <?php endif; ?>

        <label class="field-label">
            Lokasi awal
        </label>

        <select name="start" required>

            <option value="">
                Pilih lokasi awal
            </option>

            <?php foreach ($all as $c): ?>

                <option
                    value="<?= (int)$c['id'] ?>"
                    <?= $startId === (int)$c['id'] ? 'selected' : '' ?>
                >
                    <?= h($c['name']) ?> — <?= h($c['address']) ?>
                </option>

            <?php endforeach; ?>

        </select>

        <label class="field-label">
            Pilih destinasi cafe
        </label>

        <div class="destination-list">

            <?php foreach ($all as $c): ?>

                <label class="destination-option">

                    <input
                        type="checkbox"
                        name="destinations[]"
                        value="<?= (int)$c['id'] ?>"
                        <?= in_array(
                            (int)$c['id'],
                            array_map('intval', $_POST['destinations'] ?? []),
                            true
                        ) ? 'checked' : '' ?>
                    >

                    <span class="destination-dot"></span>

                    <span>
                        <b><?= h($c['name']) ?></b>

                        <small>
                            <?= h($c['address']) ?> · <?= h($c['price_range']) ?>
                        </small>
                    </span>

                    <span class="option-arrow">＋</span>

                </label>

            <?php endforeach; ?>

        </div>

        <button class="btn btn-primary btn-wide">
            Hitung Rekomendasi Rute <span>→</span>
        </button>

        <small class="form-hint">
            Pilih satu atau lebih cafe sebagai tujuan.
        </small>

    </form>

    <div class="route-result">

        <?php if ($result): ?>

            <div class="result-heading">

                <span class="eyebrow">YOUR ROUTE IS READY</span>

                <h2>Perjalanan rekomendasi</h2>

                <p>
                    Urutan kunjungan berdasarkan jarak terdekat dari posisi saat ini.
                </p>

            </div>

            <div class="route-summary">

                <div>
                    <small>Total estimasi jarak</small>

                    <b>
                        <?= number_format($result['total'], 2) ?> km
                    </b>
                </div>

                <div>
                    <small>Jumlah destinasi</small>

                    <b>
                        <?= count($result['ordered']) ?>
                    </b>
                </div>

            </div>

            <div class="route-steps">

                <div class="route-step">

                    <span class="route-number">S</span>

                    <div>
                        <b>
                            <?= h(
                                array_values(
                                    array_filter(
                                        $all,
                                        fn($x) => (int)$x['id'] === $startId
                                    )
                                )[0]['name']
                            ) ?>
                        </b>

                        <small>Titik awal</small>
                    </div>

                </div>

                <?php foreach ($result['legs'] as $i => $leg): ?>

                    <div class="route-connector">
                        <span>
                            <?= number_format($leg['distance'], 2) ?> km
                        </span>
                    </div>

                    <div class="route-step">

                        <span class="route-number">
                            <?= $i + 1 ?>
                        </span>

                        <div>
                            <b>
                                <?= h($leg['to']['name']) ?>
                            </b>

                            <small>
                                <?= h($leg['to']['address']) ?>
                            </small>
                        </div>

                    </div>

                <?php endforeach; ?>

            </div>

            <button
                class="btn btn-outline btn-wide"
                type="button"
                onclick="window.print()"
            >
                Cetak Rute
            </button>

            <script>
                window.routePoints = <?= json_encode(
                    array_merge(
                        [$result['legs'][0]['from']],
                        $result['ordered']
                    ),
                    JSON_HEX_TAG |
                    JSON_HEX_APOS |
                    JSON_HEX_QUOT |
                    JSON_HEX_AMP
                ) ?>;
            </script>

        <?php else: ?>

            <div class="map-placeholder">

                <div class="map-orbit">⌖</div>

                <h3>Petualanganmu dimulai di sini</h3>

                <p>
                    Pilih cafe tujuan untuk melihat rekomendasi urutan perjalanan dan peta.
                </p>

                <div class="map-legend">
                    <span>● Titik awal</span>
                    <span>● Destinasi cafe</span>
                </div>

            </div>

        <?php endif; ?>

        <div id="routeMap" class="route-map"></div>

        <p class="map-note">
            Jarak merupakan estimasi garis lurus antar koordinat, bukan jarak jalan. Untuk navigasi kendaraan, gunakan aplikasi peta.
        </p>

    </div>

</div>

<?php include 'includes/footer.php'; ?>