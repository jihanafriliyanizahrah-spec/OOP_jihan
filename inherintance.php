<?php

class pakaian {
    public $merk;

    public function gunakan(){
        echo "pakaian digunakan<br>";
    }
}
class Baju extends pakaian{
    public function cuci(){
        echo "baju dicuci<br>";
    }
}

$Baju1 = new Baju();
$Baju1->merk = "Dior";
echo "merk: $Baju1->merk<br>";;
$Baju1->gunakan();
$Baju1->cuci();

?>