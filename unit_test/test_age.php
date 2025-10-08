<?php
//File: test_age.php
require_once "validator.php";

//Test case 1: umur valid
try{
    $result = validateAge(25);
    echo "PASS: Umur 25 diterima\n";
}catch (Exception $e){
    echo "FAIL: Umur 25 tidak diterima. Error: ".$e->getMessage(). "\n";
}

try{
    $result = validateName("Ananda");
    echo "PASS: Nama Ananda diterima\n";
}catch (Exception $e){
    echo "FAIL: Nama Ananda tidak diterima. Error: ".$e->getMessage(). "\n";
}

try{
    $result = validateName("");
    echo "PASS: Nama kosong seharusnya tidak diterima\n";
}catch (Exception $e){
    echo "FAIL: kosong tidak diterima. Error: ".$e->getMessage(). "\n";
}