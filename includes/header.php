<?php
$preUrl = explode("/", $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']);
$url = (isset($_SERVER['HTTPS']) ? "https" : "http") . "://" . $preUrl[0] . "/" . $preUrl[1] . "/";
define("base_url", $url);
//echo base_url;

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wimcycle</title>
    <link rel="stylesheet" href="<?= base_url; ?>/bootstrap/css/bootstrap.css">
    <link rel="stylesheet" href="<?= base_url; ?>/bootstrap-icons/bootstrap-icons.css">
    <style>
        .vh-custom {
            min-height: 82.5vh;
        }

        .active {
            background: #d63737ff;
            color: white !important;
            border-radius: 10px;
        }
    </style>
</head>

<!-- Awal Navbar -->
<nav class="navbar navbar-expand-lg bg-secondary" data-bs-theme='dark'>
    <div class="container-fluid container">
        <a class="navbar-brand fs-2 " href="#">Wimcycle</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link <?php if ($_SESSION['menu'] == "Beranda") {
                                            echo "active";
                                        } ?> " aria-current="page" href="<?= base_url; ?>"><i class="bi bi-house-door me-1"></i>Beranda</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php if ($_SESSION['menu'] == "Kategori") {
                                            echo "active";
                                        } ?>" href="<?= base_url; ?>kategori/show_kategori.php"><i class="bi bi-bookmark me-1"></i>Kategori</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php if ($_SESSION['menu'] == "Sepeda") {
                                            echo "active";
                                        } ?>" href="<?= base_url; ?>sepeda/show_sepeda.php"><i class="bi bi-bicycle me-1"></i>Sepeda</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php if ($_SESSION['menu'] == "Dealer") {
                                            echo "active";
                                        } ?>" href="<?= base_url; ?>dealer/show_dealer.php"><i class="bi bi-currency-dollar me-1"></i>Dealer</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php if ($_SESSION['menu'] == "Inventori") {
                                            echo "active";
                                        } ?>" href="<?= base_url; ?>inventori/show_inventori.php"><i class="bi bi-box me-1"></i>Inventori</a>
                </li>
            </ul>
            <?php
            if (isset($_SESSION['level'])) {
                // tampil tombol logout

            ?>
                <a href="<?= base_url . "login/logout.php" ?>" class="btn btn-danger">Logout</a>
            <?php
            } else {
                // tidak tampil tombol logout

            }
            ?>

        </div>
    </div>
</nav>
<!-- Akhir navbar -->