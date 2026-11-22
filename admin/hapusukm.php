       <?php
        include("includes/config.php");

            if (isset($_GET['hapusukm'])) {

        $no_Ukm = $_GET["hapusukm"];
        mysqli_query($conn, "DELETE FROM ukm WHERE no_Ukm = '$no_Ukm'");
        echo "<script>alert('Data Berhasil Dihapus');
        document.location='inputukm.php'</script>";
    }   