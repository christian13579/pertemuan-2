<?php
// main.php — Halaman Depan Aplikasi Rekomendasi
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Aplikasi Rekomendasi Produk</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            background: #f4f4f4;
        }
        .header {
            background: #2b70ff;
            padding: 20px;
            color: white;
            text-align: center;
            font-size: 28px;
            font-weight: bold;
        }
        .menu {
            background: #1f1f1f;
            padding: 12px;
            text-align: center;
        }
        .menu a {
            color: #fff;
            margin: 0 15px;
            text-decoration: none;
            font-size: 16px;
        }
        .menu a:hover {
            color: #2b70ff;
        }
        .container {
            max-width: 900px;
            margin: 40px auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0px 3px 10px rgba(0,0,0,0.2);
        }
        .title {
            font-size: 22px;
            margin-bottom: 15px;
            font-weight: bold;
        }
        .desc {
            line-height: 1.6;
            font-size: 16px;
        }
        .btn {
            display: inline-block;
            margin-top: 20px;
            padding: 12px 25px;
            background: #2b70ff;
            color: white;
            border-radius: 8px;
            text-decoration: none;
            font-size: 16px;
        }
        .btn:hover {
            background: #1e54c2;
        }
    </style>
</head>
<body>

    <div class="header">
        Aplikasi Sistem Rekomendasi Produk
    </div>

    <div class="menu">
        <a href="main.php">Home</a>
        <a href="rekomendasi.php">Lihat Rekomendasi</a>
        <a href="produk.php">Data Produk</a>
        <a href="tentang.php">Tentang</a>
    </div>

    <div class="container">
        <div class="title">Selamat Datang!</div>
        <div class="desc">
            Ini adalah halaman utama dari <b>Aplikasi Sistem Rekomendasi Produk</b>.
            Aplikasi ini dirancang untuk memberikan rekomendasi produk berdasarkan data:
            <ul>
                <li>Data penjualan historis</li>
                <li>Rating pengguna</li>
                <li>Popularitas produk</li>
                <li>Metode Hybrid Filtering</li>
            </ul>
            Klik tombol di bawah untuk melihat hasil rekomendasi yang telah dihitung oleh sistem.
        </div>

        <a class="btn" href="rekomendasi.php">Mulai Lihat Rekomendasi</a>
    </div>

</body>
</html>
