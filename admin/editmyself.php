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
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Edit Myself</title>
        <link rel="stylesheet" type="text/css" href="css/bootstrap.min.css">
        <link rel="stylesheet"  href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.9/css/select2.min.css">
        <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.13.1/font/bootstrap-icons.min.css">

        
    </head>
    <body>
        <?php
        include("includes/config.php");

        $NPM = $_GET["ubahmyself"];
        $edit = mysqli_query($conn, "SELECT * FROM myself WHERE NPM = '$NPM'");
        $row_edit = mysqli_fetch_array($edit);

        if (isset($_POST["Ubah"])) {

            $foto = $_FILES ['foto']['name'];
            $dokumen_tmp = $_FILES['foto']['tmp_name'];

            move_uploaded_file($dokumen_tmp,'images_ps/'.$foto);

            $NPM = $_POST['NPM'];
            $NAMA = $_POST['nama'];
            $KELAS = $_POST['kelas'];

            mysqli_query($conn, "UPDATE myself SET foto='$foto', NPM='$NPM', nama='$NAMA', kelas='$KELAS' WHERE NPM = '$NPM'"); 
            header("Location: inputmyself.php");
        }

        /**pencarian daata */
        if(isset($_POST["kirim"]))
        {
            $search = $_POST["search"];
                $query= mysqli_query($conn, "SELECT * FROM myself WHERE NPM LIKE '%".$search."%'");

            
        } else
        {
            $query = mysqli_query($conn, "SELECT * FROM myself");
        }   
        /**end pencarian data */

        
        ?>
    <div class="row">
        <div class="col-1"></div>
        <div class="col-10">
            <form method="POST" enctype="multipart/form-data">

                <div class="row mb-3 mt-5">
                    <label for="NPM" class="col-sm-2 col-form-label">NPM Mahasiswa</label>
                    <div class="col-sm-10">
                        <input type="text" class="form-control" id="NPM" name="NPM" value="<?php echo $row_edit['NPM']; ?>">
    </div>
</div>   


        <div class="row mb-3">
        <label for="nama" class="col-sm-2 col-form-label">Nama Mahasiswa</label>
        <div class="col-sm-10">
            <input type="text" class="form-control" id="nama" name="nama" value="<?php echo $row_edit['nama']; ?>">
        </div>
    </div>

    <div class="row mb-3">
        <label for="kelas" class="col-sm-2 col-form-label">Kelas Mahasiswa</label>
        <div class="col-sm-10">
            <input type="text" class="form-control" id="kelas" name="kelas" value="<?php echo $row_edit['kelas']; ?>">
        </div>
    </div>

    <div class="row mb-3">
        <label for="foto" class="col-sm-2 col-form-label">Foto</label>
        <div class="col-sm-10">
            <input type="file" class="form-control" id="foto" name="foto" value="<?php echo $row_edit['foto']; ?>">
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
    <div class="1"></div>
    </div>
    </div>
    
    <div class="row">
        <div class="col-1"></div>
        <div class="col-10">
            <div class="jumobtron mt-5 mb-3">
                <h1 class="display-5">Daftar Data Diri</h1>
            </div>

            <form method="POST" enctype="multipart/form-data">
                <div class="form-group row mt-5 mb-3">
                    <label for="search" class="col-sm-2"> Cari NPM Mahasiswa </label>
                    <div class="col-sm-6">
                        <input type="text" name="search" class="form-control" id="search" value="<?php if(isset($_POST["search"]))
                        {echo $_POST["search"];}?>" placeholder="Cari judul berita">
                        </div>
                        <input type="submit" name="kirim" value="Cari" class="col-sm-1 btn btn-primary">
                        </div>
                        </form>

            <table class="table table-striped table-success table-hover">
                <tr class="info">
                    <th>NPM Mahasiswa</th>
                    <th>Nama Mahasiswa</th>
                    <th>Kelas Mahasiswa</th>
                    <th>Foto Mahasiswa</th>
                    <th colspan="2" style="text-align: center;">Aksi</th>
                </tr>

                <?php { ?>
                    <?php while ($row = mysqli_fetch_array($query)) 
                        { ?>
                        <tr class="danger">
                            <td><?php echo $row['NPM']; ?></td>
                            <td><?php echo $row['nama']; ?></td>
                            <td><?php echo $row['kelas']; ?></td>
                            <td>
                                <?php if($row['foto']==""){
                                     echo "<img src='images_ps/alert.jpg' width='88'/>";} 
                                else 
                                {?>
                                    <img src="images_ps/<?php echo $row['foto']?>" width="88" class="img-responsive"/>
                                <?php } ?>
                                </td>

                            
                            <td>
                                <a href="editmyself.php?ubahmyself=<?php echo $row["NPM"]?>" class="btn btn-success" title="EDIT">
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
                        </div>
                        </div>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<Script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.9/js/select2.min.js"></script>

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
    </html>