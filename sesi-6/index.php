<?php
require_once 'koneksi.php';

$hasil = $koneksi->query("SELECT * FROM products ORDER BY id");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Evo Market - Daftar Produk</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f4f7f2;
            margin: 0;
            color: #333;
        }

        header {
            background: #24583d;
            color: #ffda55;
            text-align: center;
            padding: 35px 20px;
        }

        header h1 {
            margin: 0;
            font-size: 36px;
        }

        header p {
            color: white;
        }

        .container {
            max-width: 1100px;
            margin: 30px auto;
            padding: 20px;
        }

        .produk {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
        }

        .card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            border-top: 5px solid #eac542;
            box-shadow: 0 4px 15px #00000010;
            transition: transform 0.3s;
        }

        .card:hover {
            transform: translateY(-5px);
        }

        .card h2 {
            color: #24583d;
            font-size: 21px;
        }

        .harga {
            color: #24583d;
            font-size: 24px;
            font-weight: bold;
        }

        .stok {
            background: #e6f2df;
            color: #24583d;
            padding: 8px 12px;
            border-radius: 8px;
            display: inline-block;
        }

        footer {
            background: #24583d;
            color: white;
            text-align: center;
            padding: 20px;
            margin-top: 40px;
        }
    </style>
</head>

<body>

<header>
    <h1>EVO MARKET</h1>
    <p>Fresh Products, Better Life</p>
</header>

<main class="container">

    <h2>Daftar Produk</h2>
    <p>Produk tersedia di Evo Market.</p>

    <div class="produk">

        <?php while ($produk = $hasil->fetch_assoc()): ?>

        <article class="card">

            <h2>
                <?= htmlspecialchars($produk['nama_produk']) ?>
            </h2>

            <p>
                <?= htmlspecialchars($produk['deskripsi'] ?? '') ?>
            </p>

            <p class="harga">
                Rp <?= number_format($produk['harga'], 0, ',', '.') ?>
            </p>

            <span class="stok">
                Stok: <?= (int) $produk['stok'] ?>
            </span>

        </article>

        <?php endwhile; ?>

    </div>

</main>

<footer>
    &copy; 2026 Evo Market. All Rights Reserved.
</footer>

</body>
</html>