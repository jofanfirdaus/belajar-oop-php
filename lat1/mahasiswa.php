<?php
class Mahasiswa
{
    public $nim;
    public $nama;
    public $mataKuliah;

    public function setData($nim, $nama, $mataKuliah)
    {
        $this->nim = $nim;
        $this->nama = $nama;
        $this->mataKuliah = $mataKuliah;
    }
}
?>