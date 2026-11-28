// Артқа батырмасы: тарих болса бір қадам артқа, әйтпесе href бойынша өтеді
document.querySelectorAll('[data-back]').forEach(a=>a.addEventListener('click',e=>{
  if(history.length>1&&document.referrer.startsWith(location.origin)){e.preventDefault();history.back();}
}));
// Статикалық мәзірді браузерде сүзу
const fq=document.getElementById('fq'),chips=document.querySelectorAll('[data-fc]');let cat='all';
function flt(){const t=(fq?fq.value:'').toLowerCase();
  document.querySelectorAll('[data-cat]').forEach(c=>{c.hidden=!((cat==='all'||c.dataset.cat===cat)&&c.textContent.toLowerCase().includes(t));});}
if(fq)fq.addEventListener('input',flt);
chips.forEach(b=>b.addEventListener('click',()=>{cat=b.dataset.fc;chips.forEach(x=>x.classList.toggle('on',x===b));flt();}));
// Форма тексеру (клиент жағы; сервер жағында қайта тексеріледі)
document.querySelectorAll('form[data-v]').forEach(f=>f.addEventListener('submit',e=>{
  const p=f.querySelector('[name=password]'),p2=f.querySelector('[name=password2]'),m=f.querySelector('.msg');let er='';
  if(p&&p.value.length<8)er='Құпиясөз кемінде 8 таңба болуы керек';
  else if(p2&&p.value!==p2.value)er='Құпиясөздер сәйкес емес';
  if(er){e.preventDefault();if(m)m.textContent=er;}
  else if(f.dataset.v==='demo'){e.preventDefault();if(m)m.textContent='Статикалық демо: нақты жұмыс backend (PHP) нұсқасында.';}
}));
