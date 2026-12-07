document.addEventListener('DOMContentLoaded',()=>{
 const form=document.getElementById('review-form'), list=document.getElementById('reviews-list');
 const error=document.getElementById('review-error'), success=document.getElementById('review-success');
 const esc=s=>String(s??'').replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
 async function loadReviews(){
  if(!list)return;
  try{const r=await fetch('backend/reviews/get-reviews.php');const j=await r.json();if(!j.success)throw Error();
   list.innerHTML=j.data.length?j.data.map(x=>`<article class="review-card"><div class="review-card-top"><strong>${esc(x.name)}</strong><span class="stars">${'★'.repeat(Number(x.rating))}${'☆'.repeat(5-Number(x.rating))}</span></div><p>${esc(x.message)}</p><small>${new Date(x.created_at.replace(' ','T')+'Z').toLocaleDateString('id-ID',{day:'numeric',month:'long',year:'numeric'})}</small></article>`).join(''):'<p class="muted">Belum ada ulasan yang ditampilkan. Jadilah yang pertama memberikan ulasan!</p>';
  }catch(e){list.innerHTML='<p class="muted">Ulasan belum dapat dimuat.</p>';}
 }
 form?.addEventListener('submit',async e=>{
  e.preventDefault();error.textContent='';success.hidden=true;
  const data=new FormData(form);
  if(!String(data.get('name')).trim()||!String(data.get('message')).trim()||!data.get('rating')){error.textContent='Lengkapi nama, rating, dan ulasan terlebih dahulu.';return;}
  const btn=form.querySelector('button[type="submit"]');btn.disabled=true;btn.textContent='Mengirim...';
  try{const r=await fetch(form.action,{method:'POST',body:data,headers:{'Accept':'application/json'}});const j=await r.json();if(!r.ok||!j.success)throw Error(j.message||'Ulasan gagal dikirim.');form.reset();success.textContent=j.message;success.hidden=false;}
  catch(err){error.textContent=err.message||'Terjadi kesalahan. Coba lagi.';}
  finally{btn.disabled=false;btn.textContent='Kirim Ulasan';}
 });
 loadReviews();
});
