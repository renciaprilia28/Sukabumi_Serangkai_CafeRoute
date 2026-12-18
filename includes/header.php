<?php
$pageTitle = $pageTitle ?? 'Sukabumi Serangkai CafeRoute';
$current = basename($_SERVER['PHP_SELF']);
?>

<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">

    <title><?= htmlspecialchars($pageTitle) ?> | Sukabumi Serangkai CafeRoute</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link
        href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap"
        rel="stylesheet"
    >

    <link
        rel="stylesheet"
        href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
    >

    <link rel="stylesheet" href="assets/style.css">
</head>

<body>

    <header class="topbar">

        <a class="brand" href="index.php">
            <span class="brand-icon">☕</span>

            <span>
                Sukabumi
                <span class="brand-light">Serangkai CafeRoute</span>
            </span>
        </a>

        <nav>
            <a class="<?= $current==='index.php'?'active':'' ?>" href="index.php">
                Beranda
            </a>

            <a class="<?= $current==='cafes.php'?'active':'' ?>" href="cafes.php">
                Jelajahi Cafe
            </a>

            <a class="<?= $current==='route.php'?'active':'' ?>" href="route.php">
                Rencanakan Rute
            </a>

            <a href="admin/">Admin</a>
        </nav>

        <a class="nav-cta" href="route.php">
            Buat Rute <span>↗</span>
        </a>

    </header>

    <main class="container">