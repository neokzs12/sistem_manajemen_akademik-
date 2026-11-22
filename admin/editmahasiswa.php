<!DOCTYPE html>
<html>

    <?php   ob_Start();
            session_start();
            if(!isset($_SESSION['useremail']))
            header ('location:login.php');
    ?>


        <?php 
        include "bagiankode/head.php"; 
        ?>
        <?php
        include "bagiankode/menunav.php";
        ?>
        <div id="layoutSidenav">
        <?php 
        include "bagiankode/menu.php";
        ?>
            <div id="layoutSidenav_content">
                <main>
                    <div class="container-fluid px-4">
                        <h1 class="mt-4">Dashboard</h1>
                        <ol class="breadcrumb mb-4">
                            <li class="breadcrumb-item active">Dashboard</li>
</ol>




<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Mahasiswa</title>
    <link rel="stylesheet" type="text/css" href="css/bootstrap.min.css">
    <link rel="stylesheet"  href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.9/css/select2.min.css">
        <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.13.1/font/bootstrap-icons.min.css">

</head>

<body>

    <?php
    include("includes/config.php");

    $NPM = $_GET["ubahmahasiswa"];
        $edit = mysqli_query($conn, "SELECT * FROM mahasiswa WHERE mhs_NPM = '$NPM'");
        $row_edit = mysqli_fetch_array($edit);

        $editmhs = mysqli_query($conn, "SELECT * FROM mahasiswa WHERE mhs_NPM = '$NPM'");
        $row_edit2 = mysqli_fetch_array($editmhs);


                if (isset($_POST["Ubah"])) {
        $mhs_NPM = $_POST['npmMHS'];
        $mhs_Nama = $_POST['namaMHS'];
        $mhs_Alamat = $_POST['alamatMHS'];
        $mhs_DOB = $_POST['lahirMHS'];
        $mhs_Ket = $_POST['ketMHS'];

       mysqli_query($conn, 
    "UPDATE mahasiswa SET mhs_NPM='$mhs_NPM', mhs_Nama='$mhs_Nama', mhs_Alamat='$mhs_Alamat', mhs_DOB='$mhs_DOB', mhs_Ket='$mhs_Ket' WHERE mhs_NPM = '$NPM'");

        
        header("Location: inputmhs.php");
    }
    $query = mysqli_query($conn, "select * from mahasiswa");
    ?>

<div class="row">
        <div class="col-1"></div>
        <div class="col-10">
            <form method="POST">
                <form>
                    <div class="row mb-3 mt-5">
                        <div class="row mb-3">
                            <label for="npmMHS" class="col-sm-2 col-form-label">NPM Mahasiswa</label>
                            <div class="col-sm-10">
                                <input type="text" class="form-control" id="npmMHS" name="npmMHS" value="<?php echo $row_edit["mhs_NPM"]; ?>"
                                    placeholder="Nomor Pokok Mahasiswa" maxlength="9" required="">
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label for="namaMHS" class="col-sm-2 col-form-label">Nama Mahasiswa</label>
                            <div class="col-sm-10">
                                <input type="text" class="form-control" id="namaMHS" name="namaMHS" value="<?php echo $row_edit["mhs_Nama"]; ?>"
                                    placeholder="Nama Mahasiswa">
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label for="alamatMHS" class="col-sm-2 col-form-label">Alamat Mahasiswa</label>
                            <div class="col-sm-10">
                                <input type="text" class="form-control" id="alamatMHS" name="alamatMHS" value="<?php echo $row_edit["mhs_Alamat"]; ?>"
                                    placeholder="Alamat Mahasiswa">
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label for="lahirMHS" class="col-sm-2 col-form-label">Lahir Mahasiswa</label>
                            <div class="col-sm-10">
                                <input type="text" class="form-control" id="lahirMHS" name="lahirMHS" value="<?php echo $row_edit["mhs_DOB"]; ?>"
                                    placeholder="Lahir Mahasiswa">
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label for="ketMHS" class="col-sm-2 col-form-label">Keterangan Mahasiswa</label>
                            <div class="col-sm-10">
                                <input type="text" class="form-control" id="ketMHS" name="ketMHS" value="<?php echo $row_edit["mhs_Ket"]; ?>"
                                    placeholder="Keterangan Mahasiswa">
                            </div>
                        </div>

                        <div class="form-group row">
                            <div class="col-2"></div>
                            <div class="col-10">
                                <input type="submit" class="btn btn-success" value="Ubah" name="Ubah">
                                <input type="reset" class="btn btn-danger" value="Batal" name="Batal">
                            </div>
                        </div>
                </form>

                <div class="row">
                    <div class="col-1"></div>
                    <div class="col-10">
                        <div class="jumbotron mt-5 mb-3">
                            <h1 class="display-5">Daftar Mahasiswa</h1>
                        </div>

                        <table class="table table-success table-striped">
                            <tr class="info">
                                <th>NPM Mahasiswa</th>
                                <th>Nama Mahasiswa</th>
                                <th>Alamat Mahasiswa</th>
                                <th>Lahir Mahasiswa</th>
                                <th>Keterangan Mahasiswa</th>
                                <th colspan="2" style="text-align: center;">Aksi</th>
                            </tr>

                            <?php { ?>
                                <?php while ($row = mysqli_fetch_array($query)) { ?>
                                    <tr class="danger">
                                        <td><?php echo $row['mhs_NPM']; ?></td>
                                        <td><?php echo $row['mhs_Nama']; ?></td>
                                        <td><?php echo $row['mhs_Alamat']; ?></td>
                                        <td><?php echo $row['mhs_DOB']; ?></td>
                                        <td><?php echo $row['mhs_Ket']; ?></td>
                                    
                                    <td>
                                        <a href="editmahasiswa.php?ubahmahasiswa=<?php echo $row["mhs_NPM"]?>" class="btn btn-success" title="EDIT">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-pencil-square" viewBox="0 0 16 16">
  <path d="M15.502 1.94a.5.5 0 0 1 0 .706L14.459 3.69l-2-2L13.502.646a.5.5 0 0 1 .707 0l1.293 1.293zm-1.75 2.456-2-2L4.939 9.21a.5.5 0 0 0-.121.196l-.805 2.414a.25.25 0 0 0 .316.316l2.414-.805a.5.5 0 0 0 .196-.12l6.813-6.814z"/>
  <path fill-rule="evenodd" d="M1 13.5A1.5 1.5 0 0 0 2.5 15h11a1.5 1.5 0 0 0 1.5-1.5v-6a.5.5 0 0 0-1 0v6a.5.5 0 0 1-.5.5h-11a.5.5 0 0 1-.5-.5v-11a.5.5 0 0 1 .5-.5H9a.5.5 0 0 0 0-1H2.5A1.5 1.5 0 0 0 1 2.5z"/>
</svg>
                                </td>
                                <td>
                                    <a href="#" class="btn btn-danger" title="HAPUS">
                                    <i class="bi bi-trash"></i>
                                </td>
                                </tr>
                                <?php } ?>
                            <?php } ?>
                        </table>

                        <div class="1"></div>
                    </div>



</body>
                    </div>
                </main>
                <?php
                    include 'bagiankode/footer.php';
                ?>
            </div>
        </div>
    <?php 
    include "bagiankode/jsscript.php";
    ?>
    </body>
</html>