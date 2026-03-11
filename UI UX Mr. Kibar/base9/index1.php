<?php
// super global variabel
function cek_data($data){
    if (isset($_GET[$data]) ==true){
        if($_GET[$data] == NULL){
            return 0;
        
    } else {
       return $_GET[$data];
    }
    } else {
        return 0;
    }
}
?>

<html>
    <head>
    </head>
    <body>  
        <h1>Celcius =</h1>
        <h1>Fahrenheit =</h1>
        <h1>Kelvin =</h1>
        <h1>Reamur =</h1>
        <h1>Hasil</h1>  
        <hr>
<form action="" method="get">
    <label>Angka 1</label>
    <input type="number" name="angka1">
    <label>Angka 2</label>
    <input type="number" name="angka2">
    <input type="submit" value="tambah">

</form>    
</body>
</html>