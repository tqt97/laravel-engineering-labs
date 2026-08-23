const csrf = document.querySelector('meta[name="csrf-token"]')?.content;
const escapeHtml = value => String(value).replace(/[&<>'"]/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;',"'":'&#039;','"':'&quot;'}[c]));
const post = async (url, body = {}) => {
    const response = await fetch(url, {method:'POST',headers:{'Content-Type':'application/json','Accept':'application/json','X-CSRF-TOKEN':csrf},body:JSON.stringify(body)});
    const json = await response.json();
    if (!response.ok) throw new Error(json.message || `HTTP ${response.status}`);
    return json;
};
const renderEvidence=(el,rows)=>{if(!el)return;el.innerHTML=(rows||[]).map(row=>`<div class="evidence-row ${escapeHtml(row.status||'info')}"><strong>${escapeHtml(row.step||'step')}</strong><span>${escapeHtml(row.status||'info')}</span><span>${escapeHtml(row.message||'')}<br><small>${escapeHtml(JSON.stringify(row.context||{}))}</small></span></div>`).join('')};
const renderMetrics=(el,items)=>{if(!el)return;el.innerHTML=Object.entries(items||{}).map(([label,value])=>`<div class="metric"><span>${escapeHtml(label)}</span><strong>${escapeHtml(value)}</strong></div>`).join('')};

// Existing failure labs.
document.querySelectorAll('.tab').forEach((tab,index)=>{if(index===0)tab.classList.add('active');tab.addEventListener('click',()=>{document.querySelectorAll('.tab').forEach(t=>t.classList.toggle('active',t===tab));document.querySelectorAll('.lab-panel[data-panel]').forEach(panel=>panel.hidden=panel.dataset.panel!==tab.dataset.target)})});
const legacyEvidence=(key,rows)=>renderEvidence(document.querySelector(`[data-evidence="${key}"]`),rows);
const legacyMetrics=(key,items)=>renderMetrics(document.querySelector(`[data-metrics="${key}"]`),items);
const runConcurrent = async mode => {await post('/labs/failure/concurrency/reset');const started=performance.now();const results=await Promise.all(Array.from({length:8},()=>post('/labs/failure/concurrency/run',{mode,delay_ms:180})));const reserved=results.filter(r=>r.outcome==='reserved').length;const final=results.at(-1)?.after||{};legacyMetrics('concurrency',{mode,reserved,'final stock':final.available??'?',duration:`${Math.round(performance.now()-started)}ms`});legacyEvidence('concurrency',results.flatMap((r,i)=>(r.evidence||[]).map(e=>({...e,step:`req-${i+1}/${e.step}`}))))};
document.querySelector('[data-action="concurrency-reset"]')?.addEventListener('click',async()=>{const r=await post('/labs/failure/concurrency/reset');legacyMetrics('concurrency',{'stock':r.available,version:r.version});legacyEvidence('concurrency',[])});
document.querySelector('[data-action="concurrency-naive"]')?.addEventListener('click',()=>runConcurrent('naive'));
document.querySelector('[data-action="concurrency-atomic"]')?.addEventListener('click',()=>runConcurrent('atomic'));
document.querySelector('[data-action="retry-run"]')?.addEventListener('click',async()=>{const scenario=document.querySelector('[data-input="retry-scenario"]').value;const r=await post('/labs/failure/retry/run',{scenario});legacyMetrics('retry',{outcome:r.outcome,attempts:r.attempts});legacyEvidence('retry',r.evidence)});
document.querySelector('[data-action="idempotency-reset"]')?.addEventListener('click',async()=>{await post('/labs/failure/idempotency/reset');legacyMetrics('idempotency',{state:'reset'});legacyEvidence('idempotency',[])});
document.querySelector('[data-action="idempotency-run"]')?.addEventListener('click',async()=>{const key=document.querySelector('[data-input="idempotency-key"]').value;const results=await Promise.all(Array.from({length:8},()=>post('/labs/failure/idempotency/run',{key})));legacyMetrics('idempotency',{executed:results.filter(r=>r.outcome==='executed').length,replayed:results.filter(r=>r.outcome==='replayed').length,'side effects':Math.max(...results.map(r=>r.side_effect_count)),'response ids':new Set(results.map(r=>r.response_id)).size});legacyEvidence('idempotency',results.flatMap((r,i)=>(r.evidence||[]).map(e=>({...e,step:`req-${i+1}/${e.step}`}))))});
const runCircuit=async()=>{const r=await post('/labs/failure/circuit/run',{scenario:'server_error_then_success'});legacyMetrics('external-api',{outcome:r.outcome,state:r.state});legacyEvidence('external-api',r.evidence)};
document.querySelector('[data-action="circuit-run"]')?.addEventListener('click',async()=>{for(let i=0;i<3;i++)await runCircuit()});
document.querySelector('[data-action="circuit-probe"]')?.addEventListener('click',runCircuit);
document.querySelector('[data-action="circuit-reset"]')?.addEventListener('click',async()=>{const r=await post('/labs/failure/circuit/reset');legacyMetrics('external-api',{outcome:r.outcome,state:r.state});legacyEvidence('external-api',[])});

// Shared intermediate lab runner.
const workbench=document.querySelector('[data-intermediate-lab]');
if(workbench){const key=workbench.dataset.intermediateLab;const form=workbench.querySelector('[data-lab-form]');const metrics=workbench.querySelector('[data-lab-metrics]');const evidence=workbench.querySelector('[data-lab-evidence]');const setBusy=busy=>form.querySelectorAll('button,input,select').forEach(el=>el.disabled=busy);form?.addEventListener('submit',async event=>{event.preventDefault();setBusy(true);try{const body=Object.fromEntries(new FormData(form).entries());const result=await post(`/labs/intermediate/${key}/run`,body);renderMetrics(metrics,result.metrics||{outcome:result.outcome});renderEvidence(evidence,result.evidence||[])}catch(error){renderEvidence(evidence,[{step:'request',status:'failure',message:error.message,context:{}}])}finally{setBusy(false)}});workbench.querySelector('[data-lab-reset]')?.addEventListener('click',async()=>{setBusy(true);try{const result=await post(`/labs/intermediate/${key}/reset`);renderMetrics(metrics,result.metrics||{state:result.outcome||'reset'});renderEvidence(evidence,result.evidence||[])}finally{setBusy(false)}})}

document.querySelector('[data-lab-search]')?.addEventListener('input',event=>{const query=event.target.value.toLowerCase().trim();document.querySelectorAll('[data-lab-card]').forEach(card=>card.hidden=query!==''&&!card.dataset.search.includes(query));document.querySelectorAll('[data-lab-group]').forEach(group=>group.hidden=!group.querySelector('[data-lab-card]:not([hidden])'))});
document.querySelector('[data-sidebar-search]')?.addEventListener('input',event=>{const query=event.target.value.toLowerCase().trim();document.querySelectorAll('[data-sidebar-item]').forEach(item=>item.hidden=query!==''&&!item.textContent.toLowerCase().includes(query))});
