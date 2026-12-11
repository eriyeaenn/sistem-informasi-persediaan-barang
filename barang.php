<?php
/* INTEGRASI DATA MASTER <-> TRANSAKSI (hosting InfinityFree):
   Setiap perubahan stok di data master Barang sekarang dicatat otomatis
   sebagai transaksi di transaksi_stok, supaya riwayat mutasi lengkap:
   - Barang baru dengan stok awal > 0  -> transaksi "masuk" sebesar stok awal.
   - Ubah stok (mis. 40 -> 50)        -> transaksi "masuk" 10;
     sebaliknya (40 -> 30)             -> transaksi "keluar" 10.
   - Stok tidak berubah -> tidak ada transaksi yang dicatat.
   Catatan: baris transaksi di sini HANYA catatan riwayat, stok barang TIDAK
   diubah lagi oleh kode ini (stok sudah diset dari form master). Kalau di
   database masih ada trigger trg_stok_after_insert yang aktif (mis. XAMPP
   lokal), trigger itu ikut mengubah stok saat baris transaksi disisipkan,
   jadi stok dikembalikan ke nilai form supaya tidak terhitung dua kali.
   Di InfinityFree trigger itu tidak ada, jadi tidak ada yang dikoreksi.
   Hapus barang: riwayat transaksinya ikut dihapus, supaya barang yang sudah
   punya riwayat tetap bisa dihapus (CRUD). */
require 'inc/core.php';
$stok_lama=0;
crud(['m'=>'barang','title'=>'Barang','sub'=>'Kelola data barang dan pantau status stoknya.','table'=>'barang',
 'sql'=>"SELECT t.*,k.nama kategori,s.nama supplier,CASE WHEN t.stok<=0 THEN 'Habis' WHEN t.stok<=t.stok_min THEN 'Menipis' ELSE 'Aman' END status FROM barang t JOIN kategori k ON k.id=t.kategori_id JOIN supplier s ON s.id=t.supplier_id",
 'search'=>['kode','nama','kategori','supplier'],'filter'=>['col'=>'kategori_id','label'=>'Semua kategori','ref'=>['kategori','nama']],
 'cols'=>[['kode','Kode','bold'],['nama','Nama barang'],['kategori','Kategori'],['supplier','Supplier'],['stok','Stok','n'],['stok_min','Stok min.','n'],['harga','Harga','rp'],['status','Status','badge']],
 'fields'=>[['k'=>'kode','l'=>'Kode barang (otomatis)','t'=>'text','req'=>1,'def'=>function(){$m=q("SELECT MAX(CAST(SUBSTRING(kode,5) AS UNSIGNED)) FROM barang WHERE kode LIKE 'BRG-%'")->fetchColumn();return sprintf('BRG-%03d',(int)$m+1);}],['k'=>'nama','l'=>'Nama barang','t'=>'text','req'=>1],['k'=>'kategori_id','l'=>'Kategori','t'=>'select','ref'=>['kategori','nama']],['k'=>'supplier_id','l'=>'Supplier','t'=>'select','ref'=>['supplier','nama']],['k'=>'stok','l'=>'Stok','t'=>'number','req'=>1],['k'=>'stok_min','l'=>'Stok minimum','t'=>'number','req'=>1],['k'=>'harga','l'=>'Harga satuan (Rp)','t'=>'number','req'=>1]],
 'before_save'=>function($id,$v,$baru)use(&$stok_lama){$stok_lama=$baru?0:(int)q('SELECT stok FROM barang WHERE id=?',[$id])->fetchColumn();},
 'after_save'=>function($id,$v,$baru)use(&$stok_lama){
  $d=(int)$v['stok']-$stok_lama;if(!$d)return;
  try{
   q('INSERT INTO transaksi_stok(tanggal,barang_id,tipe,jumlah,keterangan,user_id) VALUES(?,?,?,?,?,?)',[date('Y-m-d'),$id,$d>0?'masuk':'keluar',abs($d),$baru?'Stok awal barang baru':'Penyesuaian stok dari data master',user()['id']]);
   $ada=q("SELECT COUNT(*) FROM information_schema.TRIGGERS WHERE TRIGGER_SCHEMA=DATABASE() AND TRIGGER_NAME='trg_stok_after_insert' AND EVENT_OBJECT_TABLE='transaksi_stok'")->fetchColumn();
   if($ada)q('UPDATE barang SET stok=stok+? WHERE id=?',[-$d,$id]);
  }catch(PDOException $x){/* pencatatan riwayat gagal: stok master tetap tersimpan */}
 },
 'before_del'=>function($id){q('DELETE FROM transaksi_stok WHERE barang_id=?',[$id]);}]);
