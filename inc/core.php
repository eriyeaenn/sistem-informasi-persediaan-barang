<?php
/* ===== Konfigurasi database (XAMPP default) ===== */
const DB_HOST='localhost',DB_NAME='db_persediaan_barang',DB_USER='root',DB_PASS=''; // <-- isi dengan kredensial MySQL Anda
date_default_timezone_set('Asia/Jakarta');
session_start();
try{$pdo=new PDO('mysql:host='.DB_HOST.';dbname='.DB_NAME.';charset=utf8mb4',DB_USER,DB_PASS,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]);$pdo->exec("SET time_zone = '+07:00'");}
catch(PDOException $x){die('<h3>Database belum siap</h3><p>Nyalakan MySQL di XAMPP, lalu import <code>database/db_persediaan_barang.sql</code> lewat phpMyAdmin.</p>');}

/* ===== Helper ===== */
function e($v){return htmlspecialchars((string)$v,ENT_QUOTES,'UTF-8');}
function rp($n){return 'Rp '.number_format((float)$n,0,',','.');}
function tgl($d){return $d?date('d M Y',strtotime($d)):'-';}
function q($sql,$p=[]){global $pdo;$s=$pdo->prepare($sql);$s->execute($p);return $s;}
function go($u){header('Location: '.$u);exit;}
function flash($m,$t='ok'){$_SESSION['f']=[$m,$t];}
function csrf(){return $_SESSION['t']??($_SESSION['t']=bin2hex(random_bytes(16)));}
function check(){if($_SERVER['REQUEST_METHOD']==='POST'&&!hash_equals(csrf(),$_POST['t']??'')){http_response_code(400);die('Token tidak valid. Muat ulang halaman.');}}
function user(){return $_SESSION['u']??null;}
function can($k){static $c=null;if($c===null)$c=user()?q('SELECT CONCAT(p.modul,".",p.aksi) FROM role_permissions rp JOIN permissions p ON p.id=rp.permission_id WHERE rp.role_id=?',[user()['role_id']])->fetchAll(PDO::FETCH_COLUMN):[];return in_array($k,$c,true);}
function need($k=''){if(!user())go('login.php');if($k&&!can($k)){http_response_code(403);flash('Anda tidak memiliki akses ke fitur tersebut.','err');go('index.php');}}
function logact($a,$d=''){if(user())q('INSERT INTO log_aktivitas(user_id,aksi,detail,waktu) VALUES(?,?,?,?)',[user()['id'],$a,$d,date('Y-m-d H:i:s')]);}
function badge($s){$c=['Aman'=>'ok','Masuk'=>'ok','Menipis'=>'warn','Keluar'=>'warn','Habis'=>'bad'];return '<span class="b '.($c[$s]??'gray').'">'.e($s).'</span>';}
function pager($n,$p,$per=10){$pg=max(1,(int)ceil($n/$per));$qs=$_GET;unset($qs['p']);$u=fn($i)=>'?'.http_build_query($qs+['p'=>$i]);
 return '<div class="pg"><span>'.($n?'Menampilkan '.(($p-1)*$per+1).'-'.min($p*$per,$n).' dari '.$n:'0 data').'</span><div class="bar"><a class="btn s'.($p<2?' off':'').'" href="'.$u($p-1).'">Sebelumnya</a><span>'.$p.' / '.$pg.'</span><a class="btn s'.($p>=$pg?' off':'').'" href="'.$u($p+1).'">Berikutnya</a></div></div>';}
function delform($id,$extra=''){return '<form method="post" class="inl" onsubmit="return confirm(\'Hapus data ini? Tindakan tidak dapat dibatalkan.\')"><input type="hidden" name="t" value="'.csrf().'"><input type="hidden" name="do" value="del"><input type="hidden" name="id" value="'.(int)$id.'">'.$extra.'<button class="btn s d">Hapus</button></form>';}
function csvout($name,$head,$rows){header('Content-Type: text/csv; charset=utf-8');header("Content-Disposition: attachment; filename=$name.csv");echo "\xEF\xBB\xBF";$o=fopen('php://output','w');fputcsv($o,$head);foreach($rows as $r)fputcsv($o,$r);exit;}

