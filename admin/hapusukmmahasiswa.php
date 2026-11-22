       <?php
        include("includes/config.php");

            if (isset($_GET['hapusukmmahasiswa'])) {

        $NPM = $_GET["hapusukmmahasiswa"];
        mysqli_query($conn, "DELETE FROM ukmmahasiswa WHERE mhs_NPM = '$NPM'");
        echo "<script>alert('Data Berhasil Dihapus');
        document.location='inputukmmahasiswa.php'</script>";
    }   