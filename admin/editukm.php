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
    <title></title>
    <link rel="stylesheet" type="text/css" href="css/bootstrap.min.css">
            <link rel="stylesheet"  href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.9/css/select2.min.css">
        <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.13.1/font/bootstrap-icons.min.css">

</head>


<body>

    <?php
    include("includes/config.php");


    $no_Ukm = $_GET["ubahukm"];
    $edit = mysqli_query($conn, "SELECT * FROM ukm WHERE no_Ukm = '$no_Ukm'");
    $row_edit = mysqli_fetch_array($edit);

    if (isset($_POST["Ubah"])) {

        $no_Ukm = $_POST['no_Ukm'];
        $NPM = $_POST['mhs_NPM'];
        $nama_Ukm = $_POST['nama_Ukm'];
        

        mysqli_query($conn, "UPDATE ukm 
         SET no_Ukm='$no_Ukm', mhs_NPM='$NPM', nama_Ukm='$nama_Ukm' WHERE no_Ukm = '$no_Ukm'");
        header("Location: inputukm.php");
    }


    if(isset($_POST["kirim"]))
        {
            $search = $_POST["search"];
            $query= mysqli_query($conn, "SELECT * FROM ukm
            WHERE no_Ukm LIKE '%".$search."%'");

            
        } else
        {
            $query = mysqli_query($conn, "SELECT * FROM ukm");

        }

    $query = mysqli_query($conn, "select * from ukm");
    ?>

    <div class="row">
        <div class="col-1"></div>
        <div class="col-10">
            <form method="POST">
                
                    <div class="row mb-3 mt-5">
                        <div class="row mb-3">
                            <label for="no_Ukm" class="col-sm-2 col-form-label">ID UKM</label>
                            <div class="col-sm-10">
                                <input type="text" class="form-control" id="no_Ukm" name="no_Ukm" value="<?php echo $row_edit["no_Ukm"]; ?>"
                                    placeholder="ID UKM" maxlength="10" required="">
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label for="nama_Ukm" class="col-sm-2 col-form-label">Nama UKM</label>
                            <div class="col-sm-10">
                                <input type="text" class="form-control" id="nama_Ukm" name="nama_Ukm" value="<?php echo $row_edit["nama_Ukm"]; ?>"
                                    placeholder="Nomor UKM" maxlength="10" required="">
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
                            <h1 class="display-5">Daftar UKM</h1>
                        </div>

                        <table class="table table-success table-striped">
                            <tr class="info">
                                <th>ID UKM</th>
                                <th>Nama UKM</th>
                                
                                <th colspan="2" style="text-align: center;">Aksi</th>   
                            </tr>

                            <?php { ?>
                                <?php while ($row = mysqli_fetch_array($query)) { ?>
                                    <tr class="danger">
                                        <td><?php echo $row['no_Ukm']; ?></td>
                                        <td><?php echo $row['nama_Ukm']; ?></td>
                                        
                                        <td>
                                        <a href="editukm.php?ubahukm=<?php echo $row["no_Ukm"]?>" class="btn btn-success" title="EDIT">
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