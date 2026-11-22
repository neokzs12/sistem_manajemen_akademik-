       <?php
        include("includes/config.php");

            if (isset($_GET['hapusjadwalukm'])) {

        $no_Jadwal = $_GET["hapusjadwalukm"];
        mysqli_query($conn, "DELETE FROM jadwalukm WHERE no_Jadwal = '$no_Jadwal'");
        echo "<script>alert('Data Berhasil Dihapus');
        document.location='inputjadwalukm.php'</script>";
    }   