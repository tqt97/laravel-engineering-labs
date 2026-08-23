const button=document.querySelector('[data-feature-run]');
const result=document.querySelector('[data-feature-result]');
if(button&&result){button.addEventListener('click',()=>{const steps=['Nhận input cho Search + Filter sản phẩm','Áp dụng: Specification, Builder','Kiểm tra invariant','Trả canonical result + evidence'];result.textContent=steps.map((s,i)=>`${i+1}. ${s}`).join('\n');});}
