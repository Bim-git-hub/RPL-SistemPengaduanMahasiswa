(() => {
  'use strict';

  const KEY = 'sirena-pages-demo-v1';
  const KEY_SESSION = 'sirena-pages-session-v1';
  const LOGO = `<svg class="brand__mark" viewBox="0 0 40 40" role="img" aria-label="SIRENA" fill="none" xmlns="http://www.w3.org/2000/svg">
    <path d="M20 2.5 35.6 11.25v17.5L20 37.5 4.4 28.75v-17.5L20 2.5Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/>
    <path d="M11.5 24.6c0-4.7 3.8-8.5 8.5-8.5s8.5 3.8 8.5 8.5" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>
    <path d="M7.8 26.1c0-6.7 5.5-12.2 12.2-12.2s12.2 5.5 12.2 12.2" stroke="currentColor" stroke-width="1" stroke-linecap="round" opacity=".45"/>
    <circle cx="20" cy="26.6" r="2.4" fill="currentColor"/>
  </svg>`;
  const AUTH_ART = `<svg class="auth__art" viewBox="0 0 480 420" fill="none" role="img" aria-label="Ilustrasi kanal pengaduan yang terpantau">
    <g stroke="#c8ff3d" opacity=".55"><circle cx="240" cy="210" r="150" stroke-dasharray="2 10" class="orbit-spin"/><circle cx="240" cy="210" r="110" opacity=".5"/><path d="M240 46v328M76 210h328" opacity=".18"/></g>
    <path d="M150 268c0-50 40-90 90-90s90 40 90 90" stroke="#46f0ff" stroke-width="2.4" stroke-linecap="round"/><path d="M116 292c0-68 55-124 124-124s124 56 124 124" stroke="#46f0ff" stroke-width="1.3" stroke-linecap="round" opacity=".45"/><path d="M184 288c0-31 25-56 56-56s56 25 56 56" stroke="#c8ff3d" stroke-width="2.4" stroke-linecap="round"/>
    <g transform="rotate(-11 240 216)"><rect x="166" y="180" width="148" height="96" rx="12" stroke="#f4f5fa" stroke-width="2"/><path d="M196 180v96" stroke="#f4f5fa" stroke-width="1.4" stroke-dasharray="4 6" opacity=".6"/><path d="M214 210h64M214 226h44M214 242h54" stroke="#c8ff3d" stroke-width="3" stroke-linecap="round"/><circle cx="240" cy="258" r="3" fill="#c8ff3d"/></g><circle cx="240" cy="292" r="6" fill="#c8ff3d"/><circle cx="240" cy="292" r="13" stroke="#c8ff3d" opacity=".4"/><circle cx="102" cy="120" r="5" fill="#ff4fd8"/><circle cx="384" cy="300" r="5" fill="#46f0ff"/><path d="M102 120 188 196M384 300 300 250" stroke="#ff4fd8" stroke-width="1" opacity=".28"/>
  </svg>`;
  const BELL = `<svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M18 8a6 6 0 1 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9Z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/><path d="M10 21h4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>`;
  const ROLES = {mahasiswa:'Mahasiswa', petugas:'Petugas', admin:'Admin', pimpinan:'Pimpinan', satgas:'Satgas'};
  const USERS = [
    ['demo.mahasiswa@kampus.ac.id','mahasiswa','Demo Mahasiswa','DEMO-MAHASISWA','-','Sistem Informasi','-'],
    ['demo.petugas@kampus.ac.id','petugas','Demo Petugas','DEMO-PETUGAS','Akademik','-','Akademik'],
    ['demo.petugas.prodi@kampus.ac.id','petugas','Demo Petugas Prodi','DEMO-PETUGAS-PRODI','Prodi','-','Prodi'],
    ['demo.petugas.keuangan@kampus.ac.id','petugas','Demo Petugas Keuangan','DEMO-PETUGAS-KEUANGAN','Keuangan','-','Keuangan'],
    ['demo.petugas.sarpras@kampus.ac.id','petugas','Demo Petugas Sarana dan Prasarana','DEMO-PETUGAS-SARPRAS','Sarana dan Prasarana','-','Sarana dan Prasarana'],
    ['demo.petugas.kemahasiswaan@kampus.ac.id','petugas','Demo Petugas Kemahasiswaan','DEMO-PETUGAS-KEMAHASISWAAN','Kemahasiswaan','-','Kemahasiswaan'],
    ['demo.admin@kampus.ac.id','admin','Demo Admin','DEMO-ADMIN','Admin','-','Admin'],
    ['demo.pimpinan@kampus.ac.id','pimpinan','Demo Pimpinan','DEMO-PIMPINAN','-','-','-'],
    ['demo.satgas@kampus.ac.id','satgas','Demo Satgas','DEMO-SATGAS','Satgas','-','Satgas']
  ].map(([email,role,name,nim,unit,prodi,originalUnit]) => ({email,role,name,nim,unit:unit || originalUnit,prodi,password:'demo12345'}));
  const CATEGORIES = ['Akademik','Sarana dan Prasarana','Keuangan','Kekerasan / pelecehan','Layanan Mahasiswa','Keamanan','Lainnya'];
  const STATUSES = ['Baru','Diverifikasi','Diproses','Menunggu Pelapor','Selesai','Ditutup','Ditolak','Dibuka Kembali'];

  const esc = s => String(s ?? '').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
  const seed = () => [
    {id:1,ticket_number:'SRN-2026-0001',judul:'Jadwal kuliah berubah',uraian:'Data sintetis untuk demo GitHub Pages.',kategori:'Akademik',kategori_id:1,status:'Diproses',prioritas:'Sedang',unit:'Akademik',reporter:'demo.mahasiswa@kampus.ac.id',anonim:0,accessCode:'DEMO-0001',created_at:'2026-12-05',sensitive:false,riwayat:[['-','Baru','2026-12-05','Sistem'],['Baru','Diproses','2026-12-05','Admin']],tanggapan:[]},
    {id:2,ticket_number:'SRN-2026-0002',judul:'Lampu ruang kelas padam',uraian:'Contoh pengaduan anonim sintetis.',kategori:'Sarana dan Prasarana',kategori_id:2,status:'Baru',prioritas:'Sedang',unit:'Sarana dan Prasarana',reporter:null,anonim:1,accessCode:'DEMO-0002',created_at:'2026-12-05',sensitive:false,riwayat:[['-','Baru','2026-12-05','Sistem']],tanggapan:[]},
    {id:3,ticket_number:'SRN-2026-0003',judul:'Contoh kategori sensitif sintetis',uraian:'Tidak berisi kasus nyata. Hanya demo jalur Satgas.',kategori:'Kekerasan / pelecehan',kategori_id:4,status:'Diproses',prioritas:'Tinggi',unit:'Satgas',reporter:null,anonim:1,accessCode:'DEMO-0003',created_at:'2026-12-05',sensitive:true,riwayat:[['-','Baru','2026-12-05','Sistem'],['Baru','Diproses','2026-12-05','Admin']],tanggapan:[]}
  ];
  function load(){ try { const s=JSON.parse(localStorage.getItem(KEY)); if(s?.tickets) return s; } catch {} return {tickets:seed()}; }
  function save(s){ try { localStorage.setItem(KEY,JSON.stringify(s)); } catch {} }
  function loadUser(){ try { return JSON.parse(localStorage.getItem(KEY_SESSION)); } catch { return null; } }
  function saveUser(u){ try { u ? localStorage.setItem(KEY_SESSION,JSON.stringify(u)) : localStorage.removeItem(KEY_SESSION); } catch {} }

  let state=load();
  let user=loadUser();

  const route=()=> (location.hash.slice(1) || (user ? 'dashboard' : 'login')).split('/').filter(Boolean);
  const href=(key)=>({home:'dashboard',dashboard:'dashboard',buat:'buat',saya:'saya',cek:'cek',notifikasi:'notifikasi',admin:'admin',verifikasi:'verifikasi',kategori:'kategori',unit:'unit',pengguna:'pengguna',petugas:'petugas',satgas:'satgas',pimpinan:'pimpinan'}[key] || key);
  const link=(key,label)=>`<li><a href="#${href(key)}">${esc(label)}</a></li>`;
  const canSee=t=>{
    if(t.sensitive) return user?.role==='satgas';
    if(user?.role==='satgas') return false;
    if(user?.role==='mahasiswa') return t.anonim || t.reporter===user.email;
    return true;
  };
  const pageHead=(eyebrow,title,lede,right='')=>`<div class="page-head"><div><p class="eyebrow">${esc(eyebrow)}</p><h1>${esc(title)}</h1>${lede?`<p class="page-head__lede">${esc(lede)}</p>`:''}</div>${right}</div>`;
  const empty=(msg,kind='ticket')=>`<section class="card"><div class="empty">${kind==='ticket'?'<svg viewBox="0 0 120 70" fill="none" aria-hidden="true"><rect x="10" y="12" width="100" height="46" rx="7" stroke="currentColor" stroke-width="2"/><path d="M36 12v46" stroke="currentColor" stroke-width="1.6" stroke-dasharray="4 5"/><path d="M50 30h42M50 40h26" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>':''}<p>${esc(msg)}</p></div></section>`;
  const ticketList=rows=>rows.length?`<ul class="ticket-list">${rows.map(t=>`<li><a class="ticket" href="#tiket/${t.id}"><span class="ticket__main"><span class="ticket__id">${esc(t.ticket_number)}</span><span class="ticket__title">${esc(t.judul || 'Tanpa judul')}</span><span class="ticket__meta"><span>${esc(t.created_at)}</span>${t.anonim?'<span class="badge badge--anon">Anonim</span>':''}</span></span><span class="badge" data-status="${esc(t.status)}">${esc(t.status)}</span></a></li>`).join('')}</ul>`:empty('Belum ada tiket pada filter ini.');

  function shell(content,active='dashboard',title='SIRENA'){
    const role=user?.role || '';
    const roleLabel=ROLES[role] || 'Tamu';
    const name=user?.name || 'Tamu';
    const initial=name.trim()[0]?.toUpperCase() || '?';
    let primary=link('home','Beranda');
    if(role==='mahasiswa'){ primary+=link('buat','Buat Pengaduan')+link('saya','Tiket Saya'); }
    primary+=link('cek','Cek Anonim')+link('notifikasi','Notifikasi');
    let operations='';
    if(role==='admin'){ operations=`<p class="nav__label">Operasional</p><ul class="nav">${link('admin','Ringkasan Admin')+link('verifikasi','Verifikasi Tiket')+link('kategori','Kategori + SLA')+link('unit','Unit')+link('pengguna','Pengguna')}</ul>`; }
    else if(role==='petugas'){ operations=`<p class="nav__label">Operasional</p><ul class="nav">${link('petugas','Inbox Petugas')}</ul>`; }
    else if(role==='satgas'){ operations=`<p class="nav__label">Operasional</p><ul class="nav">${link('satgas','Jalur Satgas')}</ul>`; }
    else if(role==='pimpinan'){ operations=`<p class="nav__label">Operasional</p><ul class="nav">${link('pimpinan','Dashboard')}</ul>`; }
    // mark active
    const activeHref='#'+href(active);
    const navPrimary=primary.replace(`href="${activeHref}"`,`href="${activeHref}" class="is-active"`);
    const navOperations=operations.replace(`href="${activeHref}"`,`href="${activeHref}" class="is-active"`);

    document.title=(title && title!=='SIRENA' ? title+' · ' : '')+'SIRENA';
    return `<div class="shell"><aside class="sidebar"><a class="brand" href="#dashboard">${LOGO}<span><span class="brand__name">SIRENA</span><span class="brand__tag">Pengaduan Kampus</span></span></a><nav aria-label="Navigasi utama"><ul class="nav">${navPrimary}</ul>${navOperations}</nav><div class="sidebar__foot"><div class="who"><span class="avatar" aria-hidden="true">${esc(initial)}</span><span><span class="who__name">${esc(name)}</span><span class="who__role">${esc(roleLabel)}</span></span></div><button class="btn btn--sm btn--ghost btn--block" type="button" id="logout">Keluar</button></div></aside><div class="main"><header class="topbar"><div class="topbar__crumb">SIRENA <span class="text-lime">/</span> <strong>${esc(roleLabel)}</strong></div><div class="topbar__actions"><details class="notif-pop"><summary class="btn btn--sm btn--ghost notif-pop__btn" aria-label="Notifikasi">${BELL}<span class="notif-pop__label">Notifikasi</span></summary><div class="notif-panel" role="region" aria-label="Notifikasi terbaru"><div class="notif-panel__head"><strong>Notifikasi</strong></div><p class="muted small" style="margin:0">Belum ada notifikasi.</p><a class="btn btn--ghost btn--sm btn--block" href="#notifikasi">Lihat semua notifikasi</a></div></details>${role==='mahasiswa'?'<a class="btn btn--sm btn--primary" href="#buat">Lapor</a>':''}</div></header><main id="main" class="content">${content}</main><footer class="foot"><span>SIRENA · Sistem Pengaduan Mahasiswa</span> · <span>Kanal resmi kampus</span></footer></div></div>`;
  }

  function renderLogin(){
    document.title='Masuk · SIRENA';
    return `<div class="auth"><aside class="auth__aside"><a class="brand" href="#login">${LOGO}<span><span class="brand__name">SIRENA</span><span class="brand__tag">Pengaduan Kampus</span></span></a>${AUTH_ART}<div><p class="auth__quote">Suara mahasiswa, <span>terlacak</span> sampai tuntas — tanpa takut identitas terbuka.</p><div class="auth__status"><span class="badge badge--anon">Anonim terlindungi</span><span class="badge">SLA terpantau</span><span class="badge">Audit terekam</span></div></div></aside><main id="main" class="auth__main"><div class="auth-card"><a class="brand auth-card__brand" href="#login">${LOGO}<span><span class="brand__name">SIRENA</span><span class="brand__tag">Pengaduan Kampus</span></span></a><p class="eyebrow">Akses kampus</p><h1>Masuk</h1><p class="muted small">SSO kampus belum aktif. Gunakan email kampus dan kata sandi sebagai fallback resmi.</p><form class="form" id="login"><label class="field"><span>Email kampus</span><input id="email" name="email" type="email" required maxlength="191" autocomplete="email" placeholder="nama@kampus.ac.id"></label><label class="field"><span>Kata sandi</span><input id="password" name="password" type="password" required minlength="8" autocomplete="current-password" placeholder="Minimal 8 karakter"></label><button class="btn btn--primary btn--block" type="submit">Masuk <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></button><p id="login-error" class="alert alert--error" role="alert" hidden></p></form><div class="auth-card__foot"><p>Butuh memantau tiket anonim? <a href="#cek">Cek dengan nomor tiket + kode akses</a>.</p><p class="mono small" style="margin:0">Demo Pages statis · tanpa CSRF/percobaan login server · tanpa audit log server.</p></div></div></main></div>`;
  }

  function home(){
    const role=user.role, roleName=ROLES[role] || 'Pengguna';
    let quick=[];
    if(role==='admin'){ quick=[['verifikasi','Verifikasi tiket','Setujui, tolak, atau alihkan unit'],['kategori','Kategori + SLA','Atur batas respons dan penyelesaian'],['pengguna','Pengguna','Kelola akun petugas dan peran']]; }
    else if(role==='petugas'){ quick=[['petugas','Inbox petugas','Antrean tiket unit kamu'],['notifikasi','Notifikasi','Pengingat SLA dan permintaan info']]; }
    else if(role==='satgas'){ quick=[['satgas','Jalur satgas','Tiket sensitif terpisah dari unit'],['notifikasi','Notifikasi','Pengingat dan eskalasi']]; }
    else if(role==='pimpinan'){ quick=[['pimpinan','Dashboard pimpinan','Agregat kepatuhan SLA dan kepuasan'],['pimpinan','Ekspor CSV','Unduh ringkasan untuk rapat']]; }
    else { quick=[['buat','Buat pengaduan','Laporkan masalah baru'],['saya','Tiket saya','Pantau status dan percakapan'],['cek','Cek anonim','Akses tiket dengan kode akses']]; }
    return shell(`${pageHead('Ringkasan akun','Halo, '+user.name+'.','Ini ruang kerja kamu di SIRENA. UI mengikuti app asli; demo Pages statis ini tidak punya audit log server.',`<div class="pill-row"><span class="badge badge--anon">${esc(roleName)}</span>${user.unit?`<span class="badge">${esc(user.unit)}</span>`:''}</div>`)}<div class="split"><div class="stack"><section class="card"><div class="card__head"><h2>Identitas akun</h2><span class="card__hint">Terverifikasi kampus</span></div><dl class="kv"><dt>NIM / NIP</dt><dd>${esc(user.nim||'-')}</dd><dt>Email</dt><dd>${esc(user.email||'-')}</dd><dt>Peran</dt><dd>${esc(roleName)}</dd><dt>Unit</dt><dd>${esc(user.unit||'-')}</dd><dt>Prodi</dt><dd>${esc(user.prodi||'-')}</dd></dl></section><section class="card"><div class="card__head"><h2>Aksi cepat</h2><span class="card__hint">${esc(roleName)}</span></div><ul class="ticket-list">${quick.map(([k,t,d])=>`<li><a class="ticket" href="#${href(k)}"><span class="ticket__main"><span class="ticket__title">${esc(t)}</span><span class="ticket__meta">${esc(d)}</span></span><span class="text-lime" aria-hidden="true">&rarr;</span></a></li>`).join('')}</ul></section></div><aside class="stack"><section class="card card--accent"><p class="eyebrow">Komitmen privasi</p><h2>Anonim berarti anonim.</h2><p class="muted small">Pada tiket anonim, sistem tidak menyimpan identitas pelapor di data yang terlihat petugas. Yang tersimpan hanya nomor tiket dan hash kode akses.</p><a class="btn btn--ghost btn--sm" href="#cek">Pelajari cara cek tiket</a></section><section class="card"><div class="card__head"><h2>Status kanal</h2></div><div class="pill-row"><span class="badge" data-status="Diproses">SLA demo</span><span class="badge" data-status="Selesai">Audit tidak aktif</span><span class="badge" data-status="Baru">CSRF tidak aktif</span></div><p class="muted small" style="margin:14px 0 0">Scan SLA tidak berjalan di Pages; app PHP lokal yang menjalankan php spark sla:scan.</p></section></aside></div>`,'dashboard','Beranda');
  }

  function buat(){
    return shell(`${pageHead('Lapor · F-02','Buat pengaduan','Tulis kronologi sedetail mungkin. Kategori dan uraian wajib. Uraian disimpan terenkripsi.',`<a class="btn btn--ghost btn--sm" href="#saya">Lihat tiket saya</a>`)}<div class="split"><section class="card"><form class="form" id="create"><div class="grid-2"><label class="field"><span>Kategori</span><select id="kategori_id" name="kategori_id" required><option value="">Pilih kategori</option>${CATEGORIES.map((c,i)=>`<option value="${i+1}">${esc(c)}</option>`).join('')}</select></label><label class="field"><span>Judul <em class="muted">(opsional)</em></span><input id="judul" name="judul" maxlength="191" placeholder="Ringkas masalahnya"></label></div><label class="field"><span>Uraian</span><textarea id="uraian" name="uraian" required rows="9" placeholder="Apa yang terjadi, kapan, di mana, dan siapa yang terlibat. Jangan cantumkan data pribadi orang lain jika tidak perlu."></textarea></label><label class="check"><input type="checkbox" name="anonim" value="1"><span><strong>Kirim sebagai anonim</strong><br><span class="muted small">Identitas disembunyikan dari petugas. Simpan nomor tiket dan kode akses yang ditampilkan sekali.</span></span></label><label class="field"><span>Lampiran <em class="muted">(maks 5 file · 10 MB/file)</em></span><input id="lampiran" name="lampiran[]" type="file" multiple accept=".pdf,.jpg,.jpeg,.png,.mp4,application/pdf,image/jpeg,image/png,video/mp4" disabled><span class="form-note">Format: PDF, JPG, PNG, MP4. File disimpan terenkripsi. <strong>Demo Pages statis tidak menyimpan lampiran.</strong></span></label><div class="form-actions"><button class="btn btn--primary" type="submit">Kirim pengaduan <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M4 12 20 4l-3 16-5-6-8-2Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/></svg></button><a class="btn btn--ghost" href="#dashboard">Batal</a></div><div id="created"></div></form></section><aside class="stack"><section class="card card--accent"><p class="eyebrow">Panduan singkat</p><ol class="muted small" style="padding-left:18px;margin:0;display:grid;gap:10px"><li>Pilih kategori yang paling dekat. Kategori menentukan SLA dan unit penanggung jawab.</li><li>Tulis fakta, bukan dugaan. Sertakan tanggal dan lokasi bila ada.</li><li>Untuk kasus sensitif, centang anonim. Sistem tidak menampilkan identitasmu ke petugas.</li><li>Simpan nomor tiket. Tanpa nomor + kode akses, tiket anonim tidak bisa dibuka lagi.</li></ol></section><section class="card"><div class="card__head"><h3>Privasi</h3></div><p class="muted small" style="margin:0">Uraian dienkripsi saat disimpan. Lampiran juga dienkripsi. Akses petugas dibatasi RBAC dan tercatat di audit log.</p></section></aside></div>`,'buat','Buat Pengaduan');
  }

  function saya(){
    return shell(`${pageHead('Pelapor · F-04','Tiket saya','Semua pengaduan yang kamu buat, lengkap dengan status dan tenggat SLA.',`<a class="btn btn--primary btn--sm" href="#buat">Buat pengaduan</a>`)}<section class="card"><form class="form" id="filter"><div class="grid-2"><label class="field"><span>Filter status</span><select id="status" name="status"><option value="">Semua status</option>${STATUSES.map(s=>`<option value="${esc(s)}">${esc(s)}</option>`).join('')}</select></label><div class="field" style="justify-content:flex-end"><button class="btn btn--ghost" type="submit">Terapkan filter</button></div></div></form></section><div class="section-title"><h2>Daftar tiket</h2><span id="count"></span></div><div id="list"></div>`,'saya','Tiket Saya');
  }

  function cek(){ return shell(`${pageHead('Akses anonim · F-03','Cek pengaduan anonim','Masukkan nomor tiket dan kode akses. Kode hanya ditampilkan sekali saat pengaduan dibuat.')}<section class="card"><form class="form" id="check"><div class="grid-2"><label class="field"><span>Nomor tiket</span><input id="ticket_number" name="ticket_number" required maxlength="32" placeholder="PM-2026-XXXX" value="SRN-2026-0002"></label><label class="field"><span>Kode akses</span><input id="access_code" name="access_code" required maxlength="64" placeholder="Kode rahasia" value="DEMO-0002"></label></div><div class="form-actions"><button class="btn btn--primary" type="submit">Buka tiket</button><a class="btn btn--ghost" href="#buat">Buat pengaduan baru</a></div></form><div id="result"></div></section>`,'cek','Cek Pengaduan Anonim'); }

  function ticketDetail(t){
    if(!t || !canSee(t)){ return shell(`${pageHead('Akses tiket','Tidak bisa dibuka.')}<section class="card card--danger"><div class="alert alert--error" role="alert" style="margin:0"><strong>Tidak bisa dibuka.</strong></div><div class="form-actions" style="margin-top:16px"><a class="btn btn--ghost" href="#saya">Kembali ke tiket saya</a><a class="btn btn--primary" href="#cek">Cek tiket anonim</a></div></section>`,'dashboard','Tiket Tidak Ditemukan'); }
    const timeline=t.riwayat.map(r=>`<li><time>${esc(r[2])}</time><span class="timeline__body">${esc(r[0]||'-')} &rarr; <strong>${esc(r[1])}</strong><br><span class="muted small">${esc(r[3]||'')}</span></span></li>`).join('');
    return shell(`${pageHead('Tiket',t.ticket_number,t.judul || 'Tanpa judul',`<div class="pill-row"><span class="badge" data-status="${esc(t.status)}">${esc(t.status)}</span><span class="badge">Prioritas ${esc(t.prioritas)}</span>${t.anonim?'<span class="badge badge--anon">Anonim</span>':''}${t.sensitive?'<span class="badge badge--sensitive">Sensitif</span>':''}</div>`)}<div class="split"><div class="stack"><section class="card" id="uraian"><div class="card__head"><h2>Uraian</h2><span class="card__hint">Terenkripsi at rest</span></div><p style="white-space:pre-wrap;margin:0">${esc(t.uraian||'-')}</p></section><section class="card"><div class="card__head"><h2>Lampiran</h2><span class="card__hint">0 file</span></div><p class="muted small" style="margin:0">Tidak ada lampiran.</p></section><section class="card"><div class="card__head"><h2>Percakapan</h2><span class="card__hint">${t.tanggapan.length} pesan</span></div>${t.tanggapan.length?`<div class="chat">${t.tanggapan.map(x=>`<article class="chat__item"><div class="chat__meta"><strong>${esc(x[0])}</strong><time>${esc(x[1])}</time></div><p class="chat__body">${esc(x[2])}</p></article>`).join('')}</div>`:'<div class="empty"><p>Belum ada percakapan.</p></div>'}</section></div><aside class="stack"><section class="card"><div class="card__head"><h2>Ringkasan</h2></div><dl class="meta-grid"><div class="meta"><dt>Kategori</dt><dd>${esc(t.kategori||'-')}</dd></div><div class="meta"><dt>Unit</dt><dd>${esc(t.unit||'-')}</dd></div><div class="meta"><dt>Anonim</dt><dd>${t.anonim?'Ya':'Tidak'}</dd></div><div class="meta"><dt>Respons pertama</dt><dd>-</dd></div><div class="meta"><dt>SLA selesai</dt><dd>-</dd></div><div class="meta"><dt>Dibuat</dt><dd>${esc(t.created_at||'-')}</dd></div></dl></section><section class="card"><div class="card__head"><h2>Linimasa status</h2></div><ol class="timeline">${timeline}</ol></section></aside></div>`,'saya','Detail Tiket');
  }

  function simplePage(title,eyebrow,body,active){ return shell(pageHead(eyebrow,title)+body,active,title); }

  function render(){
    const app=document.getElementById('app');
    const [r,arg]=route();
    if(!user && r!=='login' && r!=='cek'){ location.hash='#login'; return; }

    let html='';
    if(!user && r==='login'){ html=renderLogin(); }
    else if(!user && r==='cek'){ // public anonymous access on Pages demo
      const tmp=user; user={role:'mahasiswa',name:'Tamu',unit:'-',email:'',nim:'-',prodi:'-'}; html=cek(); user=tmp;
    }
    else if(r==='dashboard'||r==='home'){ html=home(); }
    else if(r==='buat'){ html=buat(); }
    else if(r==='saya'){ html=saya(); }
    else if(r==='cek'){ html=cek(); }
    else if(r==='notifikasi'){ html=simplePage('Notifikasi','Notifikasi','<section class="card"><div class="empty"><p>Belum ada notifikasi.</p></div></section>','notifikasi'); }
    else if(r==='tiket'){ html=ticketDetail(state.tickets.find(t=>String(t.id)===String(arg)||t.ticket_number===arg)); }
    else if(r==='admin'){ html=simplePage('Ringkasan Admin','Operasional',`<section class="card"><div class="card__head"><h2>Ringkasan Admin</h2></div>${ticketList(state.tickets.filter(t=>!t.sensitive))}<p class="muted small">Demo statis; tidak ada edit DB, audit log server, atau RBAC server.</p></section>`,'admin'); }
    else if(r==='verifikasi'){ html=simplePage('Verifikasi Tiket','Operasional',`<section class="card"><div class="card__head"><h2>Verifikasi Tiket</h2></div>${ticketList(state.tickets.filter(t=>!t.sensitive))}</section>`,'verifikasi'); }
    else if(r==='kategori'){ html=simplePage('Kategori + SLA','Operasional','<section class="card"><p class="muted small">Kategori demo sintetis. Edit kategori tidak tersimpan di versi Pages.</p></section>','kategori'); }
    else if(r==='unit'){ html=simplePage('Unit','Operasional','<section class="card"><p class="muted small">Unit demo sintetis. Edit unit tidak tersimpan di versi Pages.</p></section>','unit'); }
    else if(r==='pengguna'){ html=simplePage('Pengguna','Operasional','<section class="card"><p class="muted small">Akun demo sintetis. Kelola pengguna tidak tersedia di versi Pages.</p></section>','pengguna'); }
    else if(r==='petugas'){ html=simplePage('Inbox Petugas','Operasional',`<section class="card"><div class="card__head"><h2>Inbox Petugas</h2></div>${ticketList(state.tickets.filter(t=>!t.sensitive&&t.status!=='Ditutup'))}</section>`,'petugas'); }
    else if(r==='satgas'){ html=simplePage('Jalur Satgas','Operasional',`<section class="card"><div class="card__head"><h2>Jalur Satgas</h2></div>${ticketList(state.tickets.filter(t=>t.sensitive))}</section>`,'satgas'); }
    else if(r==='pimpinan'){ const total=state.tickets.length, done=state.tickets.filter(t=>t.status==='Ditutup'||t.status==='Selesai').length, sens=state.tickets.filter(t=>t.sensitive).length; html=simplePage('Dashboard','Pimpinan',`<div class="grid-3"><section class="card stat"><div class="stat__num">${total}</div><p class="muted small">Total tiket</p></section><section class="card stat"><div class="stat__num">${done}</div><p class="muted small">Selesai/Ditutup</p></section><section class="card stat"><div class="stat__num">${sens}</div><p class="muted small">Sensitif</p></section></div><section class="card"><p class="muted small">Agregat demo lokal; bukan laporan server.</p></section>`,'pimpinan'); }
    else { html=home(); }

    app.innerHTML=html;

    const login=document.getElementById('login');
    if(login){ login.onsubmit=e=>{ e.preventDefault(); const email=document.getElementById('email').value.trim().toLowerCase(); const password=document.getElementById('password').value; const found=USERS.find(u=>u.email===email&&u.password===password); const err=document.getElementById('login-error'); if(!found){ err.hidden=false; err.textContent='Periksa kembali isian berikut: Email kampus atau kata sandi demo salah.'; return; } user=found; saveUser(user); location.hash='#dashboard'; }; }
    const logout=document.getElementById('logout'); if(logout){ logout.onclick=()=>{ user=null; saveUser(null); location.hash='#login'; }; }
    const create=document.getElementById('create'); if(create){ create.onsubmit=e=>{ e.preventDefault(); const catIndex=Math.max(0,parseInt(document.getElementById('kategori_id').value,10)-1); const category=CATEGORIES[catIndex]||'Lainnya'; const anonim=e.target.anonim.checked?1:0; const id=Date.now(); const t={id,ticket_number:'SRN-DEMO-'+id,judul:document.getElementById('judul').value.trim()||'Tanpa judul',uraian:document.getElementById('uraian').value.trim(),kategori:category,kategori_id:catIndex+1,status:'Baru',prioritas:'Sedang',unit:'Belum dialihkan',reporter:anonim?null:user.email,anonim,accessCode:'DEMO-'+Math.floor(1000+Math.random()*9000),created_at:new Date().toISOString().slice(0,10),sensitive:category.includes('Kekerasan'),riwayat:[['-','Baru',new Date().toISOString().slice(0,10),'Sistem']],tanggapan:[]}; state.tickets.unshift(t); save(state); document.getElementById('created').innerHTML=`<div class="alert alert--info" style="margin-top:14px">Tersimpan demo. Nomor tiket <b>${t.ticket_number}</b>. Kode akses sekali tampil demo: <b>${t.accessCode}</b>. <a href="#tiket/${t.id}">Cek detail</a></div>`; }; }
    const filter=document.getElementById('filter'); if(filter){ filter.onsubmit=e=>{e.preventDefault(); renderSaya(document.getElementById('status').value);}; renderSaya(''); }
    const check=document.getElementById('check'); if(check){ check.onsubmit=e=>{ e.preventDefault(); const id=document.getElementById('ticket_number').value.trim(); const code=document.getElementById('access_code').value.trim(); const t=state.tickets.find(x=>(x.ticket_number===id||String(x.id)===id)&&x.accessCode===code); document.getElementById('result').innerHTML=t?`<div class="section-title"><h2>Tiket ${esc(t.ticket_number)}</h2><span class="badge" data-status="${esc(t.status)}">${esc(t.status)}</span></div><section class="card"><dl class="meta-grid"><div class="meta"><dt>Dibuat</dt><dd>${esc(t.created_at||'-')}</dd></div><div class="meta"><dt>Prioritas</dt><dd>${esc(t.prioritas||'-')}</dd></div><div class="meta"><dt>Judul</dt><dd>${esc(t.judul||'-')}</dd></div></dl><div class="divider"></div><p class="field-label">Uraian</p><p style="white-space:pre-wrap;margin:0">${esc(t.uraian||'-')}</p></section>`:'<div class="alert alert--error" role="alert" style="margin-top:14px"><strong>Nomor tiket atau kode akses tidak cocok.</strong></div>'; }; }
  }

  function renderSaya(status){ const rows=state.tickets.filter(t=>canSee(t)).filter(t=>!status||t.status===status); const list=document.getElementById('list'); const count=document.getElementById('count'); if(list) list.innerHTML=ticketList(rows); if(count) count.textContent=rows.length+' tiket'; }

  addEventListener('hashchange',render); render();
})();
