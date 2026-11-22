       <?php
        include("includes/config.php");

            if (isset($_GET['hapusbimbinganskripsi'])) {

        $NPM = $_GET["hapusbimbinganskripsi"];
        mysqli_query($conn, "DELETE FROM bimbinganskripsi WHERE mhs_NPM = '$NPM'");
        echo "<script>alert('Data Berhasil Dihapus');
        document.location='inputbimbinganskripsi.php'</script>";
    }   