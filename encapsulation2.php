<?php

class rekening{
    private $saldo = 0;
    public function tambahSaldo($jumlah){
        if($jumlah>0){
            $this->saldo+=$jumlah;
        }
    }
    public function getSaldo(){
        return $this->saldo;
    }
}

$rekening = new rekening();
$rekening->tambahSaldo(100000);
echo $rekening->getSaldo();
?>