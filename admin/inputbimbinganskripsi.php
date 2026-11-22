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
        <title>Input Bimbingan</title>
        <link rel="stylesheet" type="text/css" href="css/bootstrap.min.css">
        <link rel="stylesheet"  href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.9/css/select2.min.css">
        <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.13.1/font/bootstrap-icons.min.css">

        
    </head>
    <body>
        <?php
        include("includes/config.php");

        if (isset($_POST["Simpan"])) {
            $dosen_NIDN = $_POST['nidnDOSEN'];
            $mhs_NPM = $_POST['npmMHS'];
            

            $dokumen_bimbingan = $_FILES ['dokumen_bimbingan']['name'];
            $dokumen_tmp = $_FILES['dokumen_bimbingan']['tmp_name'];

            move_uploaded_file($dokumen_tmp,'images_ps/'.$dokumen_bimbingan);

            $tgl_bimbingan = $_POST['tgl_bimbingan'];

            $isi_bimbingan = $_POST['isi_bimbingan'];

            mysqli_query($conn, "insert into bimbinganskripsi values ('$dosen_NIDN', '$mhs_NPM', '$tgl_bimbingan', '$isi_bimbingan', '$dokumen_bimbingan') ");
            header("Location: inputbimbinganskripsi.php");
        }

        /**pencarian daata */
        if(isset($_POST["kirim"]))
        {
            $search = $_POST["search"];
                $query= mysqli_query($conn, "SELECT * FROM bimbinganskripsi, pesertaskripsi, dosen, mahasiswa
                WHERE mahasiswa.mhs_NPM = bimbinganskripsi.mhs_NPM 
                AND pesertaskripsi.mhs_NPM = bimbinganskripsi.mhs_NPM 
                AND bimbinganskripsi.dosen_NIDN = dosen.dosen_NIDN 
                AND bimbinganskripsi.mhs_NPM 
                LIKE '%".$search."%'");

            
        } else
        {
            $query= mysqli_query($conn, "SELECT * FROM bimbinganskripsi, pesertaskripsi, dosen, mahasiswa
                WHERE mahasiswa.mhs_NPM = bimbinganskripsi.mhs_NPM AND pesertaskripsi.mhs_NPM = bimbinganskripsi.mhs_NPM AND bimbinganskripsi.dosen_NIDN = dosen.dosen_NIDN");

        }
        /**end pencarian data */

        $datapeserta = mysqli_query($conn, "select * from pesertaskripsi");
        $datadosen = mysqli_query($conn, "select * from dosen");
        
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
                                cari NPM mahasiswa
                            </option>
                            <?php while ($row = mysqli_fetch_array($datapeserta))
                                 { ?>
                                 <option value="<?php echo $row["mhs_NPM"]?>">
                                    <?php echo $row["mhs_NPM"] ?>
                                    <?php echo $row["peserta_JUDUL"] ?>
                                 </option>
                             <?php } ?>
                        </select>
                    </div>
    </div>

    <div class="row mb-3">
        <label for="nidnDOSEN" class="col-sm-2 col-form-label">NIDN Dosen</label>
        <div class="col-sm-10">
            <select class="form-control" id="nidnDOSEN" name="nidnDOSEN">
                <option>
                    cari NIDN dosen
                </option>
                <?php while ($row = mysqli_fetch_array($datadosen))
                     { ?>
                     <option value="<?php echo $row["dosen_NIDN"]?>">
                        <?php echo $row["dosen_NIDN"] ?>
                        <?php echo $row["dosen_Nama"] ?>
                     </option>
                 <?php } ?>
            </select>
        </div>
    </div>

   
    

    <div class="row mb-3">
        <label for="tgl_bimbingan" class="col-sm-2 col-form-label">Tanggal Bimbingan</label>
        <div class="col-sm-10">
            <input type="date" class="form-control" id="tgl_bimbingan" name="tgl_bimbingan"
            placeholder="Tanggal Bimbingan" required="">
        </div>
    </div>

    <div class="row mb-3">
        <label for="isi_bimbingan" class="col-sm-2 col-form-label">Isi Bimbingan</label>
        <div class="col-sm-10">
            <input type="text" class="form-control" id="isi_bimbingan" name="isi_bimbingan"
            placeholder="Isi Bimbingan" required="">
        </div>
    </div>

    <div class="row mb-3">
        <label for="dokumen_bimbingan" class="col-sm-2 col-form-label">Dokumen Bimbingan</label>
        <div class="col-sm-10">
            <input type="file" class="form-control" id="dokumen_bimbingan" name="dokumen_bimbingan">
        </div>
    </div>

    <div class="form-group row">
        <div class="col-2"></div>
        <div class="col-10">
            <input type="submit" class="btn btn-success" value="Simpan" name="Simpan">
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
                <h1 class="display-5">Daftar Bimbingan Skripsi</h1>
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
                    <th>NIDN Dosen</th>
                    <th>NPM Mahasiswa</th>
                    <th>Peserta Judul</th>
                    <th>Tanggal Bimbingan</th>
                    <th>Isi Bimbingan</th>
                    <th>Dokumen Bimbingan</th>
                    <th colspan="2" style="text-align: center;">Aksi</th>
                </tr>

                <?php { ?>
                    <?php while ($row = mysqli_fetch_array($query)) 
                        { ?>
                        <tr class="danger">
                            <td><?php echo $row['dosen_NIDN']; ?></td>
                            <td><?php echo $row['mhs_NPM']; ?></td>
                            <td><?php echo $row['peserta_JUDUL']; ?></td>
                            <td><?php echo $row['tgl_bimbingan']; ?></td>
                            <td><?php echo $row['isi_bimbingan']; ?></td>
                            <Td>
                                <?php if($row['dokumen_bimbingan']==""){ echo "<img src='images_ps/alert.jpg' width='88'/>";} else {?>
                                    <img src="images_ps/<?php echo $row['dokumen_bimbingan'];?>" width="88" class="img-responsive"/>
                                <?php } ?>  

                                </td>
                            <td>
                                <a href="editbimbinganskripsi.php?ubahbimbinganskripsi=<?php echo $row["mhs_NPM"]?>" class="btn btn-success" title="EDIT">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-pencil-square" viewBox="0 0 16 16">
  <path d="M15.502 1.94a.5.5 0 0 1 0 .706L14.459 3.69l-2-2L13.502.646a.5.5 0 0 1 .707 0l1.293 1.293zm-1.75 2.456-2-2L4.939 9.21a.5.5 0 0 0-.121.196l-.805 2.414a.25.25 0 0 0 .316.316l2.414-.805a.5.5 0 0 0 .196-.12l6.813-6.814z"/>
  <path fill-rule="evenodd" d="M1 13.5A1.5 1.5 0 0 0 2.5 15h11a1.5 1.5 0 0 0 1.5-1.5v-6a.5.5 0 0 0-1 0v6a.5.5 0 0 1-.5.5h-11a.5.5 0 0 1-.5-.5v-11a.5.5 0 0 1 .5-.5H9a.5.5 0 0 0 0-1H2.5A1.5 1.5 0 0 0 1 2.5z"/>
</svg>
                                </td>
                                <td>
                                    <a href="hapusbimbinganskripsi.php?hapusbimbinganskripsi=<?php echo $row["mhs_NPM"]?>" class="btn btn-danger" title="HAPUS">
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