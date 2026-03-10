<?php 
include "Mahasiswa.php"; 

    $mahasiswaTI = new Mahasiswa(); 
    $mahasiswaTI->setData('A11.2000.00001', 'Fulan', 'Teknik Informatika'); 
    $mahasiswaTI->tampilData();

    $mahasiswaSI = new Mahasiswa();
    $mahasiswaSI->setData('A12.2000.00002', 'Junior', 'Sistem Informasi');
    $mahasiswaSI->tampilData();
?>