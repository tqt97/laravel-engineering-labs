const root=document.querySelector('[data-feature="notification"]');
if(root){root.querySelector('[data-feature-run]')?.addEventListener('click',()=>{const out=root.querySelector('[data-feature-result]');if(out)out.textContent=JSON.stringify({feature:'notification',phase:'queue',note:'UI chỉ xác minh wiring; invariant được chứng minh bằng backend tests và database/runtime evidence.'},null,2);});}
