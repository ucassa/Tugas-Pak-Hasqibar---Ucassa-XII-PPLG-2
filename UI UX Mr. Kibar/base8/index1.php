<?php

function angka1 (){
echo 17;}
function angka2 (){
    return 17;
}

function angka3 ($data){
    echo "<br>";
    echo "data ku = ", $data;
    }
$umur = 17;
if (angka1() >=17){
    echo "dapat KTP";

}else {
    echo "Tidak mendapatkan KTP";
}
angka3("tolong aku hamil");
?>