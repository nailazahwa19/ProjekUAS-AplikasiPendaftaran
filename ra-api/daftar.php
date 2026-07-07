<?php

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Origin, Content-Type, Accept");
header("Access-Control-Allow-Methods: POST, GET, OPTIONS");

if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    exit(0);
}

include "koneksi.php";

$data = json_decode(file_get_contents("php://input"));

$nama_siswa       = $data->nama_siswa;
$tempat_lahir     = $data->tempat_lahir;
$tanggal_lahir    = $data->tanggal_lahir;
$jenis_kelamin    = $data->jenis_kelamin;
$kewarganegaraan  = $data->kewarganegaraan;
$nik              = $data->nik;
$anak_ke          = $data->anak_ke;
$jumlah_saudara   = $data->jumlah_saudara;
$agama            = $data->agama;
$cita_cita        = $data->cita_cita;
$hobi             = $data->hobi;
$imunisasi        = $data->imunisasi;
$no_kk            = $data->no_kk;

$query = mysqli_query($koneksi, "
INSERT INTO siswa(
nama_siswa,
tempat_lahir,
tanggal_lahir,
jenis_kelamin,
kewarganegaraan,
nik,
anak_ke,
jumlah_saudara,
agama,
cita_cita,
hobi,
imunisasi,
no_kk
)
VALUES(
'$nama_siswa',
'$tempat_lahir',
'$tanggal_lahir',
'$jenis_kelamin',
'$kewarganegaraan',
'$nik',
'$anak_ke',
'$jumlah_saudara',
'$agama',
'$cita_cita',
'$hobi',
'$imunisasi',
'$no_kk'
)");

if($query){
    echo json_encode([
        "success" => true,
        "message" => "Data berhasil disimpan"
    ]);
}else{
    echo json_encode([
        "success" => false,
        "message" => mysqli_error($koneksi)
    ]);
}

?>