<?php
require 'config/database.php';
require 'includes/functions.php';

$pageTitle = 'Temukan Cafe Favoritmu';
$featured = cafes($pdo);
$featured = array_slice($featured, 0, 3);

include 'includes/header.php';
?>

<section class="hero">

    <div class="hero-copy">

        <span class="eyebrow">YOUR LOCAL CAFE COMPASS</span>

        <h1>
            Temukan cafe.<br>
            <em>Rancang perjalanan.</em>
        </h1>

        <p>
            Jelajahi sudut-sudut Sukabumi, temukan tempat WFC yang nyaman, dan susun rute cafe hopping dalam satu tempat.
        </p>

        <div class="hero-actions">

            <a class="btn btn-primary" href="cafes.php">
                Jelajahi Cafe <span>→</span>
            </a>

            <a class="btn btn-ghost" href="route.php">
                Rencanakan Rute
            </a>

        </div>

        <div class="hero-note">
            <span class="avatar-stack">☕ ✦</span>
            <span>Temukan spot baru untuk ide-ide hebatmu.</span>
        </div>

    </div>

    <div class="hero-art">

        <div class="hero-photo">
            <div class="photo-label">
                <span>✦</span> SLOW DOWN & SIP
            </div>
        </div>

        <div class="floating-card">
            <span class="float-icon">⌖</span>

            <div>
                <b>Explore Sukabumi</b>
                <small>Temukan cafe di dekatmu</small>
            </div>
        </div>

        <div class="hero-stamp">
            COFFEE<br>
            HOPPING<br>
            CLUB
        </div>

    </div>

</section>

<section class="stats">

    <div>
        <b><?= count($featured) ?>+</b>
        <span>Spot pilihan di demo</span>
    </div>

    <div>
        <b>2-in-1</b>
        <span>Cafe hopping & WFC</span>
    </div>

    <div>
        <b>A*</b>
        <span>Algoritma pencarian rute</span>
    </div>

</section>

<section class="section">

    <div class="section-heading">

        <div>
            <span class="eyebrow">PICK YOUR NEXT SPOT</span>
            <h2>Mulai dari sini</h2>
            <p>Temukan tempat yang sesuai dengan mood dan kebutuhanmu.</p>
        </div>

        <a class="text-link" href="cafes.php">
            Lihat semua cafe ↗
        </a>

    </div>

    <div class="feature-grid">

        <div class="feature-card feature-wfc">

            <div class="feature-symbol">⌨</div>

            <span class="eyebrow">FOCUS MODE</span>

            <h3>Work From Cafe</h3>

            <p>
                Cari tempat dengan WiFi, stopkontak, dan suasana yang mendukung produktivitas.
            </p>

            <a href="cafes.php?wfc=1">
                Cari spot WFC →
            </a>

        </div>

        <div class="feature-card feature-hop">

            <div class="feature-symbol">⌖</div>

            <span class="eyebrow">MAKE A LITTLE JOURNEY</span>

            <h3>Cafe Hopping</h3>

            <p>
                Pilih beberapa destinasi dan dapatkan urutan perjalanan yang direkomendasikan.
            </p>

            <a href="route.php">
                Susun perjalanan →
            </a>

        </div>

    </div>

</section>

<section class="section">

    <div class="section-heading">

        <div>
            <span class="eyebrow">HANDPICKED FOR YOU</span>
            <h2>Spot yang bisa kamu jelajahi</h2>
        </div>

    </div>

    <div class="cafe-grid">

        <?php foreach ($featured as $i => $c): ?>

            <a class="cafe-card" href="detail.php?id=<?= (int)$c['id'] ?>">

                <div class="cafe-image image-<?= $i + 1 ?>">
                    <span><?= h($c['category']) ?></span>
                    <b>0<?= $i + 1 ?></b>
                </div>

                <div class="cafe-info">

                    <h3><?= h($c['name']) ?></h3>

                    <p>⌖ <?= h($c['address']) ?></p>

                    <div class="tags">

                        <?php if ($c['wifi']): ?>
                            <span>WiFi</span>
                        <?php endif; ?>

                        <?php if ($c['power_outlet']): ?>
                            <span>Stopkontak</span>
                        <?php endif; ?>

                        <span><?= h($c['price_range']) ?></span>

                    </div>

                </div>

            </a>

        <?php endforeach; ?>

</section>

<?php include 'includes/footer.php'; ?>