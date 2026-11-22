<?php
session_start();
$_SESSION ["admin_USER"];
unset($_SESSION["admin_USER"]);

session_unset(); /* session unset hanya ,menghapus
sesi untuk penggunaan
    sesi ini masih ada di komputer pengguna
    dengan menggunakan session unsert, variabel
    masih ada
*/
session_destroy(); /* smeghapus file session dari server*/

header ("location:login.php");
?>