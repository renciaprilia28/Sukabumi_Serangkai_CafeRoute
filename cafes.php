<?php
require 'config/database.php';
require 'includes/functions.php';

$pageTitle = 'Jelajahi Cafe';
$q = trim($_GET['q'] ?? '');
$wfc = isset($_GET['wfc']);
$items = cafes($pdo, $q, $wfc);

include 'includes/header.php';
?>

<section class="page-head">
    <span class="eyebrow">DISCOVER YOUR NEXT FAVORITE</span>

    <h1>
        Jelajahi cafe <em>Sukabumi.</em>
    </h1>

    <p>
        Pilih tempat untuk bersantai, bekerja, atau memulai petualangan cafe hopping.
    </p>
</section>

<form class="searchbar" method="get">
    <span>⌕</span>

    <input
        name="q"
        value="<?= h($q) ?>"
        placeholder="Cari nama cafe atau area..."
    >

    <label class="check-filter">
        <input
            type="checkbox"
            name="wfc"
            value="1"
            <?= $wfc ? 'checked' : '' ?>
        >
        Cocok untuk WFC
    </label>

    <button class="btn btn-primary">
        Cari
    </button>
</form>

<div class="results-line">
    <b>
        <?= count($items) ?> cafe ditemukan
    </b>

    <span>
        Data demo dapat diperbarui melalui Admin
    </span>
</div>

<div class="cafe-grid">

    <?php foreach ($items as $i => $c): ?>

        <a class="cafe-card" href="detail.php?id=<?= (int)$c['id'] ?>">

            <div class="cafe-image image-<?= ($i % 3) + 1 ?>">
                <span><?= h($c['category']) ?></span>
                <b>↗</b>
            </div>

            <div class="cafe-info">

                <h3>
                    <?= h($c['name']) ?>
                </h3>

                <p>
                    ⌖ <?= h($c['address']) ?>
                </p>

                <div class="tags">

                    <?php if ($c['wifi']): ?>
                        <span>WiFi</span>
                    <?php endif; ?>

                    <?php if ($c['power_outlet']): ?>
                        <span>Stopkontak</span>
                    <?php endif; ?>

                    <?php if ($c['quiet']): ?>
                        <span>Tenang</span>
                    <?php endif; ?>

                    <span>
                        <?= h($c['price_range']) ?>
                    </span>

                </div>
            </div>

        </a>

    <?php endforeach; ?>

</div>

<?php if (!$items): ?>

    <div class="empty-state">
        Cafe tidak ditemukan. Coba kata kunci lain.
    </div>

<?php endif; ?>

<?php include 'includes/footer.php'; ?>