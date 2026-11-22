<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Frontend</title>

    <link rel="stylesheet" type="text/css" href="css/bootstrap.min.css">
</head>

<body>

<?php include "includes/frontmenu.php"; ?>


<div id="carouselExampleCaptions" class="carousel slide" data-bs-ride="carousel">
    <div class="carousel-indicators">
        <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="0" class="active"></button>
        <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="1"></button>
        <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="2"></button>
    </div>

    <div class="carousel-inner">
        <div class="carousel-item active">
            <img src="images_ps/bird2.jpg" class="d-block w-100">
            <div class="carousel-caption d-none d-md-block">
                <h5>Gedung Utama UNTAR</h5>
                <p>Kampus yang strategis di Kota Jakarta Barat</p>
            </div>
        </div>

        <div class="carousel-item">
            <img src="images_ps/bird3.jpg" class="d-block w-100">
        </div>

        <div class="carousel-item">
            <img src="images_ps/bird.jpg" class="d-block w-100">
        </div>
    </div>

    <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="prev">
        <span class="carousel-control-prev-icon"></span>
    </button>

    <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="next">
        <span class="carousel-control-next-icon"></span>
    </button>
</div>


  <?php 
  include("includes/config.php");


/* di list biar nanti gak pusing, jadi cuman ngambil data */

$peserta = mysqli_query($conn,
    "SELECT *
     FROM pesertaskripsi, mahasiswa
     WHERE mahasiswa.mhs_NPM = pesertaskripsi.mhs_NPM"
);


$ujian = mysqli_query($conn,
    "SELECT *
     FROM ujianskripsi, mahasiswa, dosen
     WHERE mahasiswa.mhs_NPM = ujianskripsi.mhs_NPM
     AND dosen.dosen_NIDN = ujianskripsi.dosen_NIDN"
);


$ujianfoto = mysqli_query($conn,
    "SELECT *
     FROM ujianskripsi, pesertaskripsi
     WHERE ujianskripsi.mhs_NPM = pesertaskripsi.mhs_NPM"
);


$ukm_mhs = mysqli_query($conn,
    "SELECT ukmmahasiswa.*, mahasiswa.mhs_Nama, ukm.nama_Ukm
     FROM ukmmahasiswa, mahasiswa, ukm
     WHERE ukmmahasiswa.mhs_NPM = mahasiswa.mhs_NPM
     AND ukmmahasiswa.no_Ukm = ukm.no_Ukm"
);


$ukm = mysqli_query($conn, "SELECT * FROM ukm");


$mhs = mysqli_query($conn, "SELECT * FROM mahasiswa");


$ruangan = mysqli_query($conn, "SELECT * FROM ruang");


$bimbingan = mysqli_query($conn,
    "SELECT bimbinganskripsi.*, mahasiswa.mhs_Nama, dosen.dosen_Nama, pesertaskripsi.peserta_JUDUL
     FROM bimbinganskripsi, mahasiswa, dosen, pesertaskripsi
     WHERE mahasiswa.mhs_NPM = bimbinganskripsi.mhs_NPM
     AND dosen.dosen_NIDN = bimbinganskripsi.dosen_NIDN
     AND pesertaskripsi.mhs_NPM = bimbinganskripsi.mhs_NPM"
);


$dosen = mysqli_query($conn, "SELECT * FROM dosen");
$myself = mysqli_query($conn, "SELECT * FROM myself");

?>



