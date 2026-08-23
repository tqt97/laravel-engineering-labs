document.documentElement.classList.add('js');
document.addEventListener('keydown',e=>{if(e.key==='/'&&!/input|textarea/i.test(document.activeElement.tagName)){const el=document.querySelector('[data-lab-focus]');if(el){e.preventDefault();el.focus();}}});
