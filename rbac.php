<?php require 'inc/core.php';need('rbac.lihat');check();
$LB=['barang'=>'Barang','kategori'=>'Kategori','supplier'=>'Supplier','transaksi'=>'Transaksi stok','laporan'=>'Laporan stok','pengguna'=>'Pengguna','rbac'=>'Hak akses','log'=>'Log aktivitas'];
$rid=(int)($_GET['role']??1);
if($_SERVER['REQUEST_METHOD']==='POST'){need('rbac.ubah');$do=$_POST['do']??'';
 if($do==='role'){$n=trim($_POST['nama']);if($n===''){flash('Nama role wajib diisi.','err');go('rbac.php');}
  try{q('INSERT INTO roles(nama_role,keterangan) VALUES(?,?)',[$n,trim($_POST['ket'])]);$id=$GLOBALS['pdo']->lastInsertId();logact('Tambah role',$n);flash('Role dibuat. Atur hak aksesnya.');go("rbac.php?role=$id");}
  catch(PDOException $x){flash('Nama role sudah ada.','err');go('rbac.php');}}
 $r=(int)$_POST['role'];
 if($do==='del'){if($r<=3||q('SELECT COUNT(*) FROM users WHERE role_id=?',[$r])->fetchColumn())flash('Role bawaan atau masih dipakai pengguna tidak dapat dihapus.','err');else{q('DELETE FROM roles WHERE id=?',[$r]);logact('Hapus role',"ID $r");flash('Role dihapus.');}go('rbac.php');}
 if($do==='save'&&$r!==1){$on=$_POST['p']??[];$ids=[];
  $all=q('SELECT id,modul,aksi FROM permissions')->fetchAll();$mods=[];foreach($all as $x)if(in_array($x['id'],$on))$mods[$x['modul']]=1;
  foreach($all as $x)if(in_array($x['id'],$on)||($x['aksi']==='lihat'&&isset($mods[$x['modul']])))$ids[]=$x['id'];
  $pdo->beginTransaction();q('DELETE FROM role_permissions WHERE role_id=?',[$r]);foreach(array_unique($ids) as $i)q('INSERT INTO role_permissions VALUES(?,?)',[$r,$i]);$pdo->commit();
  logact('Ubah hak akses','Role ID '.$r);flash('Hak akses disimpan. Berlaku pada login berikutnya.');}
 go("rbac.php?role=$r");}
$roles=q('SELECT r.*,(SELECT COUNT(*) FROM users u WHERE u.role_id=r.id) jml FROM roles r ORDER BY id')->fetchAll();$cur=null;foreach($roles as $r)if($r['id']==$rid)$cur=$r;if(!$cur){$cur=$roles[0];$rid=$cur['id'];}
$have=q('SELECT permission_id FROM role_permissions WHERE role_id=?',[$rid])->fetchAll(PDO::FETCH_COLUMN);$edit=can('rbac.ubah')&&$rid!==1;
$pm=[];foreach(q('SELECT * FROM permissions ORDER BY id')->fetchAll() as $x)$pm[$x['modul']][$x['aksi']]=$x['id'];
top('Hak akses','Atur apa saja yang boleh dilakukan tiap role.',can('rbac.ubah')?'<a class="btn" href="#role">+ Role baru</a>':'');
echo '<div class="tabs">';foreach($roles as $r)echo '<a class="tab'.($r['id']==$rid?' on':'').'" href="?role='.$r['id'].'">'.e($r['nama_role']).' <small>'.$r['jml'].'</small></a>';echo '</div>
<form method="post" class="card"><input type="hidden" name="t" value="'.csrf().'"><input type="hidden" name="do" value="save"><input type="hidden" name="role" value="'.$rid.'">
<div class="pad"><b>'.e($cur['nama_role']).'</b> <span class="sub">'.e($cur['keterangan']).' &middot; '.$cur['jml'].' pengguna</span></div><div class="wrap grid"><table><tr><th>Modul</th><th>Lihat</th><th>Tambah</th><th>Ubah</th><th>Hapus</th></tr>';
foreach($LB as $m=>$l){echo '<tr><td>'.$l.'</td>';foreach(['lihat','tambah','ubah','hapus'] as $a){$id=$pm[$m][$a]??0;echo $id?'<td><input type="checkbox" name="p[]" value="'.$id.'"'.(in_array($id,$have)?' checked':'').($edit?'':' disabled').' aria-label="'.$l.' '.$a.'"></td>':'<td class="dash">-</td>';}echo '</tr>';}
echo '</table></div>'.($edit?'<div class="pad row" style="margin:0">'.($rid>3?'<button class="btn d" form="delrole">Hapus role</button>':'').'<button class="btn p">Simpan hak akses</button></div>':'<div class="pad hint" style="margin:0">'.($rid===1?'Role Admin selalu memiliki akses penuh agar sistem tidak terkunci.':'Anda hanya dapat melihat pengaturan ini.').'</div>').'</form>
<form id="delrole" method="post" onsubmit="return confirm(\'Hapus role ini?\')"><input type="hidden" name="t" value="'.csrf().'"><input type="hidden" name="do" value="del"><input type="hidden" name="role" value="'.$rid.'"></form>';
if(can('rbac.ubah'))echo '<div class="card pad formcard" id="role" style="margin-top:16px"><b>Role baru</b><form method="post"><input type="hidden" name="t" value="'.csrf().'"><input type="hidden" name="do" value="role"><label>Nama role<input name="nama" required></label><label>Keterangan<input name="ket"></label><div class="row"><button class="btn p">Buat role</button></div></form></div>';
bottom();