/* ===== Layout ===== */
function top($title,$sub='',$actions=''){
 need();$u=user();
 $menu=['Utama'=>[['index.php','Ringkasan','','home']],'Data master'=>[['barang.php','Barang','barang.lihat','box'],['kategori.php','Kategori','kategori.lihat','tag'],['supplier.php','Supplier','supplier.lihat','truck']],'Operasional'=>[['transaksi.php','Transaksi stok','transaksi.lihat','swap'],['laporan.php','Laporan stok','laporan.lihat','doc']],'Administrasi'=>[['pengguna.php','Pengguna','pengguna.lihat','users'],['rbac.php','Hak akses','rbac.lihat','shield'],['log.php','Log aktivitas','log.lihat','clock'],['backup.php','Backup database','pengguna.lihat','doc']]];
 $cur=basename($_SERVER['SCRIPT_NAME']);$ini=strtoupper(implode('',array_map(fn($w)=>$w[0],array_slice(explode(' ',$u['nama']),0,2))));
 echo '<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>'.e($title).' - Persediaan Barang</title><link rel="stylesheet" href="assets/css/style.css"></head><body>
<svg width="0" height="0" style="position:absolute"><defs>
<symbol id="home" viewBox="0 0 24 24"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></symbol>
<symbol id="box" viewBox="0 0 24 24"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><polyline points="3.27 6.96 12 12.01 20.73 6.96"/><line x1="12" y1="22.08" x2="12" y2="12"/></symbol>
<symbol id="tag" viewBox="0 0 24 24"><path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"/><line x1="7" y1="7" x2="7.01" y2="7"/></symbol>
<symbol id="truck" viewBox="0 0 24 24"><rect x="1" y="3" width="15" height="13"/><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></symbol>
<symbol id="swap" viewBox="0 0 24 24"><polyline points="17 1 21 5 17 9"/><path d="M3 11V9a4 4 0 0 1 4-4h14"/><polyline points="7 23 3 19 7 15"/><path d="M21 13v2a4 4 0 0 1-4 4H3"/></symbol>
<symbol id="doc" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></symbol>
<symbol id="users" viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></symbol>
<symbol id="shield" viewBox="0 0 24 24"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></symbol>
<symbol id="clock" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></symbol>
<symbol id="alert" viewBox="0 0 24 24"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></symbol>
<symbol id="coin" viewBox="0 0 24 24"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></symbol>
</defs></svg>
<div class="app"><aside id="sb"><div class="brand"><div class="logo">P</div><div>Persediaan Barang<small>Sistem Informasi Inventori</small></div></div>';
 foreach($menu as $g=>$items){$v=array_filter($items,fn($i)=>!$i[2]||can($i[2]));if(!$v)continue;echo '<div class="grp">'.$g.'</div>';
  foreach($v as $i)echo '<a href="'.$i[0].'" class="'.($cur===$i[0]?'on':'').'"><svg class="ico"><use href="#'.$i[3].'"/></svg>'.$i[1].'</a>';}
 echo '</aside><div class="content"><div class="top"><div class="bar"><button class="btn s menu" onclick="document.getElementById(\'sb\').classList.toggle(\'open\')">Menu</button><span class="date">'.date('d F Y').'</span></div>
<details class="user"><summary class="chip"><div class="av">'.e($ini).'</div><span>'.e($u['nama']).'<small>'.e($u['role']).'</small></span></summary><div class="dd"><a href="profil.php">Profil &amp; password</a><a href="logout.php" style="color:var(--bad)">Keluar</a></div></details></div><main>';
 if(!empty($_SESSION['f'])){[$m,$t]=$_SESSION['f'];unset($_SESSION['f']);echo '<div class="flash '.$t.'" role="status">'.e($m).'</div>';}
 echo '<div class="head"><div><h2>'.e($title).'</h2>'.($sub?'<p class="sub">'.e($sub).'</p>':'').'</div><div class="bar nop">'.$actions.'</div></div>';
}
function bottom(){echo '</main></div></div></body></html>';}

