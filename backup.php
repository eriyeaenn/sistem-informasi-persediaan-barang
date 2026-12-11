<?php require 'inc/core.php';need('pengguna.lihat');
/* Backup database (khusus Admin): mengunduh seluruh isi database sebagai berkas .sql
   (struktur + data). Digate dengan hak pengguna.lihat sehingga hanya Admin yang bisa. */
$tabs=q('SHOW TABLES')->fetchAll(PDO::FETCH_COLUMN);
$out="-- Backup Sistem Informasi Persediaan Barang\n-- Database: ".DB_NAME."\n-- Waktu (WIB): ".date('Y-m-d H:i:s')."\n-- Dibuat oleh: ".user()['nama']." (".user()['username'].")\n\nSET FOREIGN_KEY_CHECKS=0;\n\n";
foreach($tabs as $t){
 $c=q("SHOW CREATE TABLE `$t`")->fetch();
 $out.="DROP TABLE IF EXISTS `$t`;\n".$c['Create Table'].";\n\n";
 foreach(q("SELECT * FROM `$t`")->fetchAll(PDO::FETCH_NUM) as $r){
  $vals=array_map(fn($v)=>$v===null?'NULL':$pdo->quote((string)$v),$r);
  $out.="INSERT INTO `$t` VALUES(".implode(',',$vals).");\n";
 }
 $out.="\n";
}
$out.="SET FOREIGN_KEY_CHECKS=1;\n";
logact('Backup database',count($tabs).' tabel');
header('Content-Type: application/octet-stream');
header('Content-Disposition: attachment; filename="backup-persediaan-'.date('Ymd-His').'.sql"');
header('Content-Length: '.strlen($out));
echo $out;exit;
