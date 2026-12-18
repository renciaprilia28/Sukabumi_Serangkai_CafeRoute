<?php
require 'config/database.php';
require 'includes/functions.php';

$st = $pdo->prepare("SELECT * FROM cafes WHERE id=? AND is_active=1");
$st->execute([(int)($_GET['id'] ?? 0)]);
$c = $st->fetch();

if (!$c) {
    http_response_code(404);
    die('Cafe tidak ditemukan.');
}

$pageTitle = $c['name'];

include 'includes/header.php';
?>

<section class="detail-hero">

    <div class="detail-image image-2">
        <span><?= h($c['category']) ?></span>
    </div>

    <div class="detail-copy">

        <span class="eyebrow">CAFE SPOTLIGHT</span>

        <h1><?= h($c['name']) ?></h1>

        <p>⌖ <?= h($c['address']) ?></p>

        <p><?= h($c['description']) ?></p>

        <div class="tags">

            <span><?= h($c['price_range']) ?></span>

            <?php
            foreach ([
                'wifi' => 'WiFi',
                'power_outlet' => 'Stopkontak',
                'quiet' => 'Suasana tenang'
            ] as $k => $v)
                if ($c[$k]):
            ?>

                <span><?= $v ?></span>

            <?php endif; ?>

        </div>

        <a class="btn btn-primary" href="route.php?start=<?= (int)$c['id'] ?>">
            Jadikan titik awal →
        </a>

    </div>

</section>

<div class="detail-facts">

    <div>
        <small>Jam operasional</small>
        <b><?= h($c['opening_hours'] ?: 'Belum diisi') ?></b>
    </div>

    <div>
        <small>Fasilitas WFC</small>
        <b>
            <?= $c['wifi'] && $c['power_outlet'] ? 'WiFi & stopkontak' : 'Fasilitas terbatas' ?>
        </b>
    </div>

    <div>
        <small>Koordinat</small>
        <b><?= h($c['lat']) ?>, <?= h($c['lng']) ?></b>
    </div>

</div>

<p class="demo-warning">
    Informasi lokasi dan fasilitas pada data contoh perlu diverifikasi sebelum digunakan untuk perjalanan nyata.
</p>

<?php include 'includes/footer.php'; ?>