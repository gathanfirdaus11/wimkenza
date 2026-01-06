<body>
    <!-- header -->
    <?php 
    session_start();
    $_SESSION['menu'] = "Dealer";
    include "../includes/header.php";
    
    ?>



    <!-- awal konten -->
    <div class="container vh-custom">
        <h1>Halaman ini akan menampilkan Dealer
            <i class="bi bi-currency-dollar me-1"></i>
        </h1>
    </div>
    <!-- akhir konten -->

    <!-- footer -->
    <?php include "../includes/footer.php" ?>

</body>
<script src="bootstrap-5.3.7-dist/js/bootstrap.bundle.js"></script>

</html>