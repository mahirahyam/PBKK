const dialog=document.querySelector('#confirmBox')
const messages={
  categoryDelete:'Hapus kategori ini dari grup? Tindakan ini permanen.',
  remove:'Anggota kehilangan akses grup. Riwayat transaksi tetap disimpan.',
  delete:'Transaksi dan semua bagiannya akan dihapus permanen.',
  rotate:'Kode dan tautan lama tidak bisa dipakai lagi.',
  transfer:'Anggota ini akan menjadi Admin. Kamu berubah menjadi User.',
  leave:'Kamu perlu undangan baru untuk kembali.',
  archive:'Grup menjadi hanya baca hingga diaktifkan kembali.',
  verify:'Pastikan uang sudah diterima atau saldo impas disetujui. Pelunasan ini bersifat final.',
  cancel:'Tagihan akan kembali terbuka.'
}
document.querySelectorAll('[data-confirm]').forEach(btn=>{
  btn.onclick=e=>{
    e.preventDefault()
    dialog.querySelector('p').textContent=messages[btn.dataset.confirm]
    dialog.returnValue=''
    dialog.onclose=()=>{if(dialog.returnValue==='yes')btn.form.requestSubmit()}
    dialog.showModal()
  }
})
document.querySelectorAll('[data-copy]').forEach(btn=>btn.onclick=async()=>{
  try {await navigator.clipboard.writeText(btn.dataset.copy);btn.textContent='Tersalin'}
  catch {window.prompt('Salin secara manual',btn.dataset.copy)}
})
setTimeout(()=>document.querySelector('.alert-success')?.remove(),3500)
const entry=document.querySelector('#entry form')
if(entry){
  const f=entry.elements
  const fmt=n=>n.toLocaleString('id-ID')
  function preview(){
    const total=Number(f.amount.value.replace(/\D/g,'').slice(0,12))
    f.amount.value=total?fmt(total):''
    const mode=f.mode.value
    const rows=[...entry.querySelectorAll('.participant')]
    const selected=rows.filter(r=>r.querySelector('input').checked)
    let sum=0
    for(const r of rows){
      const enabled=selected.includes(r)
      const part=r.querySelector('.part'),order=r.querySelector('.order')
      part.hidden=part.disabled=!enabled||mode==='equal'
      order.hidden=order.disabled=!enabled||mode!=='item'
      part.required=!part.disabled
      order.required=!order.disabled
      part.placeholder=mode==='percent'?'Persentase (%)':'Nominal (Rp)'
      r.querySelector('output').value=''
      if(!part.disabled)sum+=Number(part.value)
    }
    const n=selected.length
    const amounts=selected.map(r=>{
      const v=Number(r.querySelector('.part').value)
      return mode==='equal'?Math.floor(total/n):mode==='percent'?Math.floor(total*v/100):v
    })
    const rest=total-amounts.reduce((a,b)=>a+b,0)
    let valid=n&&total>=n&&(mode==='equal'||(mode==='percent'?sum===100:sum===total))
    selected.forEach((r,i)=>{
      const amount=amounts[i]+Number(valid&&i<rest)
      if(amount<1)valid=false
      r.querySelector('output').value=(r.querySelector('input').value===f.member.value?'Sendiri · ':'')+'Rp'+fmt(amount)
    })
    entry.querySelector('.preview').textContent=valid?'Total Rp'+fmt(total)+' untuk '+n+' orang.':mode==='percent'?'Total '+sum+'% dari 100%. Minimal Rp1 per orang.':mode==='equal'?'Pilih peserta dan isi minimal Rp1 per orang.':'Terbagi Rp'+fmt(sum)+' dari Rp'+fmt(total)
    entry.querySelector('button').disabled=!valid
  }
  entry.addEventListener('input',preview)
  entry.addEventListener('formdata',e=>e.formData.set('amount',f.amount.value.replaceAll('.','')))
  preview()
}