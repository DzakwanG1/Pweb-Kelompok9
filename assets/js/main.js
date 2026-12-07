document.addEventListener('DOMContentLoaded', () => {
  const toggle=document.querySelector('.nav-toggle'), nav=document.querySelector('.main-nav');
  if(toggle&&nav) toggle.addEventListener('click',()=>{const open=nav.classList.toggle('is-open');toggle.setAttribute('aria-expanded',String(open));});
  const list=document.getElementById('menu-list');
  if(!list) return;
  const search=document.getElementById('menu-search'), filters=document.getElementById('menu-filters'), count=document.getElementById('menu-count');
  let menus=[], category='Semua';
  const rupiah=n=>'Rp'+Number(n).toLocaleString('id-ID');
  const esc=s=>String(s??'').replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
  function render(){
    const q=(search?.value||'').toLowerCase().trim();
    const rows=menus.filter(m=>(category==='Semua'||m.category===category)&&m.name.toLowerCase().includes(q));
    if(count) count.textContent=`${rows.length} menu ditemukan`;
    list.innerHTML=rows.length?rows.map(m=>`<article class="menu-card"><div class="menu-card-image">${m.image?`<img src="${esc(m.image)}" alt="${esc(m.name)}" loading="lazy">`:`<div class="image-placeholder">SADIDA</div>`}<span class="category-pill">${esc(m.category)}</span></div><div class="menu-card-body"><h3>${esc(m.name)}</h3><p>${esc(m.description||'Pilihan lezat dari Sadida Fried Chicken.')}</p><div class="menu-card-bottom"><strong>${rupiah(m.price)}</strong><a class="order-link" target="_blank" rel="noopener" href="https://wa.me/62877770067640?text=${encodeURIComponent('Halo Sadida, saya ingin pesan '+m.name)}">Pesan ↗</a></div></div></article>`).join(''):'<p class="empty-state">Menu tidak ditemukan. Coba kata kunci lain.</p>';
  }
  fetch('backend/menu/get-menu.php').then(r=>r.json()).then(json=>{if(!json.success)throw Error(json.message||'Gagal memuat menu');menus=json.data||[];render();}).catch(()=>{list.innerHTML='<p class="empty-state">Menu belum dapat dimuat. Pastikan database sudah disiapkan.</p>';});
  search?.addEventListener('input',render);
  filters?.addEventListener('click',e=>{const b=e.target.closest('[data-category]');if(!b)return;category=b.dataset.category;filters.querySelectorAll('button').forEach(x=>x.classList.toggle('active',x===b));render();});
});
