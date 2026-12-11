<?php require 'inc/core.php';need();check();
if($_SERVER['REQUEST_METHOD']==='POST'){$u=q('SELECT * FROM users WHERE id=?',[user()['id']])->fetch();
 $nm=trim($_POST['nama']??'');$a=$_POST['a']??'';$b=$_POST['b']??'';$c=$_POST['c']??'';
 if($nm==='')flash('Nama tidak boleh kosong.','err');
 elseif($a!==''||$b!==''||$c!==''){
  if(!password_verify($a,$u['password']))flash('Password lama salah.','err');
  elseif(strlen($b)<6)flash('Password baru minimal 6 karakter.','err');
  elseif($b!==$c)flash('Konfirmasi password tidak sama.','err');
  else{q('UPDATE users SET nama=?,password=? WHERE id=?',[$nm,password_hash($b,PASSWORD_DEFAULT),$u['id']]);$_SESSION['u']['nama']=$nm;logact('Ubah profil','Nama & password');flash('Profil dan password berhasil diperbarui.');}
 }elseif($nm===$u['nama'])flash('Tidak ada perubahan.','err');
 else{q('UPDATE users SET nama=? WHERE id=?',[$nm,$u['id']]);$_SESSION['u']['nama']=$nm;logact('Ubah profil','Nama');flash('Nama berhasil diperbarui.');}
 go('profil.php');}
top('Profil','Akun yang sedang digunakan.');$u=user();
echo '<div class="card pad formcard"><p><b>'.e($u['nama']).'</b><br><span class="sub">@'.e($u['username']).' &middot; '.e($u['role']).'</span></p><form method="post"><input type="hidden" name="t" value="'.csrf().'">
<label>Nama lengkap<input name="nama" required value="'.e($u['nama']).'"></label><label>Password lama<input type="password" name="a" placeholder="Isi hanya jika ganti password"></label><label>Password baru<input type="password" name="b" minlength="6" placeholder="Minimal 6 karakter"></label><label>Ulangi password baru<input type="password" name="c"></label><div class="row"><button class="btn p">Simpan perubahan</button></div></form></div>';bottom();
