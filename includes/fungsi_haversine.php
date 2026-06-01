<?php

function hitungJarakHaversine($latDepot, $lngDepot, $latTujuan, $lngTujuan)
{
    $radiusBumi = 6371;

    $dLat = deg2rad($latTujuan - $latDepot);
    $dLng = deg2rad($lngTujuan - $lngDepot);

    $a = sin($dLat / 2) * sin($dLat / 2) +
         cos(deg2rad($latDepot)) * cos(deg2rad($latTujuan)) *
         sin($dLng / 2) * sin($dLng / 2);

    $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

    return $radiusBumi * $c;
}

function dataDepotOlivia()
{
    return [
        'nama' => 'Depot Air Minum Olivia',
        'alamat' => 'H2QG+9R Gandoang, Kabupaten Bogor, Jawa Barat',
        'telepon' => '081319396365',
        'plus_code' => 'H2QG+9R',
        'latitude' => -6.4115625,
        'longitude' => 107.0270625
    ];
}

function hitungOngkir($jarakKm)
{
    if($jarakKm <= 0){
        return 0;
    }

    if($jarakKm <= 4){
        return 7000;
    }

    return 7000 + (ceil($jarakKm - 4) * 2000);
}

function formatRupiah($angka)
{
    return 'Rp ' . number_format($angka, 0, ',', '.');
}

?>
