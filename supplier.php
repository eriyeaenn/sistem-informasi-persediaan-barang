<?php require 'inc/core.php';
crud(['m'=>'supplier','title'=>'Supplier','sub'=>'Daftar pemasok barang.','table'=>'supplier',
 'sql'=>"SELECT t.* FROM supplier t",'search'=>['nama','telepon','alamat'],
 'cols'=>[['nama','Nama supplier','bold'],['telepon','Telepon'],['alamat','Alamat']],
 'fields'=>[['k'=>'nama','l'=>'Nama supplier','t'=>'text','req'=>1],['k'=>'telepon','l'=>'Telepon','t'=>'text'],['k'=>'alamat','l'=>'Alamat','t'=>'text']]]);
