<?php
// super global variabel
function cek_data($data){
    if (isset($_GET[$data]) ==true){
        return $_GET[$data];
    } else {
        return "No data available";
    }
}

function cek_nilai($data) {
    if ($data === null) {
        return "No data available";
    }

    if (!is_numeric($data)) {
        return "No data available";
    }

    if ($data >= 78) {
        return "Anda lulus KKM!";
    } else {
        return "Anda belum lulus KKM.";
    }
}


?>
<html>
<head>
    <title>Cek Nilai USK</title>

</head>
<body>
    <h1><?php echo cek_data("nama"); ?></h1>
  <h1><?php echo cek_data("nilai"); ?></h1>
   <h1><?php echo cek_nilai(cek_data("nilai")); ?></h1>
  <hr>
    <form action="" method="get">
        <label> Nama</label>
        <input type="text" name="nama" >
        <br>
        <label> Nilai</label>
        <input type="number" name="nilai" >
        <br>
        <input type="submit" value="Cek Nilai">
    </form>
</body>
</html>