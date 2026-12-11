<?php require 'inc/core.php';
crud(['m'=>'kategori','title'=>'Kategori','sub'=>'Pengelompokan barang.','table'=>'kategori',
 'sql'=>"SELECT t.*,(SELECT COUNT(*) FROM barang b WHERE b.kategori_id=t.id) jml FROM kategori t",'search'=>['nama','keterangan'],
 'cols'=>[['nama','Nama kategori','bold'],['keterangan','Keterangan'],['jml','Jumlah barang','n']],
 'fields'=>[['k'=>'nama','l'=>'Nama kategori','t'=>'text','req'=>1],['k'=>'keterangan','l'=>'Keterangan','t'=>'text']]]);