/* ===== Mesin CRUD generik ===== */
function crud($c){
 global $pdo;$m=$c['m'];need("$m.lihat");check();$id=(int)($_GET['id']??0);$T=$c['table'];
 if($_SERVER['REQUEST_METHOD']==='POST'){
  if(($_POST['do']??'')==='del'){need("$m.hapus");$d=(int)$_POST['id'];
   try{if(!empty($c['before_del']))$c['before_del']($d);q("DELETE FROM $T WHERE id=?",[$d]);logact('Hapus '.$c['title'],"ID $d");flash('Data berhasil dihapus.');}
   catch(PDOException $x){flash('Data tidak dapat dihapus karena masih dipakai data lain.','err');}
   catch(Exception $x){flash($x->getMessage(),'err');}
   go("$m.php");}
  $id=(int)($_POST['id']??0);need($m.($id?'.ubah':'.tambah'));$v=[];
  foreach($c['fields'] as $f){$x=trim($_POST[$f['k']]??'');
   if($f['t']==='password'){if($x===''){if($id)continue;flash('Password wajib diisi.','err');go("$m.php?act=form");}if(strlen($x)<6){flash('Password minimal 6 karakter.','err');go("$m.php?act=form&id=$id");}$x=password_hash($x,PASSWORD_DEFAULT);}
   elseif(!empty($f['req'])&&$x===''){flash($f['l'].' wajib diisi.','err');go("$m.php?act=form&id=$id");}
   $v[$f['k']]=$x;}
  if(!empty($c['validate'])&&($err=$c['validate']($v,$id))){flash($err,'err');go("$m.php?act=form&id=$id");}
  try{$baru=!$id;if(!empty($c['before_save']))$c['before_save']($id,$v,$baru);
   if($id){q("UPDATE $T SET ".implode(',',array_map(fn($k)=>"$k=?",array_keys($v)))." WHERE id=?",[...array_values($v),$id]);}
   else{q("INSERT INTO $T(".implode(',',array_keys($v)).") VALUES(".implode(',',array_fill(0,count($v),'?')).")",array_values($v));$id=(int)$pdo->lastInsertId();}
   if(!empty($c['after_save']))$c['after_save']($id,$v,$baru);
   logact(($baru?'Tambah ':'Ubah ').$c['title'],reset($v)==''?'':(string)reset($v));flash('Data berhasil disimpan.');go("$m.php");}
  catch(PDOException $x){flash($x->getCode()=='23000'?'Data duplikat (kode/username sudah dipakai) atau relasi tidak valid.':'Gagal menyimpan data.','err');go("$m.php?act=form&id=$id");}
 }
 if(($_GET['act']??'')==='form'){need($m.($id?'.ubah':'.tambah'));$r=$id?q("SELECT * FROM $T WHERE id=?",[$id])->fetch():[];
  top(($id?'Ubah ':'Tambah ').$c['title'],$c['sub']);
  echo '<div class="card pad formcard"><form method="post"><input type="hidden" name="t" value="'.csrf().'"><input type="hidden" name="id" value="'.$id.'">';
  foreach($c['fields'] as $f){$val=$f['t']==='password'?'':($r[$f['k']]??'');if($val===''&&!$id&&isset($f['def']))$val=is_callable($f['def'])?$f['def']():$f['def'];echo '<label>'.e($f['l']);
   if($f['t']==='select'){echo '<select name="'.$f['k'].'" required>';foreach(q("SELECT id,{$f['ref'][1]} n FROM {$f['ref'][0]} ORDER BY n")->fetchAll() as $o)echo '<option value="'.$o['id'].'"'.($o['id']==$val?' selected':'').'>'.e($o['n']).'</option>';echo '</select>';}
   else echo '<input name="'.$f['k'].'" type="'.$f['t'].'" value="'.e($val).'" '.(!empty($f['req'])&&!($f['t']==='password'&&$id)?'required':'').($f['t']==='number'?' min="0"':'').($f['t']==='password'&&$id?' placeholder="Kosongkan jika tidak diubah"':'').'>';
   echo '</label>';}
  echo '<div class="row"><a class="btn" href="'.$m.'.php">Batal</a><button class="btn p">Simpan</button></div></form></div>';bottom();return;}
 /* daftar */
 $qq=trim($_GET['q']??'');$p=max(1,(int)($_GET['p']??1));$w=[];$a=[];
 if($qq!==''){$w[]='('.implode(' OR ',array_map(fn($s)=>"$s LIKE ?",$c['search'])).')';foreach($c['search'] as $_)$a[]="%$qq%";}
 $fl=$c['filter']??null;$fv=(int)($_GET['f']??0);if($fl&&$fv){$w[]=$fl['col'].'=?';$a[]=$fv;}
 $sql="SELECT * FROM ({$c['sql']}) x".($w?' WHERE '.implode(' AND ',$w):'');
 $cols=array_filter($c['cols'],fn($k)=>true);
 if(isset($_GET['export'])){$rows=q("$sql ORDER BY id DESC",$a)->fetchAll();csvout($m,array_column($cols,1),array_map(fn($r)=>array_map(fn($k)=>$r[$k[0]],$cols),$rows));}
 $n=(int)q("SELECT COUNT(*) FROM ($sql) y",$a)->fetchColumn();$rows=q("$sql ORDER BY id DESC LIMIT 10 OFFSET ".(($p-1)*10),$a)->fetchAll();
 top($c['title'],$c['sub'],(can("$m.tambah")?'<a class="btn p" href="'.$m.'.php?act=form">+ Tambah</a>':''));
 echo '<div class="card"><form class="tools" method="get"><div class="bar"><input class="srch" type="search" name="q" value="'.e($qq).'" placeholder="Cari '.e(strtolower($c['title'])).'...">';
 if($fl){echo '<select name="f" onchange="this.form.submit()"><option value="0">'.e($fl['label']).'</option>';foreach(q("SELECT id,{$fl['ref'][1]} n FROM {$fl['ref'][0]} ORDER BY n")->fetchAll() as $o)echo '<option value="'.$o['id'].'"'.($o['id']==$fv?' selected':'').'>'.e($o['n']).'</option>';echo '</select>';}
 echo '<button class="btn">Cari</button></div><a class="btn" href="?'.e(http_build_query(array_merge($_GET,['export'=>1]))).'">Ekspor CSV</a></form><div class="wrap">';
 if(!$rows)echo '<div class="empty">'.($qq||$fv?'Tidak ada hasil untuk pencarian ini.':'Belum ada data.').'</div>';
 else{echo '<table><tr>';foreach($cols as $k)echo '<th class="'.(($k[2]??'')==='rp'||($k[2]??'')==='n'?'num':'').'">'.e($k[1]).'</th>';echo '<th></th></tr>';
  foreach($rows as $r){echo '<tr>';foreach($cols as $k){$t=$k[2]??'';$v=$r[$k[0]];echo '<td class="'.($t==='rp'||$t==='n'?'num':'').'">'.($t==='rp'?rp($v):($t==='badge'?badge($v):($t==='bold'?'<b>'.e($v).'</b>':e($v)))).'</td>';}
   echo '<td class="act">'.(can("$m.ubah")?'<a class="btn s" href="'.$m.'.php?act=form&id='.$r['id'].'">Ubah</a>':'').(can("$m.hapus")?delform($r['id']):'').'</td></tr>';}
  echo '</table>';}
 echo '</div>'.pager($n,$p).'</div>';bottom();
}
