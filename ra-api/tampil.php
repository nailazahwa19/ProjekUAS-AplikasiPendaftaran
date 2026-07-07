<?php

header("Access-Control-Allow-Origin: *");

include "koneksi.php";

$data = [];

$query = mysqli_query(
$conn,
"SELECT * FROM siswa ORDER BY id DESC"
);

while($row = mysqli_fetch_assoc($query)){
    $data[] = $row;
}

echo json_encode($data);

?>