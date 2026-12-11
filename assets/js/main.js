document.addEventListener('DOMContentLoaded', () => {
  const toggle=document.querySelector('.nav-toggle'), nav=document.querySelector('.main-nav');
  if(toggle&&nav) toggle.addEventListener('click',()=>{const open=nav.classList.toggle('is-open');toggle.setAttribute('aria-expanded',String(open));});
  // Ulasan di beranda (hanya muncul kalau ada ulasan yang sudah disetujui admin)
  const homeReviews=document.getElementById('home-reviews'), homeList=document.getElementById('home-reviews-list');
  if(homeReviews&&homeList){
    const e=s=>String(s??'').replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
    fetch('backend/reviews/get-reviews.php').then(r=>r.json()).then(j=>{
      const rows=(j.success&&j.data||[]).slice(0,3); if(!rows.length) return;
      homeList.innerHTML=rows.map(x=>{const t=String(x.message||''); const msg=t.length>160?t.slice(0,157)+'...':t; const n=Math.max(0,Math.min(5,Number(x.rating)||0));
        const foto=x.photo?`<img class="voice-photo" src="${e(x.photo)}" alt="Foto dari ${e(x.name)}" loading="lazy">`:''; return `<article class="voice-card">${foto}<span class="stars">${'★'.repeat(n)}${'☆'.repeat(5-n)}</span><p>${e(msg)}</p><strong>${e(x.name)}</strong></article>`;}).join('');
      homeReviews.hidden=false;
    }).catch(()=>{});
  }
  const list=document.getElementById('menu-list');
  if(!list) return;
  const search=document.getElementById('menu-search'), filters=document.getElementById('menu-filters'), count=document.getElementById('menu-count');
  let menus=[], category='Semua';
  const rupiah=n=>'Rp'+Number(n).toLocaleString('id-ID');
  const esc=s=>String(s??'').replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
  // Badge kecil: Favorit (menu pilihan admin), Hemat, atau Jumbo
  function badgeMenu(m){
    const n=String(m.name||'').toLowerCase();
    let b=null;
    if(Number(m.is_featured)===1) b=['Favorit','is-favorit']; else if(n.includes('hemat')) b=['Hemat','is-hemat']; else if(n.includes('jumbo')) b=['Jumbo',''];
    return b?`<span class="menu-badge ${b[1]}">${b[0]}</span>`:'';
  }
  // Deskripsi cadangan kalau kolom description di database kosong
  function deskripsiMenu(m){
    const n=String(m.name||'').toLowerCase(), c=m.category;
    if(c==='Minuman') return 'Minuman dingin penyegar untuk menemani makanmu.';
    if(c==='Tambahan') return 'Tambahan pelengkap supaya makannya makin puas.';
    let base;
    if(n.includes('paket')) base=n.includes('es teh')?'Ayam crispy + es teh dingin':(n.includes('air mineral')?'Ayam crispy + air mineral':'Ayam crispy + minuman');
    else if(n.includes('geprek bakar')) base='Ayam geprek bakar';
    else if(n.includes('clbk')) base='Ayam CLBK';
    else if(n.includes('nasi')) base='Nasi hangat + ayam crispy';
    else base='Ayam crispy renyah';
    const extra=n.includes('saus siram')?' dengan saus siram':(n.includes('sambal')?' dengan sambal':(n.includes('saus sachet')?' dengan saus sachet':''));
    const porsi=n.includes('jumbo')?' Porsi jumbo.':(n.includes('hemat')?' Porsi hemat, harga bersahabat.':'');
    return base+extra+'.'+porsi;
  }
  function render(){
    const q=(search?.value||'').toLowerCase().trim();
    const rows=menus.filter(m=>(category==='Semua'||m.category===category)&&m.name.toLowerCase().includes(q));
    if(count) count.textContent=`${rows.length} menu ditemukan`;
    list.innerHTML=rows.length?rows.map(m=>`<article class="menu-card"><div class="menu-card-image">${m.image?`<img src="${esc(m.image)}" alt="${esc(m.name)}" loading="lazy">`:`<div class="image-placeholder">SADIDA</div>`}<span class="category-pill">${esc(m.category)}</span>${badgeMenu(m)}</div><div class="menu-card-body"><h3>${esc(m.name)}</h3><p>${esc(m.description||deskripsiMenu(m))}</p><div class="menu-card-bottom"><strong>${rupiah(m.price)}</strong><a class="order-link" target="_blank" rel="noopener" href="https://wa.me/62877770067640?text=${encodeURIComponent('Halo Sadida, saya ingin pesan '+m.name)}">Pesan ↗</a></div></div></article>`).join(''):'<p class="empty-state">Menu tidak ditemukan. Coba kata kunci lain.</p>';
  }
  fetch('backend/menu/get-menu.php').then(r=>r.json()).then(json=>{if(!json.success)throw Error(json.message||'Gagal memuat menu');menus=json.data||[];render();}).catch(()=>{list.innerHTML='<p class="empty-state">Menu belum dapat dimuat. Pastikan database sudah disiapkan.</p>';});
  search?.addEventListener('input',render);
  filters?.addEventListener('click',e=>{const b=e.target.closest('[data-category]');if(!b)return;category=b.dataset.category;filters.querySelectorAll('button').forEach(x=>x.classList.toggle('active',x===b));render();});
});
