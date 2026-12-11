<?php require 'inc/core.php';need();
$s=q("SELECT COUNT(*) n,COALESCE(SUM(stok),0) u,COALESCE(SUM(stok*harga),0) v,COALESCE(SUM(stok<=stok_min),0) l FROM barang")->fetch();
$low=q("SELECT nama,stok,stok_min,CASE WHEN stok<=0 THEN 'Habis' ELSE 'Menipis' END st FROM barang WHERE stok<=stok_min ORDER BY stok LIMIT 6")->fetchAll();
$rec=q("SELECT t.*,b.nama barang,u.nama petugas FROM transaksi_stok t JOIN barang b ON b.id=t.barang_id JOIN users u ON u.id=t.user_id ORDER BY t.id DESC LIMIT 6")->fetchAll();
$mo=[];for($i=5;$i>=0;$i--){$k=date('Y-m',strtotime("first day of -$i month"));$mo[$k]=['masuk'=>0,'keluar'=>0,'l'=>date('M',strtotime($k.'-01'))];}
foreach(q("SELECT DATE_FORMAT(tanggal,'%Y-%m') b,tipe,SUM(jumlah) j FROM transaksi_stok GROUP BY b,tipe")->fetchAll() as $r)if(isset($mo[$r['b']]))$mo[$r['b']][$r['tipe']]=(int)$r['j'];
$mx=max(1,...array_values(array_map(fn($m)=>max($m["masuk"],$m["keluar"]),$mo)));
top('Halo, '.explode(' ',user()['nama'])[0],'Ringkasan persediaan hari ini.',can('transaksi.tambah')?'<a class="btn p" href="transaksi.php?act=form">+ Catat transaksi</a>':'');
$st=[['box','Jenis barang',$s['n'],''],['swap','Total unit stok',number_format($s['u'],0,',','.'),''],['coin','Nilai persediaan',rp($s['v']),'sm'],['alert','Perlu perhatian',$s['l'],$s['l']?'warnc':'']];
echo '<div class="stats">';foreach($st as $x)echo '<div class="card stat"><div class="si '.$x[3].'"><svg class="ico"><use href="#'.$x[0].'"/></svg></div><div><span>'.$x[1].'</span><b class="'.($x[3]==='sm'?'sm':'').'">'.$x[2].'</b></div></div>';echo '</div>';
echo '<div class="two"><div class="card"><h3>Mutasi stok 6 bulan terakhir</h3><div class="pad"><svg viewBox="0 0 420 190" class="chart" role="img" aria-label="Grafik barang masuk dan keluar">';
foreach([0,.5,1] as $g){$y=150-$g*130;echo '<line x1="30" x2="410" y1="'.$y.'" y2="'.$y.'" stroke="#e3e7ef"/><text x="26" y="'.($y+4).'" text-anchor="end" font-size="10" fill="#6b7690">'.round($mx*$g).'</text>';}
$i=0;foreach($mo as $m){$x=42+$i*63;$h1=$m['masuk']/$mx*130;$h2=$m['keluar']/$mx*130;
 echo '<rect x="'.$x.'" y="'.(150-$h1).'" width="20" height="'.$h1.'" rx="3" fill="#1d4ed8"><title>Masuk '.$m['masuk'].'</title></rect><rect x="'.($x+23).'" y="'.(150-$h2).'" width="20" height="'.$h2.'" rx="3" fill="#94a3b8"><title>Keluar '.$m['keluar'].'</title></rect><text x="'.($x+21).'" y="170" text-anchor="middle" font-size="11" fill="#6b7690">'.$m['l'].'</text>';$i++;}
echo '</svg><div class="legend"><i style="background:#1d4ed8"></i>Masuk <i style="background:#94a3b8"></i>Keluar</div></div></div>
<div class="card"><h3>Stok menipis atau habis</h3>';
if(!$low)echo '<div class="empty">Semua stok aman.</div>';else{echo '<table class="mini">';foreach($low as $b)echo '<tr><td>'.e($b['nama']).'</td><td>'.$b['stok'].' / '.$b['stok_min'].'</td><td>'.badge($b['st']).'</td></tr>';echo '</table>';}
echo '</div></div><div class="card"><h3>Transaksi terbaru</h3>';
if(!$rec)echo '<div class="empty">Belum ada transaksi.</div>';else{echo '<div class="wrap"><table class="mini"><tr><th>Tanggal</th><th>Barang</th><th>Tipe</th><th class="num">Jumlah</th><th>Petugas</th></tr>';
 foreach($rec as $t)echo '<tr><td>'.tgl($t['tanggal']).'</td><td>'.e($t['barang']).'</td><td>'.badge(ucfirst($t['tipe'])).'</td><td class="num">'.$t['jumlah'].'</td><td>'.e($t['petugas']).'</td></tr>';echo '</table></div>';}
echo '</div>';bottom();
