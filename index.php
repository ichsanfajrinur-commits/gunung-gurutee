<?php
$title = "Gunung Geurutee Aceh Jaya";
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $title; ?></title>

    <style>
        body{
            margin:0;
            font-family:Arial, sans-serif;
            background:#f4f4f4;
        }

        header{
            background:#0a4d68;
            color:white;
            text-align:center;
            padding:50px;
        }

        nav{
            background:#088395;
            padding:10px;
            text-align:center;
        }

        nav a{
            color:white;
            text-decoration:none;
            margin:0 15px;
        }

        .container{
            width:90%;
            max-width:1000px;
            margin:auto;
            padding:20px;
        }

        .card{
            background:white;
            padding:20px;
            border-radius:10px;
            margin-top:20px;
            box-shadow:0 2px 8px rgba(0,0,0,0.1);
        }

        img{
            width:100%;
            border-radius:10px;
        }

        footer{
            margin-top:30px;
            background:#0a4d68;
            color:white;
            text-align:center;
            padding:15px;
        }
    </style>
</head>
<body>

<header>
    <h1><?php echo $title; ?></h1>
    <p>Wisata Alam Aceh Jaya</p>
</header>

<nav>
    <a href="#">Beranda</a>
    <a href="#">Galeri</a>
    <a href="#">Lokasi</a>
    <a href="#">Kontak</a>
</nav>

<div class="container">

    <div class="card">
        <img src="shutterstock_2419479833.webp" alt="Gunung Geurutee">
    </div>

    <div class="card">
        <h2>Tentang Gunung Geurutee</h2>
        <p>
            Gunung Geurutee merupakan salah satu tempat wisata terkenal
            di Aceh Jaya. Dari puncaknya pengunjung dapat menikmati
            pemandangan laut yang indah dan udara yang sejuk. kalau
            ke situ istirahat sambil ngopi sambil makan Mie.
            sambil melihat pemandangan bawah lautan dan pulau meudheun
        </p>
    </div>

    <div class="card">
        <h2>Tanggal Hari Ini</h2>
        <p>
            <?php echo date('d F Y'); ?>
        </p>
    </div>

</div>

<footer>
    © <?php echo date('Y'); ?> Gunung Geurutee Aceh Jaya
</footer>

</body>
</html>