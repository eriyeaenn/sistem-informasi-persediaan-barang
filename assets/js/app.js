/* Versi HTML mandiri (data di localStorage). Versi PHP + MySQL ada di index.php */
const ACT=['lihat','tambah','ubah','hapus'],PS=8;
const LABEL={barang:'Barang',kategori:'Kategori',supplier:'Supplier',transaksi:'Transaksi stok',laporan:'Laporan stok',pengguna:'Pengguna',rbac:'Hak akses'};
const GROUP=[['Utama',['dashboard']],['Data master',['barang','kategori','supplier']],['Operasional',['transaksi','laporan']],['Administrasi',['pengguna','rbac']]];
const APPLY={barang:ACT,kategori:ACT,supplier:ACT,transaksi:['lihat','tambah','hapus'],laporan:['lihat'],pengguna:ACT,rbac:['lihat','ubah']};
const FIELDS={
 barang:[{k:'kode',l:'Kode'},{k:'nama',l:'Nama barang'},{k:'kategori_id',l:'Kategori',ref:'kategori'},{k:'supplier_id',l:'Supplier',ref:'supplier'},{k:'stok',l:'Stok',t:'number',n:1},{k:'stok_min',l:'Stok min.',t:'number',n:1},{k:'harga',l:'Harga',t:'number',n:1},{k:'_st',l:'Status',nf:1}],
 kategori:[{k:'nama',l:'Nama kategori'},{k:'keterangan',l:'Keterangan',opt:1}],
 supplier:[{k:'nama',l:'Nama supplier'},{k:'telepon',l:'Telepon',opt:1},{k:'alamat',l:'Alamat',opt:1}],
 transaksi:[{k:'tanggal',l:'Tanggal'},{k:'barang_id',l:'Barang',ref:'barang'},{k:'tipe',l:'Tipe'},{k:'jumlah',l:'Jumlah',n:1},{k:'keterangan',l:'Keterangan'},{k:'user_id',l:'Petugas',ref:'pengguna'}],
 pengguna:[{k:'nama',l:'Nama'},{k:'username',l:'Username'},{k:'password',l:'Password',t:'password',hide:1},{k:'role_id',l:'Role',ref:'roles'}]
};
const ALL=[].concat(...Object.entries(APPLY).map(([m,a])=>a.map(x=>m+'.'+x)));
const KEY='uas_persediaan_html';
function seed(){const d=n=>new Date(Date.now()-n*864e5).toISOString().slice(0,10);return{
 roles:[{id:1,nama:'Admin',ket:'Akses penuh'},{id:2,nama:'Staf Gudang',ket:'Kelola barang & transaksi'},{id:3,nama:'Manajer',ket:'Hanya lihat'}],
 perms:{1:ALL,2:['barang.lihat','barang.tambah','barang.ubah','kategori.lihat','supplier.lihat','transaksi.lihat','transaksi.tambah','laporan.lihat'],3:['barang.lihat','kategori.lihat','supplier.lihat','transaksi.lihat','laporan.lihat']},
 pengguna:[{id:1,nama:'Riyan Hidayat',username:'admin',password:'admin123',role_id:1},{id:2,nama:'Budi Gudang',username:'gudang',password:'gudang123',role_id:2},{id:3,nama:'Sari Manajer',username:'manajer',password:'manajer123',role_id:3}],
 kategori:[{id:1,nama:'Alat Tulis',keterangan:'Pulpen, buku, kertas'},{id:2,nama:'Elektronik',keterangan:'Perangkat dan aksesori'},{id:3,nama:'Kebersihan',keterangan:'Perlengkapan kebersihan'}],
 supplier:[{id:1,nama:'PT Sinar Jaya',telepon:'021-5551234',alamat:'Jakarta Barat'},{id:2,nama:'CV Maju Bersama',telepon:'022-7775678',alamat:'Bandung'}],
 barang:[[1,'BRG-001','Pulpen Hitam',1,1,120,20,3500],[2,'BRG-002','Kertas A4 80gr',1,1,8,10,52000],[3,'BRG-003','Mouse Wireless',2,2,15,5,85000],[4,'BRG-004','Sabun Cuci Tangan',3,2,4,6,18000],[5,'BRG-005','Keyboard USB',2,2,22,5,120000],[6,'BRG-006','Pembersih Lantai',3,2,0,5,24000],[7,'BRG-007','Map Folio',1,1,60,15,2500]].map(a=>({id:a[0],kode:a[1],nama:a[2],kategori_id:a[3],supplier_id:a[4],stok:a[5],stok_min:a[6],harga:a[7]})),
 transaksi:[{id:1,tanggal:d(6),barang_id:1,tipe:'masuk',jumlah:50,keterangan:'Pembelian rutin',user_id:2},{id:2,tanggal:d(4),barang_id:2,tipe:'keluar',jumlah:12,keterangan:'Kebutuhan kantor',user_id:2},{id:3,tanggal:d(1),barang_id:4,tipe:'keluar',jumlah:6,keterangan:'Dipakai unit kerja',user_id:1}]}}
