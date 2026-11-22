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
        <title>Edit Peserta Skripsi</title>
        <link rel="stylesheet" type="text/css" href="css/bootstrap.min.css">
        <link rel="stylesheet"  href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.9/css/select2.min.css">
        <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.13.1/font/bootstrap-icons.min.css">

        
    </head>
    <body>
        <?php
        include("includes/config.php");

        $NPM = $_GET["ubahpeserta"];
        $edit = mysqli_query($conn, "SELECT * FROM pesertaskripsi WHERE mhs_NPM = '$NPM'");
        $row_edit = mysqli_fetch_array($edit);

        $editmhs = mysqli_query($conn, "SELECT * FROM mahasiswa WHERE mhs_NPM = '$NPM'");
        $row_edit2 = mysqli_fetch_array($editmhs);

        if (isset($_POST["Ubah"])) {
            $mhs_NPM = $_POST['npmMHS'];
            $peserta_SEMT = $_POST['peserta_SEMT'];
            $peserta_THAKD = $_POST['peserta_THAKD'];
            $peserta_TGLDAFTAR = $_POST['peserta_TGLDAFTAR'];
            $peserta_JUDUL = $_POST['peserta_JUDUL'];
            $peserta_PENJELASAN = $_POST['peserta_PENJELASAN'];

            $peserta_DOKUMEN = $_FILES ['peserta_DOKUMEN']['name'];
            $dokumen_tmp = $_FILES['peserta_DOKUMEN']['tmp_name'];
            move_uploaded_file($dokumen_tmp,'images/'.$peserta_DOKUMEN);


           mysqli_query($conn, "UPDATE pesertaskripsi SET mhs_NPM='$mhs_NPM', peserta_SEMT='$peserta_SEMT', peserta_THAKD='$peserta_THAKD', peserta_TGLDAFTAR='$peserta_TGLDAFTAR', peserta_JUDUL='$peserta_JUDUL', peserta_PENJELASAN='$peserta_PENJELASAN', peserta_DOKUMEN='$peserta_DOKUMEN' WHERE mhs_NPM = '$NPM'");
            header("location: inputpeserta.php");
        }

        /**pencarian daata */
        if(isset($_POST["kirim"]))
        {
            $search = $_POST["search"];
            $query= mysqli_query($conn, "SELECT * FROM pesertaskripsi, mahasiswa
            WHERE mahasiswa.mhs_NPM = pesertaskripsi.mhs_NPM AND pesertaskripsi.mhs_NPM LIKE '%".$search."%'");

            
        } else
        {
            $query = mysqli_query($conn, "SELECT * FROM pesertaskripsi, mahasiswa
            WHERE mahasiswa.mhs_NPM = pesertaskripsi.mhs_NPM");

        }
        /**end pencarian data */

        $query = mysqli_query($conn, "select * from pesertaskripsi");
        $datamhs = mysqli_query($conn, "select * from mahasiswa");
        ?>
    <div class="row">
        <div class="col-1"></div>
        <div class="col-10">
            <form method="POST" enctype="multipart/form-data">
                <div class="row mb-3 mt-5">
                    <label for="npmMHS" class="col-sm-2 col-form-label">NPM Mahasiswa</label>
                    <div class="col-sm-10">
                        <select class="form-control" id="npmMHS" name="npmMHS">
                            <option>
                                <?php echo $row_edit["mhs_NPM"]; ?>
                            </option>
                            <?php while ($row = mysqli_fetch_array($datamhs))
                                 { ?>
                                 <option value="<?php echo $row['mhs_NPM'];?>">
                                     <?php echo $row['mhs_NPM']; ?>
                                     <?php echo $row['mhs_Nama']; ?>
                                 </option>
                             <?php } ?>
                        </select>
                    </div>
    </div>


<!-- nyoolong dari bootstrap -->

<div class="row mb-3">
  <label for="peserta_SEMT" class="col-sm-2 col-form-label">PESERTA SEMESTER</label>
  <div class="col-sm-10">
    <select class="form-select" id="peserta_SEMT" name="peserta_SEMT" value="<?php echo $row_edit["peserta_SEMT"]; ?>">
      <option value="">Pilih Semester</option>
      <option value="GANJIL">GANJIL</option>
      <option value="GENAP">GENAP</option>
    </select>
  </div>
</div>


        <div class="row mb-3">
        <label for="peserta_THAKD" class="col-sm-2 col-form-label">TAHUN AKADEMIK</label>
        <div class="col-sm-10">
            <input type="text" class="form-control" id="peserta_THAKD" name="peserta_THAKD" value="<?php echo $row_edit["peserta_THAKD"]; ?>">
        </div>
    </div>

     <div class="row mb-3">
        <label for="peserta_TGLDAFTAR" class="col-sm-2 col-form-label">TANGGAL DAFTAR</label>
        <div class="col-sm-10">
            <input type="date" class="form-control" id="peserta_TGLDAFTAR" name="peserta_TGLDAFTAR" value="<?php echo $row_edit["peserta_TGLDAFTAR"]; ?>">
        </div>
    </div>

         <div class="row mb-3">
        <label for="peserta_JUDUL" class="col-sm-2 col-form-label">PESERTA JUDUL</label>
        <div class="col-sm-10">
            <input type="text" class="form-control" id="peserta_JUDUL" name="peserta_JUDUL" value="<?php echo $row_edit["peserta_JUDUL"]; ?>">
        </div>
    </div>

    
    <div class="row mb-3">
        <label for="peserta_PENJELASAN" class="col-sm-2 col-form-label">PENJELASAN SKRIPSI</label>
        <div class="col-sm-10">
            <input type="text" class="form-control" id="peserta_PENJELASAN" name="peserta_PENJELASAN" value="<?php echo $row_edit["peserta_PENJELASAN"]; ?>">
        </div>
    </div>

    
    <div class="row mb-3">
        <label for="peserta_DOKUMEN" class="col-sm-2 col-form-label">Unggah Dokumen</label>
        <div class="col-sm-10">
            <input type="file" class="form-control" id="peserta_DOKUMEN" name="peserta_DOKUMEN" value="<?php echo $row_edit["peserta_DOKUMEN"]; ?>">
            <p class="help-block">Unggah Dokumen Judul</p>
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
                <h1 class="display-5">Daftar Peserta Skripsi</h1>
            </div>

                       <form method="POST">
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
                    <th>NPM</th>
                    <th>Peserta Semester</th>
                    <th>Peserta Tahun Daftar</th>
                    <th>Tanggal Daftar</th>
                     <th>Peserta Judul </th>
                     <th>Penjelasan </th>
                    <th>Dokumen </th>

                    <th colspan="2" style="text-align: center;">Aksi</th>
                </tr>

                <?php { ?>
                    <?php while ($row = mysqli_fetch_array($query)) 
                        { ?>
                        <tr class="danger">
                            <td><?php echo $row['mhs_NPM']; ?></td>
                            <td><?php echo $row['peserta_SEMT']; ?></td>
                            <td><?php echo $row['peserta_THAKD']; ?></td>
                            <td><?php echo $row['peserta_TGLDAFTAR']; ?></td>
                            <td><?php echo $row['peserta_JUDUL']; ?></td>
                            <td><?php echo $row['peserta_PENJELASAN']; ?></td>
                            
                            <td>
                                <?php if($row['peserta_DOKUMEN']==""){
                                     echo "<img src='images_ps/alert.jpg' width='88'/>";} 
                                else 
                                {?>
                                    <img src="images_ps/<?php echo $row['peserta_DOKUMEN']?>" width="88" class="img-responsive"/>
                                <?php } ?>
                                </td>
                                        
                            <td>
                                <a href="editpeserta.php?ubahpeserta=<?php echo $row["mhs_NPM"]?>" class="btn btn-success" title="EDIT">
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
                        </tr>
                    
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