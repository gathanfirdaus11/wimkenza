<body>
    <!-- header -->
    <?php
    session_start();
    $_SESSION['menu'] = "Inventori";
    include "../includes/header.php";

    ?>



    <!-- awal konten -->
    <div class="container vh-custom">
        <h1>Halaman ini akan menampilkan Inventori
            <i class="bi bi-box me-1"></i>
        </h1>
    </div>
    <!-- akhir konten -->

    <!-- footer -->
    <?php include "../includes/footer.php" ?>

</body>
<script src="bootstrap-5.3.7-dist/js/bootstrap.bundle.js"></script>

</html>