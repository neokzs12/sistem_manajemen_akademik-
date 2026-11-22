       <?php
        include("includes/config.php");

            if (isset($_GET['hapusruang'])) {

        $no_Ruang = $_GET["hapusruang"];
        mysqli_query($conn, "DELETE FROM ruang WHERE no_Ruang = '$no_Ruang'");
        echo "<script>alert('Data Berhasil Dihapus');
        document.location='inputruang.php'</script>";
    }   