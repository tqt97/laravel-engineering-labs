const button=document.querySelector('[data-feature-run]');
const result=document.querySelector('[data-feature-result]');
if(button&&result){button.addEventListener('click',()=>{const steps=['Nhận input cho Upload & xử lý ảnh / file','Áp dụng: Strategy, Pipeline, Adapter','Kiểm tra invariant','Trả canonical result + evidence'];result.textContent=steps.map((s,i)=>`${i+1}. ${s}`).join('\n');});}
