<?php

class siswa{
    private $Nama;
    public function setNama($Nama){
        $this->Nama=$Nama;
     }

    public function getNama(){
        return $this->Nama;
    }
}
   $siswa= new siswa();
   $siswa->setNama("jihan");
   echo $siswa->getNama(); 
   
?>