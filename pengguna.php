<?php require 'inc/core.php';
crud(['m'=>'pengguna','title'=>'Pengguna','sub'=>'Akun yang dapat masuk ke sistem.','table'=>'users',
 'sql'=>"SELECT t.id,t.nama,t.username,r.nama_role role FROM users t JOIN roles r ON r.id=t.role_id",'search'=>['nama','username','role'],
 'cols'=>[['nama','Nama','bold'],['username','Username'],['role','Role','badge']],
 'fields'=>[['k'=>'nama','l'=>'Nama lengkap','t'=>'text','req'=>1],['k'=>'username','l'=>'Username','t'=>'text','req'=>1],['k'=>'password','l'=>'Password (min. 6 karakter)','t'=>'password'],['k'=>'role_id','l'=>'Role','t'=>'select','ref'=>['roles','nama_role']]],
 'validate'=>function($v,$id){if($id&&$id==user()['id']&&$v['role_id']!=user()['role_id'])return 'Role akun sendiri tidak dapat diubah.';},
 'before_del'=>function($id){if($id==user()['id'])throw new Exception('Akun sendiri tidak dapat dihapus.');if(q('SELECT COUNT(*) FROM transaksi_stok WHERE user_id=?',[$id])->fetchColumn())throw new Exception('Pengguna memiliki riwayat transaksi dan tidak dapat dihapus.');}]);