<div class="container mt-5">
    <div class="row">

        <div class="col-md-6">
            <h2 class="mb-4">Daftar Peserta Skripsi</h2>

            <?php while($row = mysqli_fetch_array($peserta)) { ?>
            <div class="card p-3 mb-3 d-flex flex-row">

                <div>
                    <?php if($row['peserta_DOKUMEN'] == "") { ?>
                        <img src="images_ps/alert.jpg" width="140" height="100">
                    <?php } else { ?>
                        <img src="images_ps/<?php echo $row['peserta_DOKUMEN']; ?>" width="140" height="100">
                    <?php } ?>
                </div>

                <div class="ms-3 d-flex flex-column">
                    <h5><?php echo $row['peserta_JUDUL']; ?></h5>
                    <p class="mb-0">
                        Nama : <?php echo $row['mhs_Nama']; ?><br>
                        NPM : <?php echo $row['mhs_NPM']; ?><br>
                        Semester : <?php echo $row['peserta_SEMT']; ?><br>
                        TA : <?php echo $row['peserta_THAKD']; ?><br>
                        Tgl Daftar : <?php echo $row['peserta_TGLDAFTAR']; ?><br>
                        Penjelasan Singkat : <?php echo $row['peserta_PENJELASAN']; ?>
                    </p>
                </div>

            </div>
            <?php } ?>
        </div>


        <div class="col-md-6">
            <h2 class="mb-4">Jadwal Ujian Skripsi</h2>

            <?php while($row = mysqli_fetch_array($ujian)) { ?>
            <div class="card p-3 mb-3 d-flex flex-row">

                <div class="flex-grow-1">
                    <h5><?php echo $row['mhs_Nama']; ?></h5>
                    <strong>NPM:</strong> <?php echo $row['mhs_NPM']; ?><br>
                    <strong>Pembimbing:</strong> <?php echo $row['dosen_Nama']; ?><br>
                </div>

                <div class="text-end">
                    <strong>Tanggal:</strong> <?php echo $row['tanggal_UJIAN']; ?><br>
                    <strong>Jam:</strong> <?php echo $row['jam_UJIAN']; ?><br>
                </div>

            </div>
            <?php } ?>
        </div>

    </div>
</div>

