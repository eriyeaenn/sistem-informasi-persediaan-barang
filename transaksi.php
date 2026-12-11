<?php
/* PERBAIKAN HOSTING (InfinityFree gratis): user MySQL di sini tidak punya hak
   TRIGGER, jadi 2 trigger stok di file SQL gagal dibuat saat import.
   Sebagai gantinya, perubahan stok dilakukan langsung di file ini
   (saat mencatat dan menghapus transaksi). Jangan pakai file ini bersamaan
   dengan trigger aktif — stok akan terhitung dua kali.
   PERBAIKAN 11 Des 2026: simpan/hapus dibungkus try/catch supaya galat
   database tampil sebagai pesan biasa, bukan halaman putih; isian form
   yang gagal validasi tidak hilang (disimpan di session lalu dipakai lagi). */
require 'inc/core.php';need('transaksi.lihat');check();
if($_SERVER['REQUEST_METHOD']==='POST'){
 if(($_POST['do']??'')==='del'){need('transaksi.hapus');$id=(int)$_POST['id'];
  try{
  $pdo->beginTransaction();$t=q('SELECT * FROM transaksi_stok WHERE id=?',[$id])->fetch();
  $b=$t?q('SELECT stok FROM barang WHERE id=? FOR UPDATE',[$t['barang_id']])->fetchColumn():0;
  if(!$t)flash('Transaksi tidak ditemukan.','err');
  elseif($t['tipe']==='masuk'&&$b<$t['jumlah']){flash('Gagal: stok akan menjadi negatif.','err');}
  else{q('DELETE FROM transaksi_stok WHERE id=?',[$id]);q('UPDATE barang SET stok=stok+? WHERE id=?',[$t['tipe']==='masuk'?-$t['jumlah']:$t['jumlah'],$t['barang_id']]);logact('Hapus transaksi','ID '.$id);flash('Transaksi dihapus, stok dikoreksi.');}
  $pdo->commit();
  }catch(PDOException $x){if($pdo->inTransaction())$pdo->rollBack();flash('Gagal menghapus transaksi.','err');}
  go('transaksi.php');}
 need('transaksi.tambah');$bid=(int)$_POST['barang_id'];$tp=$_POST['tipe']==='keluar'?'keluar':'masuk';$j=(int)$_POST['jumlah'];$tg=$_POST['tanggal']?:date('Y-m-d');
 $tf=['barang_id'=>$bid,'tipe'=>$tp,'jumlah'=>$_POST['jumlah']??'','tanggal'=>$tg,'keterangan'=>trim($_POST['keterangan']??'')];
 try{
 $pdo->beginTransaction();$b=q('SELECT nama,stok FROM barang WHERE id=? FOR UPDATE',[$bid])->fetch();
 if(!$b||$j<1){flash('Data transaksi tidak valid.','err');$pdo->rollBack();$_SESSION['tf']=$tf;go('transaksi.php?act=form');}
 if($tp==='keluar'&&$j>$b['stok']){flash('Stok tidak cukup. Sisa stok '.$b['stok'].'.','err');$pdo->rollBack();$_SESSION['tf']=$tf;go('transaksi.php?act=form');}
 q('INSERT INTO transaksi_stok(tanggal,barang_id,tipe,jumlah,keterangan,user_id) VALUES(?,?,?,?,?,?)',[$tg,$bid,$tp,$j,trim($_POST['keterangan']),user()['id']]);
 q('UPDATE barang SET stok=stok+? WHERE id=?',[$tp==='masuk'?$j:-$j,$bid]);
 $pdo->commit();$st=q('SELECT stok,stok_min FROM barang WHERE id=?',[$bid])->fetch();logact('Transaksi '.$tp,$b['nama'].' x'.$j);flash('Transaksi berhasil dicatat.'.($tp==='keluar'&&$st&&$st['stok']<=$st['stok_min']?' Peringatan: stok '.$b['nama'].' menipis (sisa '.$st['stok'].', minimum '.$st['stok_min'].').':''));
 }catch(PDOException $x){if($pdo->inTransaction())$pdo->rollBack();$_SESSION['tf']=$tf;flash('Gagal menyimpan transaksi.','err');go('transaksi.php?act=form');}
 go('transaksi.php');}
