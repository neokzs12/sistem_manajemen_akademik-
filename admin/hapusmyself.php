       <?php
        include("includes/config.php");

            if (isset($_GET['hapusmyself'])) {

        $NPM = $_GET["hapusmyself"];
        mysqli_query($conn, "DELETE FROM myself WHERE NPM = '$NPM'");
        echo "<script>alert('Data Berhasil Dihapus');
        document.location='inputmyself.php'</script>";
    }   