document.documentElement.classList.add('js');
document.addEventListener('keydown',event=>{if(event.key==='/'&&!/input|textarea|select/i.test(document.activeElement?.tagName??'')){const target=document.querySelector('[data-lab-focus]');if(target){event.preventDefault();target.focus();}}});
