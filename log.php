<?php require 'inc/core.php';need('log.lihat');$p=max(1,(int)($_GET['p']??1));
$qq=trim($_GET['q']??'');$w=[];$a=[];
if($qq!==''){$w[]='(u.nama LIKE ? OR l.aksi LIKE ? OR l.detail LIKE ?)';$a[]="%$qq%";$a[]="%$qq%";$a[]="%$qq%";}
$sql='FROM log_aktivitas l JOIN users u ON u.id=l.user_id'.($w?' WHERE '.implode(' AND ',$w):'');
$n=(int)q("SELECT COUNT(*) $sql",$a)->fetchColumn();$rows=q("SELECT l.*,u.nama $sql ORDER BY l.id DESC LIMIT 15 OFFSET ".(($p-1)*15),$a)->fetchAll();
top('Log aktivitas','Jejak aktivitas pengguna di dalam sistem.');
echo '<div class="card"><form class="tools" method="get"><div class="bar"><input class="srch" type="search" name="q" value="'.e($qq).'" placeholder="Cari pengguna atau aktivitas..."><button class="btn">Cari</button></div></form><div class="wrap">';
if(!$rows)echo '<div class="empty">'.($qq?'Tidak ada hasil untuk pencarian ini.':'Belum ada aktivitas.').'</div>';else{echo '<table><tr><th>Waktu</th><th>Pengguna</th><th>Aktivitas</th><th>Detail</th></tr>';
foreach($rows as $r)echo '<tr><td>'.date('d M Y H:i',strtotime($r['waktu'])).'</td><td>'.e($r['nama']).'</td><td><b>'.e($r['aksi']).'</b></td><td>'.e($r['detail']).'</td></tr>';echo '</table>';}
echo '</div>'.pager($n,$p,15).'</div>';bottom();
