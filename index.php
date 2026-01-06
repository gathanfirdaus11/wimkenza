<body>
    <!-- header -->
    <?php
    session_start();
    $_SESSION['menu'] = "Beranda";
    include "includes/header.php";

    ?>

<?php
    
    if(isset($_SESSION['level'])) {

    
?>
    <!-- ini tampilan untuk admin -->
        <div class="container vh-custom">
        <h1>Selamat Datang <b><?= $_SESSION['nama_lengkap'];?></b></h1>
    </div>

    

    <!-- akhir tampilan admin -->
<?php
    }
    else
    {

    
?>
    <!-- ini tampilan untuk user -->
        <div class="container vh-custom">
        <h1>Website ini adalah website Official dari Wimcycle</h1>
    </div>
    <!-- akhir tampilan user -->
<?php
    }
?>



    <?php include "includes/footer.php" ?>
</body>


</html>