document.addEventListener('DOMContentLoaded',()=>{
 const form=document.getElementById('review-form'), list=document.getElementById('reviews-list');
 const error=document.getElementById('review-error'), success=document.getElementById('review-success');
 const esc=s=>String(s??'').replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));

 const photoInput=document.getElementById('review-photo'), photoDrop=document.getElementById('photo-drop');
 const photoPreview=document.getElementById('photo-preview'), photoImg=document.getElementById('photo-preview-img'), photoRemove=document.getElementById('photo-remove');
 const TIPE_OK=['image/jpeg','image/png','image/webp'], BATAS_ASLI=25*1024*1024, SISI_MAKS=1280, BATAS_KIRIM=3*1024*1024;
 let photoBlob=null, photoUrl=null, photoTugas=null;

 function bacaGambar(file){
  return new Promise((ok,gagal)=>{
   const u=URL.createObjectURL(file), img=new Image();
   img.onload=()=>{URL.revokeObjectURL(u);ok(img);};
   img.onerror=()=>{URL.revokeObjectURL(u);gagal(new Error('Foto tidak bisa dibaca. Coba foto lain.'));};
   img.src=u;
  });
 }
 async function kecilkan(file){
  const img=await bacaGambar(file);
  const skala=Math.min(1,SISI_MAKS/Math.max(img.naturalWidth,img.naturalHeight));
  const w=Math.max(1,Math.round(img.naturalWidth*skala)), h=Math.max(1,Math.round(img.naturalHeight*skala));
  const c=document.createElement('canvas'); c.width=w; c.height=h;
  const ctx=c.getContext('2d'); ctx.fillStyle='#fff'; ctx.fillRect(0,0,w,h); ctx.drawImage(img,0,0,w,h);
  return new Promise((ok,gagal)=>c.toBlob(b=>b?ok(b):gagal(new Error('Foto gagal diproses. Coba foto lain.')),'image/jpeg',.82));
 }
 function hapusFoto(){
  photoBlob=null; photoTugas=null;
  if(photoUrl){URL.revokeObjectURL(photoUrl);photoUrl=null;}
  if(photoInput) photoInput.value='';
  if(photoPreview) photoPreview.hidden=true;
  if(photoDrop) photoDrop.hidden=false;
 }
 photoInput?.addEventListener('change',()=>{
  error.textContent='';
  const file=photoInput.files&&photoInput.files[0];
  if(!file){hapusFoto();return;}
  if(!TIPE_OK.includes(file.type)){hapusFoto();error.textContent='Format foto harus JPG, PNG, atau WEBP.';return;}
  if(file.size>BATAS_ASLI){hapusFoto();error.textContent='Foto terlalu besar. Pilih foto di bawah 25 MB.';return;}
  photoTugas=kecilkan(file).then(blob=>{
   if(blob.size>BATAS_KIRIM) throw new Error('Foto masih terlalu besar setelah dikecilkan. Pilih foto lain.');
   photoBlob=blob;
   if(photoUrl) URL.revokeObjectURL(photoUrl);
   photoUrl=URL.createObjectURL(blob); photoImg.src=photoUrl;
   photoPreview.hidden=false; photoDrop.hidden=true;
  }).catch(err=>{hapusFoto();error.textContent=err.message||'Foto gagal diproses.';});
 });
 photoRemove?.addEventListener('click',()=>{hapusFoto();photoInput?.click();});

 let dialog=null;
 function bukaFoto(src,alt){
  if(!dialog){
   dialog=document.createElement('dialog'); dialog.className='photo-dialog';
   dialog.innerHTML='<img alt=""><button type="button" class="photo-dialog-close" aria-label="Tutup foto">×</button>';
   dialog.addEventListener('click',e=>{if(e.target===dialog||e.target.closest('.photo-dialog-close'))dialog.close();});
   document.body.appendChild(dialog);
  }
  const img=dialog.querySelector('img'); img.src=src; img.alt=alt||'Foto ulasan';
  dialog.showModal();
 }
 list?.addEventListener('click',e=>{
  const b=e.target.closest('.review-photo'); if(!b)return;
  bukaFoto(b.dataset.src,b.dataset.alt);
 });

 async function loadReviews(){
  if(!list)return;
  try{const r=await fetch('backend/reviews/get-reviews.php');const j=await r.json();if(!j.success)throw Error();
   list.innerHTML=j.data.length?j.data.map(x=>{
    const foto=x.photo?`<button type="button" class="review-photo" data-src="${esc(x.photo)}" data-alt="Foto dari ${esc(x.name)}" aria-label="Lihat foto dari ${esc(x.name)}"><img src="${esc(x.photo)}" alt="Foto dari ${esc(x.name)}" loading="lazy"></button>`:'';
    return `<article class="review-card"><div class="review-card-top"><strong>${esc(x.name)}</strong><span class="stars">${'★'.repeat(Number(x.rating))}${'☆'.repeat(5-Number(x.rating))}</span></div><p>${esc(x.message)}</p>${foto}<small>${new Date(x.created_at.replace(' ','T')+'Z').toLocaleDateString('id-ID',{day:'numeric',month:'long',year:'numeric'})}</small></article>`;
   }).join(''):'<p class="muted">Belum ada ulasan yang ditampilkan. Jadilah yang pertama memberikan ulasan!</p>';
  }catch(e){list.innerHTML='<p class="muted">Ulasan belum dapat dimuat.</p>';}
 }

 form?.addEventListener('submit',async e=>{
  e.preventDefault();error.textContent='';success.hidden=true;
  const btn=form.querySelector('button[type="submit"]');
  if(photoTugas){btn.disabled=true;btn.textContent='Memproses foto...';await photoTugas;btn.disabled=false;btn.textContent='Kirim Ulasan';if(error.textContent)return;}
  const data=new FormData(form);
  if(!String(data.get('name')).trim()||!String(data.get('message')).trim()||!data.get('rating')){error.textContent='Lengkapi nama, rating, dan ulasan terlebih dahulu.';return;}
  // Kirim versi foto yang sudah dikecilkan (bukan file asli dari galeri).
  data.delete('photo'); if(photoBlob) data.set('photo',photoBlob,'foto-ulasan.jpg');
  btn.disabled=true;btn.textContent=photoBlob?'Mengunggah...':'Mengirim...';
  try{const r=await fetch(form.action,{method:'POST',body:data,headers:{'Accept':'application/json'}});
   let j; try{j=await r.json();}catch(_){throw Error(r.status===413?'Ukuran foto terlalu besar. Pilih foto lain.':'Ulasan gagal dikirim. Coba lagi.');}
   if(!r.ok||!j.success)throw Error(j.message||'Ulasan gagal dikirim.');
   form.reset();hapusFoto();success.textContent=j.message;success.hidden=false;}
  catch(err){error.textContent=err.message||'Terjadi kesalahan. Coba lagi.';}
  finally{btn.disabled=false;btn.textContent='Kirim Ulasan';}
 });
 loadReviews();
});