if(($_GET['act']??'')==='form'){need('transaksi.tambah');$fv=$_SESSION['tf']??[];unset($_SESSION['tf']);top('Catat transaksi','Stok barang diperbarui otomatis saat transaksi disimpan.');
 echo '<div class="card pad formcard"><form method="post"><input type="hidden" name="t" value="'.csrf().'"><label>Barang<select name="barang_id">';
 foreach(q('SELECT id,nama,stok FROM barang ORDER BY nama')->fetchAll() as $b)echo '<option value="'.$b['id'].'"'.(($fv['barang_id']??0)==$b['id']?' selected':'').'>'.e($b['nama']).' (stok '.$b['stok'].')</option>';
 echo '</select></label><label>Tipe<select name="tipe"><option value="masuk"'.(($fv['tipe']??'masuk')==='masuk'?' selected':'').'>Barang masuk</option><option value="keluar"'.(($fv['tipe']??'')==='keluar'?' selected':'').'>Barang keluar</option></select></label><label>Jumlah<input type="number" name="jumlah" min="1" required value="'.e($fv['jumlah']??'').'"></label><label>Tanggal<input type="date" name="tanggal" value="'.e($fv['tanggal']??date('Y-m-d')).'" required></label><label>Keterangan<input name="keterangan" placeholder="Contoh: restok bulanan" value="'.e($fv['keterangan']??'').'"></label>
 <div class="row"><a class="btn" href="transaksi.php">Batal</a><button class="btn p">Simpan</button></div></form></div>';bottom();exit;}
$qq=trim($_GET['q']??'');$tp=$_GET['tipe']??'';$p=max(1,(int)($_GET['p']??1));$w=[];$a=[];
if($qq!==''){$w[]='(b.nama LIKE ? OR t.keterangan LIKE ?)';$a[]="%$qq%";$a[]="%$qq%";}
if(in_array($tp,['masuk','keluar'])){$w[]='t.tipe=?';$a[]=$tp;}
$sql='FROM transaksi_stok t JOIN barang b ON b.id=t.barang_id JOIN users u ON u.id=t.user_id'.($w?' WHERE '.implode(' AND ',$w):'');
if(isset($_GET['export']))csvout('transaksi',['ID','Tanggal','Barang','Tipe','Jumlah','Keterangan','Petugas'],array_map('array_values',q("SELECT t.id,t.tanggal,b.nama AS barang,t.tipe,t.jumlah,t.keterangan,u.nama AS petugas $sql ORDER BY t.id DESC",$a)->fetchAll()));
$n=(int)q("SELECT COUNT(*) $sql",$a)->fetchColumn();$rows=q("SELECT t.*,b.nama barang,u.nama petugas $sql ORDER BY t.id DESC LIMIT 10 OFFSET ".(($p-1)*10),$a)->fetchAll();
top('Transaksi stok','Riwayat barang masuk dan keluar. Stok berubah otomatis.',can('transaksi.tambah')?'<a class="btn p" href="transaksi.php?act=form">+ Catat transaksi</a>':'');
echo '<div class="card"><form class="tools" method="get"><div class="bar"><input class="srch" type="search" name="q" value="'.e($qq).'" placeholder="Cari barang atau keterangan..."><select name="tipe" onchange="this.form.submit()"><option value="">Semua tipe</option><option value="masuk"'.($tp==='masuk'?' selected':'').'>Masuk</option><option value="keluar"'.($tp==='keluar'?' selected':'').'>Keluar</option></select><button class="btn">Cari</button></div><a class="btn" href="?'.e(http_build_query(array_merge($_GET,['export'=>1]))).'">Ekspor CSV</a></form><div class="wrap">';
if(!$rows)echo '<div class="empty">Belum ada transaksi.</div>';else{echo '<table><tr><th>Tanggal</th><th>Barang</th><th>Tipe</th><th class="num">Jumlah</th><th>Keterangan</th><th>Petugas</th><th></th></tr>';
 foreach($rows as $r)echo '<tr><td>'.tgl($r['tanggal']).'</td><td><b>'.e($r['barang']).'</b></td><td>'.badge(ucfirst($r['tipe'])).'</td><td class="num">'.$r['jumlah'].'</td><td>'.e($r['keterangan']).'</td><td>'.e($r['petugas']).'</td><td class="act">'.(can('transaksi.hapus')?delform($r['id']):'').'</td></tr>';echo '</table>';}
echo '</div>'.pager($n,$p).'</div>';bottom();
