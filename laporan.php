<?php require 'inc/core.php';need('laporan.lihat');
$k=(int)($_GET['k']??0);$s=$_GET['s']??'';$w=[];$a=[];
if($k){$w[]='kategori_id=?';$a[]=$k;}if(in_array($s,['Aman','Menipis','Habis'])){$w[]='status=?';$a[]=$s;}
$sql="SELECT * FROM (SELECT b.*,k.nama kategori,CASE WHEN b.stok<=0 THEN 'Habis' WHEN b.stok<=b.stok_min THEN 'Menipis' ELSE 'Aman' END status FROM barang b JOIN kategori k ON k.id=b.kategori_id) x".($w?' WHERE '.implode(' AND ',$w):'').' ORDER BY nama';
$rows=q($sql,$a)->fetchAll();
if(isset($_GET['export']))csvout('laporan_stok',['Kode','Barang','Kategori','Stok','Harga','Nilai','Status'],array_map(fn($r)=>[$r['kode'],$r['nama'],$r['kategori'],$r['stok'],$r['harga'],$r['stok']*$r['harga'],$r['status']],$rows));
top('Laporan stok','Rekap stok dan nilai persediaan saat ini.','<a class="btn" href="?'.e(http_build_query(array_merge($_GET,['export'=>1]))).'">Ekspor CSV</a><button class="btn p" onclick="print()">Cetak</button>');
echo '<div class="only-print"><b>Laporan Stok Barang</b><br>Dicetak '.date('d/m/Y H:i').' oleh '.e(user()['nama']).'</div><div class="card"><form class="tools nop" method="get"><div class="bar"><select name="k" onchange="this.form.submit()"><option value="0">Semua kategori</option>';
foreach(q('SELECT id,nama FROM kategori ORDER BY nama')->fetchAll() as $o)echo '<option value="'.$o['id'].'"'.($o['id']==$k?' selected':'').'>'.e($o['nama']).'</option>';
echo '</select><select name="s" onchange="this.form.submit()"><option value="">Semua status</option>';foreach(['Aman','Menipis','Habis'] as $x)echo '<option'.($s===$x?' selected':'').'>'.$x.'</option>';echo '</select></div></form><div class="wrap">';
if(!$rows)echo '<div class="empty">Tidak ada data sesuai filter.</div>';else{$tot=0;echo '<table><tr><th>Kode</th><th>Barang</th><th>Kategori</th><th class="num">Stok</th><th class="num">Harga</th><th class="num">Nilai</th><th>Status</th></tr>';
 foreach($rows as $r){$tot+=$r['stok']*$r['harga'];echo '<tr><td>'.e($r['kode']).'</td><td><b>'.e($r['nama']).'</b></td><td>'.e($r['kategori']).'</td><td class="num">'.$r['stok'].'</td><td class="num">'.rp($r['harga']).'</td><td class="num">'.rp($r['stok']*$r['harga']).'</td><td>'.badge($r['status']).'</td></tr>';}
 echo '<tr><td colspan="5" class="num"><b>Total nilai persediaan</b></td><td class="num"><b>'.rp($tot).'</b></td><td></td></tr></table>';}
echo '</div></div>';bottom();