let db;try{db=JSON.parse(localStorage.getItem(KEY))}catch(e){}
if(!db)db=seed();
const save=()=>{try{localStorage.setItem(KEY,JSON.stringify(db))}catch(e){}};
let me=null,page='dashboard';
try{const s=sessionStorage.getItem('uas_html_user');if(s)me=db.pengguna.find(u=>u.id==s)||null}catch(e){}

const $=s=>document.querySelector(s);
const esc=v=>String(v??'').replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
const nid=l=>l.reduce((m,x)=>Math.max(m,x.id),0)+1;
const rp=n=>'Rp '+Number(n).toLocaleString('id-ID');
const tgl=s=>new Date(s+'T00:00:00').toLocaleDateString('id-ID',{day:'2-digit',month:'short',year:'numeric'});
const can=p=>me&&(db.perms[me.role_id]||[]).includes(p);
const list=r=>r==='roles'?db.roles:db[r];
const nm=(r,id)=>{const x=list(r).find(i=>i.id==id);return x?x.nama:'-'};
const bdg=(t,c)=>`<span class="b ${c}">${t}</span>`;
const status=b=>b.stok<=0?['Habis','bad']:b.stok<=b.stok_min?['Menipis','warn']:['Aman','ok'];
const tipeB=t=>bdg(t==='masuk'?'Masuk':'Keluar',t==='masuk'?'ok':'warn');
function toast(t){const e=$('#toast');e.textContent=t;e.classList.add('show');clearTimeout(toast.t);toast.t=setTimeout(()=>e.classList.remove('show'),2200)}
function dlg(h){const d=$('#dlg');d.innerHTML=h;d.showModal()}
const closeDlg=()=>$('#dlg').close();
function csv(name,head,rows){const q=v=>'"'+String(v).replace(/"/g,'""')+'"';const b=new Blob(['\ufeff'+[head,...rows].map(r=>r.map(q).join(',')).join('\r\n')],{type:'text/csv'});const a=document.createElement('a');a.href=URL.createObjectURL(b);a.download=name+'.csv';a.click();setTimeout(()=>URL.revokeObjectURL(a.href),500)}
const val=(f,r)=>f.k==='_st'?status(r)[0]:f.ref?nm(f.ref,r[f.k]):(r[f.k]??'');

/* ===== Login & kerangka ===== */
function login(ev){ev.preventDefault();
 const u=db.pengguna.find(x=>x.username===$('#lu').value.trim()&&x.password===$('#lp').value);
 if(!u){$('#le').textContent='Username atau password salah.';return}
 me=u;page='dashboard';try{sessionStorage.setItem('uas_html_user',u.id)}catch(e){}draw()}
function logout(){me=null;try{sessionStorage.removeItem('uas_html_user')}catch(e){}draw()}
function draw(){
 if(!me){$('#root').innerHTML=`<div class="lg"><div class="l"><div class="brand"><div class="logo">P</div><div>Persediaan Barang<small>Sistem Informasi Inventori</small></div></div>
 <div><h1>Pantau stok, catat mutasi, kendalikan akses.</h1><p>Kelola barang, kategori, supplier, dan transaksi stok dengan hak akses sesuai peran masing-masing pengguna.</p></div><small style="color:#7d8bb2">UAS 07TPLE004 &middot; Riyan Hidayat &middot; 231011400539</small></div>
 <div class="r"><form onsubmit="login(event)"><h2>Masuk</h2><p class="sub">Masuk untuk melanjutkan.</p>
 <label>Username<input id="lu" autofocus autocomplete="username"></label><label>Password<input id="lp" type="password" autocomplete="current-password"></label>
 <div class="err" id="le"></div><button class="btn p" style="width:100%;padding:10px">Masuk</button>
 <div class="hint">Akun demo: admin / admin123 &middot; gudang / gudang123 &middot; manajer / manajer123</div></form></div></div>`;return}
 const ok=m=>m==='dashboard'||can(m+'.lihat');if(!ok(page))page='dashboard';
 const nav=GROUP.map(([g,ms])=>{const v=ms.filter(ok);return v.length?`<div class="grp">${g}</div>`+v.map(m=>`<a href="#" class="${m===page?'on':''}" onclick="go('${m}');return false"><svg class="ico"><use href="#${ICON[m]}"/></svg>${m==='dashboard'?'Ringkasan':LABEL[m]}</a>`).join(''):''}).join('');
 const ini=me.nama.split(' ').map(w=>w[0]).slice(0,2).join('').toUpperCase();
 $('#root').innerHTML=`<div class="app"><aside id="sb"><div class="brand"><div class="logo">P</div><div>Persediaan Barang<small>Sistem Informasi Inventori</small></div></div>${nav}</aside>
 <div class="content"><div class="top"><div class="bar"><button class="btn s menu" onclick="$('#sb').classList.toggle('open')">Menu</button><span class="date">${new Date().toLocaleDateString('id-ID',{day:'numeric',month:'long',year:'numeric'})}</span></div>
 <div class="user"><button class="chip" onclick="$('#dd').classList.toggle('open')"><div class="av">${esc(ini)}</div><span>${esc(me.nama)}<small>${esc(nm('roles',me.role_id))}</small></span></button>
 <div class="dd" id="dd"><button onclick="pwForm()">Ubah password</button><button onclick="logout()" style="color:var(--bad)">Keluar</button></div></div></div><main id="main"></main></div></div>`;
 ({dashboard:dash,rbac,laporan}[page]||(()=>table(page)))()}
function go(p){page=p;draw();scrollTo(0,0)}
document.addEventListener('click',e=>{const d=$('#dd');if(d&&!e.target.closest('.user'))d.classList.remove('open')});
const ICON={dashboard:'home',barang:'box',kategori:'tag',supplier:'truck',transaksi:'swap',laporan:'doc',pengguna:'users',rbac:'shield'};
const stat=(i,l,v,c='')=>`<div class="card stat"><div class="si ${c}"><svg class="ico"><use href="#${i}"/></svg></div><div><span>${l}</span><b class="${c==='sm'?'sm':''}">${v}</b></div></div>`;
const head=(t,s,a='')=>`<div class="head"><div><h2>${t}</h2><p class="sub">${s}</p></div><div class="bar nop">${a}</div></div>`;

/* ===== Ringkasan ===== */
function dash(){const B=db.barang,low=B.filter(b=>status(b)[1]!=='ok'),rec=[...db.transaksi].reverse().slice(0,5);
 $('#main').innerHTML=head('Halo, '+esc(me.nama.split(' ')[0]),'Ringkasan persediaan hari ini.',can('transaksi.tambah')?'<button class="btn p" onclick="trxForm()">+ Catat transaksi</button>':'')+
 `<div class="stats">${stat('box','Jenis barang',B.length)}${stat('swap','Total unit stok',B.reduce((s,b)=>s+b.stok,0))}${stat('coin','Nilai persediaan',rp(B.reduce((s,b)=>s+b.stok*b.harga,0)),'sm')}${stat('alert','Perlu perhatian',low.length,low.length?'warnc':'')}</div>
 <div class="two"><div class="card"><h3>Stok menipis atau habis</h3>${low.length?`<table class="mini">${low.map(b=>`<tr><td>${esc(b.nama)}</td><td>${b.stok} / ${b.stok_min}</td><td>${bdg(...status(b))}</td></tr>`).join('')}</table>`:'<div class="empty">Semua stok aman.</div>'}</div>
 <div class="card"><h3>Transaksi terbaru</h3>${rec.length?`<table class="mini">${rec.map(t=>`<tr><td>${tgl(t.tanggal)}</td><td>${esc(nm('barang',t.barang_id))}</td><td>${tipeB(t.tipe)}</td><td>${t.jumlah}</td></tr>`).join('')}</table>`:'<div class="empty">Belum ada transaksi.</div>'}</div></div>`}

/* ===== Tabel generik ===== */
const ST={};const st=m=>ST[m]||(ST[m]={q:'',p:1});
function cell(f,r){const v=r[f.k];if(f.k==='_st')return bdg(...status(r));if(f.ref)return esc(nm(f.ref,v));if(f.hide)return'••••••';
 if(f.k==='harga')return rp(v);if(f.k==='tanggal')return tgl(v);if(f.k==='tipe')return tipeB(v);return esc(v)}
function data(m){const q=st(m).q.toLowerCase(),F=FIELDS[m];let r=list(m).filter(x=>!q||F.some(f=>!f.hide&&String(val(f,x)).toLowerCase().includes(q)));return m==='transaksi'?[...r].reverse():r}
function table(m){const s=st(m);
 $('#main').innerHTML=head(LABEL[m],{barang:'Kelola barang dan status stoknya.',kategori:'Pengelompokan barang.',supplier:'Daftar pemasok.',transaksi:'Barang masuk dan keluar. Stok berubah otomatis.',pengguna:'Akun yang dapat masuk ke sistem.'}[m],can(m+'.tambah')?`<button class="btn p" onclick="form('${m}')">+ Tambah</button>`:'')+
 `<div class="card"><div class="tools"><input class="srch" type="search" placeholder="Cari..." value="${esc(s.q)}" oninput="st('${m}').q=this.value;st('${m}').p=1;rows('${m}')" aria-label="Cari"><button class="btn" onclick="exp('${m}')">Ekspor CSV</button></div><div class="wrap" id="tb"></div><div class="pg" id="pg"></div></div>`;rows(m)}
function rows(m){const F=FIELDS[m],s=st(m),all=data(m),n=all.length,pages=Math.max(1,Math.ceil(n/PS));s.p=Math.min(s.p,pages);
 const r=all.slice((s.p-1)*PS,s.p*PS),ed=can(m+'.ubah'),dl=can(m+'.hapus');
 $('#tb').innerHTML=n?`<table><tr>${F.map(f=>`<th class="${f.n?'num':''}">${f.l}</th>`).join('')}${ed||dl?'<th></th>':''}</tr>${r.map(x=>`<tr>${F.map(f=>`<td class="${f.n?'num':''}">${cell(f,x)}</td>`).join('')}${ed||dl?`<td class="act">${ed?`<button class="btn s" onclick="form('${m}',${x.id})">Ubah</button>`:''}${dl?`<button class="btn s d" onclick="del('${m}',${x.id})">Hapus</button>`:''}</td>`:''}</tr>`).join('')}</table>`:`<div class="empty">${s.q?'Tidak ada hasil.':'Belum ada data.'}</div>`;
 $('#pg').innerHTML=`<span>${n?`${(s.p-1)*PS+1}-${Math.min(s.p*PS,n)} dari ${n}`:'0 data'}</span><div class="bar"><button class="btn s" ${s.p<2?'disabled':''} onclick="pageTo('${m}',${s.p-1})">Sebelumnya</button><span>${s.p} / ${pages}</span><button class="btn s" ${s.p>=pages?'disabled':''} onclick="pageTo('${m}',${s.p+1})">Berikutnya</button></div>`}
function pageTo(m,p){st(m).p=p;rows(m)}
function exp(m){const F=FIELDS[m].filter(f=>!f.hide);csv(m,F.map(f=>f.l),data(m).map(x=>F.map(f=>val(f,x))))}

/* ===== Tambah / ubah / hapus ===== */
function form(m,id){if(m==='transaksi')return trxForm();
 const r=id?list(m).find(x=>x.id==id):{},F=FIELDS[m].filter(f=>!f.nf);
 const inp=f=>f.ref?`<select name="${f.k}" required>${list(f.ref).map(o=>`<option value="${o.id}" ${o.id==r[f.k]?'selected':''}>${esc(o.nama)}</option>`).join('')}</select>`
 :`<input name="${f.k}" type="${f.t||'text'}" value="${f.t==='password'?'':esc(r[f.k]??'')}" ${f.opt||(f.t==='password'&&id)?'':'required'} ${f.t==='number'?'min="0"':''} ${f.t==='password'&&id?'placeholder="Kosongkan jika tidak diubah"':''}>`;
 dlg(`<form onsubmit="saveRow(event,'${m}',${id||0})"><h3>${id?'Ubah':'Tambah'} ${LABEL[m].toLowerCase()}</h3>${F.map(f=>`<label>${f.l}${inp(f)}</label>`).join('')}<div class="err" id="fe"></div>
 <div class="row"><button type="button" class="btn" onclick="closeDlg()">Batal</button><button class="btn p">Simpan</button></div></form>`)}
function saveRow(ev,m,id){ev.preventDefault();if(!can(m+(id?'.ubah':'.tambah')))return;
 const fd=new FormData(ev.target),o={};
 FIELDS[m].filter(f=>!f.nf).forEach(f=>{let v=fd.get(f.k);if(f.t==='number'||f.k.endsWith('_id'))v=Number(v);else if(f.t!=='password')v=v.trim();o[f.k]=v});
 if(m==='barang'&&db.barang.some(b=>b.kode.toLowerCase()===o.kode.toLowerCase()&&b.id!==id))return $('#fe').textContent='Kode barang sudah dipakai.';
 if(m==='pengguna'&&db.pengguna.some(u=>u.username===o.username&&u.id!==id))return $('#fe').textContent='Username sudah dipakai.';
 if(m==='pengguna'&&id===me.id&&o.role_id!==me.role_id)return $('#fe').textContent='Role akun sendiri tidak dapat diubah.';
 if(id){const r=list(m).find(x=>x.id==id);if(m==='pengguna'&&!o.password)delete o.password;Object.assign(r,o)}else db[m].push({id:nid(db[m]),...o});
 save();closeDlg();toast('Data disimpan');draw()}
function del(m,id){if(!can(m+'.hapus'))return;
 if(m==='kategori'&&db.barang.some(b=>b.kategori_id==id))return toast('Kategori masih dipakai barang');
 if(m==='supplier'&&db.barang.some(b=>b.supplier_id==id))return toast('Supplier masih dipakai barang');
 if(m==='barang'&&db.transaksi.some(t=>t.barang_id==id))return toast('Barang punya riwayat transaksi');
 if(m==='pengguna'&&id===me.id)return toast('Akun sendiri tidak dapat dihapus');
 dlg(`<h3>Hapus data ini?</h3><p>${m==='transaksi'?'Stok akan dikoreksi kembali.':'Tindakan ini tidak dapat dibatalkan.'}</p><div class="row"><button class="btn" onclick="closeDlg()">Batal</button><button class="btn dd2" onclick="doDel('${m}',${id})">Hapus</button></div>`)}
function doDel(m,id){if(m==='transaksi'){if(!trxDel(id))return}else db[m]=db[m].filter(x=>x.id!==id);save();closeDlg();toast('Data dihapus');draw()}

/* ===== Transaksi ===== */
function trxForm(){if(!can('transaksi.tambah'))return;
 dlg(`<form onsubmit="trxSave(event)"><h3>Catat transaksi</h3><p>Stok diperbarui otomatis.</p>
 <label>Barang<select name="barang_id">${db.barang.map(b=>`<option value="${b.id}">${esc(b.nama)} (stok ${b.stok})</option>`).join('')}</select></label>
 <label>Tipe<select name="tipe"><option value="masuk">Barang masuk</option><option value="keluar">Barang keluar</option></select></label>
 <label>Jumlah<input name="jumlah" type="number" min="1" required></label><label>Tanggal<input name="tanggal" type="date" value="${new Date().toISOString().slice(0,10)}" required></label>
 <label>Keterangan<input name="keterangan"></label><div class="err" id="fe"></div>
 <div class="row"><button type="button" class="btn" onclick="closeDlg()">Batal</button><button class="btn p">Simpan</button></div></form>`)}
function trxSave(ev){ev.preventDefault();const f=new FormData(ev.target),b=db.barang.find(x=>x.id==f.get('barang_id')),j=Number(f.get('jumlah')),tipe=f.get('tipe');if(!b)return;
 if(tipe==='keluar'&&j>b.stok)return $('#fe').textContent='Stok tidak cukup. Sisa '+b.stok+'.';
 b.stok+=tipe==='masuk'?j:-j;db.transaksi.push({id:nid(db.transaksi),tanggal:f.get('tanggal'),barang_id:b.id,tipe,jumlah:j,keterangan:f.get('keterangan').trim(),user_id:me.id});
 save();closeDlg();toast('Transaksi dicatat');draw()}
function trxDel(id){const t=db.transaksi.find(x=>x.id===id),b=db.barang.find(x=>x.id===t.barang_id);
 if(b){const n=b.stok+(t.tipe==='masuk'?-t.jumlah:t.jumlah);if(n<0){closeDlg();toast('Gagal: stok akan negatif');return false}b.stok=n}
 db.transaksi=db.transaksi.filter(x=>x.id!==id);return true}

/* ===== Laporan ===== */
const LAP={k:'',s:''};const lapData=()=>db.barang.filter(b=>(!LAP.k||b.kategori_id==LAP.k)&&(!LAP.s||status(b)[0]===LAP.s));
function laporan(){const r=lapData();
 $('#main').innerHTML=head('Laporan stok','Rekap stok dan nilai persediaan.','<button class="btn" onclick="lapCsv()">Ekspor CSV</button><button class="btn p" onclick="print()">Cetak</button>')+
 `<div class="card"><div class="tools nop"><div class="bar"><select onchange="LAP.k=this.value;laporan()"><option value="">Semua kategori</option>${db.kategori.map(k=>`<option value="${k.id}" ${LAP.k==k.id?'selected':''}>${esc(k.nama)}</option>`).join('')}</select>
 <select onchange="LAP.s=this.value;laporan()"><option value="">Semua status</option>${['Aman','Menipis','Habis'].map(s=>`<option ${LAP.s===s?'selected':''}>${s}</option>`).join('')}</select></div></div>
 <div class="wrap">${r.length?`<table><tr><th>Kode</th><th>Barang</th><th>Kategori</th><th class="num">Stok</th><th class="num">Nilai</th><th>Status</th></tr>${r.map(b=>`<tr><td>${esc(b.kode)}</td><td>${esc(b.nama)}</td><td>${esc(nm('kategori',b.kategori_id))}</td><td class="num">${b.stok}</td><td class="num">${rp(b.stok*b.harga)}</td><td>${bdg(...status(b))}</td></tr>`).join('')}
 <tr><td colspan="4" class="num"><b>Total</b></td><td class="num"><b>${rp(r.reduce((s,b)=>s+b.stok*b.harga,0))}</b></td><td></td></tr></table>`:'<div class="empty">Tidak ada data.</div>'}</div></div>`}
function lapCsv(){csv('laporan_stok',['Kode','Barang','Kategori','Stok','Harga','Nilai','Status'],lapData().map(b=>[b.kode,b.nama,nm('kategori',b.kategori_id),b.stok,b.harga,b.stok*b.harga,status(b)[0]]))}

/* ===== RBAC ===== */
let selRole=1;
function rbac(){if(!db.roles.find(r=>r.id===selRole))selRole=1;
 const edit=can('rbac.ubah'),locked=selRole===1,p=db.perms[selRole]||[],rl=db.roles.find(r=>r.id===selRole);
 $('#main').innerHTML=head('Hak akses','Atur apa saja yang boleh dilakukan tiap role.',edit?'<button class="btn" onclick="roleForm()">+ Role baru</button>':'')+
 `<div class="tabs">${db.roles.map(r=>`<a href="#" class="tab ${r.id===selRole?'on':''}" onclick="selRole=${r.id};rbac();return false">${esc(r.nama)} <small>${db.pengguna.filter(u=>u.role_id===r.id).length}</small></a>`).join('')}</div>
 <div class="card"><div class="pad"><b>${esc(rl.nama)}</b> <span class="sub">${esc(rl.ket||'')}</span></div><div class="wrap grid"><table><tr><th>Modul</th>${ACT.map(a=>`<th>${a[0].toUpperCase()+a.slice(1)}</th>`).join('')}</tr>
 ${Object.keys(LABEL).map(m=>`<tr><td>${LABEL[m]}</td>${ACT.map(a=>APPLY[m].includes(a)?`<td><input type="checkbox" ${p.includes(m+'.'+a)?'checked':''} ${edit&&!locked?'':'disabled'} onchange="tog('${m}.${a}',this.checked)" aria-label="${LABEL[m]} ${a}"></td>`:'<td class="dash">-</td>').join('')}</tr>`).join('')}</table></div>
 ${edit&&selRole>3?'<div class="pad row" style="margin:0"><button class="btn d" onclick="roleDel()">Hapus role</button></div>':''}</div>
 <p class="hint">${locked?'Role Admin selalu memiliki akses penuh agar sistem tidak terkunci.':edit?'Perubahan tersimpan otomatis dan berlaku pada login berikutnya.':'Anda hanya dapat melihat pengaturan ini.'}</p>`}
function tog(k,on){if(!can('rbac.ubah')||selRole===1)return;const s=new Set(db.perms[selRole]||[]),[m,a]=k.split('.');
 on?s.add(k):s.delete(k);if(on&&a!=='lihat')s.add(m+'.lihat');if(!on&&a==='lihat')ACT.forEach(x=>s.delete(m+'.'+x));
 db.perms[selRole]=[...s];save();rbac();toast('Hak akses diperbarui')}
function roleForm(){dlg(`<form onsubmit="roleSave(event)"><h3>Role baru</h3><label>Nama role<input name="nama" required></label><label>Keterangan<input name="ket"></label><div class="err" id="fe"></div>
 <div class="row"><button type="button" class="btn" onclick="closeDlg()">Batal</button><button class="btn p">Simpan</button></div></form>`)}
function roleSave(ev){ev.preventDefault();const f=new FormData(ev.target),n=f.get('nama').trim();
 if(db.roles.some(r=>r.nama.toLowerCase()===n.toLowerCase()))return $('#fe').textContent='Nama role sudah ada.';
 const id=nid(db.roles);db.roles.push({id,nama:n,ket:f.get('ket').trim()});db.perms[id]=[];selRole=id;save();closeDlg();rbac();toast('Role dibuat. Atur hak aksesnya.')}
function roleDel(){if(db.pengguna.some(u=>u.role_id===selRole))return toast('Role masih dipakai pengguna');
 db.roles=db.roles.filter(r=>r.id!==selRole);delete db.perms[selRole];selRole=1;save();rbac();toast('Role dihapus')}

/* ===== Ubah password ===== */
function pwForm(){$('#dd').classList.remove('open');dlg(`<form onsubmit="pwSave(event)"><h3>Ubah password</h3><label>Password lama<input name="a" type="password" required></label><label>Password baru (min. 6)<input name="b" type="password" minlength="6" required></label><label>Ulangi password baru<input name="c" type="password" required></label><div class="err" id="fe"></div>
 <div class="row"><button type="button" class="btn" onclick="closeDlg()">Batal</button><button class="btn p">Simpan</button></div></form>`)}
function pwSave(ev){ev.preventDefault();const f=new FormData(ev.target);
 if(f.get('a')!==me.password)return $('#fe').textContent='Password lama salah.';
 if(f.get('b')!==f.get('c'))return $('#fe').textContent='Konfirmasi tidak sama.';
 me.password=f.get('b');save();closeDlg();toast('Password diperbarui')}
draw();
