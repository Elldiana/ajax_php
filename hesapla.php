<?php

header('Content-Type: application/json');

$fiyat = $_POST['fiyat'] ?? 0;
$fiyat=floatval($fiyat);

$kdvOrani = 1.18;
$yeniFiyat = $fiyat * $kdvOrani;

$paket = [
    "sonuc"=>"Yeni Fiyat",
    "mesaj"=>"İşlem Başarılı",
];
echo json_encode($paket);

?>