<div class="container mt-5">
    <h2 class="mb-4 text-center">Foto Saat Ujian Skripsi</h2>
    <div class="row g-4">
        <?php while($row = mysqli_fetch_array($ujianfoto)) { ?>
        <div class="col-lg-4 col-md-6 col-sm-12">
            <div class="card p-2">
                <?php if($row['foto_UJIAN'] == "") { ?>
                    <img src="images_ps/alert.jpg" class="card-img-top" style="height:250px;object-fit:cover;">
                <?php } else { ?>
                    <img src="images_ps/<?php echo $row['foto_UJIAN']; ?>" class="card-img-top" style="height:250px;object-fit:cover;">
                <?php } ?>
                <div class="card-body text-center">
                    <h6><?php echo $row['peserta_JUDUL']; ?></h6>
                </div>
            </div>
        </div>
        <?php } ?>


        
        <div class="col-md-4">
            <h4 class="text-center mb-3">UKM Mahasiswa</h4>

            <?php while($row = mysqli_fetch_array($ukm_mhs)) { ?>
            <div class="card p-3 mb-3">
                <strong>NPM:</strong> <?php echo $row['mhs_NPM']; ?><br>
                <strong>Nama:</strong> <?php echo $row['mhs_Nama']; ?><br>
                <strong>UKM:</strong> <?php echo $row['nama_Ukm']; ?><br>
                <strong>Jadwal:</strong> <?php echo $row['jadwal_Ukm']; ?><br>
            </div>
            <?php } ?>
        </div>


        
        <div class="col-md-4">
            <h4 class="text-center mb-3">Daftar UKM</h4>

            <?php while($row = mysqli_fetch_array($ukm)) { ?>
            <div class="card p-3 mb-3">
                <strong>ID:</strong> <?php echo $row['no_Ukm']; ?><br>
                <strong>Nama:</strong> <?php echo $row['nama_Ukm']; ?><br>
            </div>
            <?php } ?>
        </div>

        
        <div class="col-md-4">
            <h4 class="text-center mb-3">Daftar Mahasiswa</h4>

            <?php while($row = mysqli_fetch_array($mhs)) { ?>
            <div class="card p-3 mb-3">
                <strong>NPM:</strong> <?php echo $row['mhs_NPM']; ?><br>
                <strong>Nama:</strong> <?php echo $row['mhs_Nama']; ?><br>
                <strong>Alamat:</strong> <?php echo $row['mhs_Alamat']; ?><br>
                <strong>DOB:</strong> <?php echo $row['mhs_DOB']; ?><br>
                <strong>Keterangan:</strong> <?php echo $row['mhs_Ket']; ?><br>
            </div>
            <?php } ?>
        </div>
       
        <div class="row mt-5">
            <div class="col-sm-4">
                <h4 class="text-center mb-3">Daftar Ruangan</h4>

                <?php while($row = mysqli_fetch_array($ruangan)) { ?>
                <div class="card p-3 mb-3">
                    <strong>ID Ruang:</strong> <?php echo $row['no_Ruang']; ?><br>
                    <strong>Tanggal:</strong> <?php echo $row['tgl_Ujian']; ?><br>
                    <strong>Jam:</strong> <?php echo $row['jam_Mulai']; ?><br>
                    <strong>Keterangan:</strong> <?php echo $row['Keterangan']; ?><br>
                </div>
                <?php } ?>
            </div>

            <div class="col-sm-8">
                <h4 class="text-center mb-3">Daftar Bimbingan Skripsi</h4>

                <?php while($row = mysqli_fetch_array($bimbingan)) { ?>
                <div class="card p-3 mb-3">
                    <strong>NIDN:</strong> <?php echo $row['dosen_NIDN']; ?><br>
                    <strong>Dosen:</strong> <?php echo $row['dosen_Nama']; ?><br><br>

                    <strong>NPM:</strong> <?php echo $row['mhs_NPM']; ?><br>
                    <strong>Mahasiswa:</strong> <?php echo $row['mhs_Nama']; ?><br>
                    <strong>Judul:</strong> <?php echo $row['peserta_JUDUL']; ?><br><br>

                    <strong>Tanggal:</strong> <?php echo $row['tgl_bimbingan']; ?><br>
                    <strong>Isi:</strong> <?php echo $row['isi_bimbingan']; ?><br><br>

                    <?php if($row['dokumen_bimbingan']=="") { ?>
                        <img src="images_ps/alert.jpg" width="120">
                    <?php } else { ?>
                        <img src="images_ps/<?php echo $row['dokumen_bimbingan']; ?>" width="120">
                    <?php } ?>
                </div>
                <?php } ?>



                <div class="row">
                    <div class="col-sm-8">
                        <h4 class="text-center mb-3">Daftar Dosen</h4>

                        <?php while($row = mysqli_fetch_array($dosen)) { ?>
                        <div class="card p-3 mb-3">
                            <strong>NIDN:</strong> <?php echo $row['dosen_NIDN']; ?><br>
                            <strong>NIK:</strong> <?php echo $row['dosen_NIK']; ?><br>
                            <strong>Nama:</strong> <?php echo $row['dosen_Nama']; ?><br>
                            <strong>Keterangan:</strong> <?php echo $row['dosen_Ket']; ?><br>
                        </div>
                        <?php } ?>
                    </div>

                    <div class="col-sm-4">
                        <h4 class="text-center mb-3">Data Diri (Myself)</h4>

                        <?php while($row = mysqli_fetch_array($myself)) { ?>
                        <div class="card p-3 mb-3 d-flex flex-column align-items-center">

                            <?php if($row['foto']=="") { ?>
                                <img src="images_ps/alert.jpg" width="150" class="rounded mb-3">
                            <?php } else { ?>
                                <img src="images_ps/<?php echo $row['foto']; ?>" width="150" class="rounded mb-3">
                            <?php } ?>

                            <p class="text-center m-0">
                                <strong>NPM:</strong> <?php echo $row['NPM']; ?><br>
                                <strong>Nama:</strong> <?php echo $row['nama']; ?><br>
                                <strong>Kelas:</strong> <?php echo $row['kelas']; ?><br>
                            </p>

                        </div>
                        <?php } ?>
                    </div>

                </div>

            </div>

        </div>

    </div>
</div>


<script type="text/javascript" src="js/bootstrap.bundle.min.js"></script>
</body>
</html>
