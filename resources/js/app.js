const csrf = document.querySelector('meta[name="csrf-token"]')?.content;
const post = async (url, body = {}) => {
    const response = await fetch(url, {method:'POST',headers:{'Content-Type':'application/json','Accept':'application/json','X-CSRF-TOKEN':csrf},body:JSON.stringify(body)});
    const json = await response.json();
    if (!response.ok) throw new Error(json.message || `HTTP ${response.status}`);
    return json;
};
const renderEvidence=(key,rows)=>{const el=document.querySelector(`[data-evidence="${key}"]`);el.innerHTML=(rows||[]).map(row=>`<div class="evidence-row ${row.status}"><strong>${row.step}</strong><span>${row.status}</span><span>${row.message}<br><small>${escapeHtml(JSON.stringify(row.context||{}))}</small></span></div>`).join('')};
const renderMetrics=(key,items)=>{const el=document.querySelector(`[data-metrics="${key}"]`);el.innerHTML=Object.entries(items).map(([label,value])=>`<div class="metric"><span>${label}</span><strong>${escapeHtml(String(value))}</strong></div>`).join('')};
const escapeHtml=value=>value.replace(/[&<>'"]/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;',"'":'&#039;','"':'&quot;'}[c]));

document.querySelectorAll('.tab').forEach((tab,index)=>{if(index===0)tab.classList.add('active');tab.addEventListener('click',()=>{document.querySelectorAll('.tab').forEach(t=>t.classList.toggle('active',t===tab));document.querySelectorAll('.lab-panel').forEach(panel=>panel.hidden=panel.dataset.panel!==tab.dataset.target)})});

const runConcurrent = async mode => {
    await post('/labs/failure/concurrency/reset');
    const started=performance.now();
    const results=await Promise.all(Array.from({length:8},()=>post('/labs/failure/concurrency/run',{mode,delay_ms:180})));
    const reserved=results.filter(r=>r.outcome==='reserved').length;
    const final=results.at(-1)?.after||{};
    renderMetrics('concurrency',{mode,reserved,'final stock':final.available??'?',duration:`${Math.round(performance.now()-started)}ms`});
    renderEvidence('concurrency',results.flatMap((r,i)=>(r.evidence||[]).map(e=>({...e,step:`req-${i+1}/${e.step}`}))));
};
document.querySelector('[data-action="concurrency-reset"]')?.addEventListener('click',async()=>{const r=await post('/labs/failure/concurrency/reset');renderMetrics('concurrency',{'stock':r.available,version:r.version});renderEvidence('concurrency',[])});
document.querySelector('[data-action="concurrency-naive"]')?.addEventListener('click',()=>runConcurrent('naive'));
document.querySelector('[data-action="concurrency-atomic"]')?.addEventListener('click',()=>runConcurrent('atomic'));

document.querySelector('[data-action="retry-run"]')?.addEventListener('click',async()=>{const scenario=document.querySelector('[data-input="retry-scenario"]').value;const r=await post('/labs/failure/retry/run',{scenario});renderMetrics('retry',{outcome:r.outcome,attempts:r.attempts});renderEvidence('retry',r.evidence)});

document.querySelector('[data-action="idempotency-reset"]')?.addEventListener('click',async()=>{await post('/labs/failure/idempotency/reset');renderMetrics('idempotency',{state:'reset'});renderEvidence('idempotency',[])});
document.querySelector('[data-action="idempotency-run"]')?.addEventListener('click',async()=>{const key=document.querySelector('[data-input="idempotency-key"]').value;const results=await Promise.all(Array.from({length:8},()=>post('/labs/failure/idempotency/run',{key})));const executed=results.filter(r=>r.outcome==='executed').length;const replayed=results.filter(r=>r.outcome==='replayed').length;renderMetrics('idempotency',{executed,replayed,'side effects':Math.max(...results.map(r=>r.side_effect_count)),'response ids':new Set(results.map(r=>r.response_id)).size});renderEvidence('idempotency',results.flatMap((r,i)=>(r.evidence||[]).map(e=>({...e,step:`req-${i+1}/${e.step}`}))))});

const runCircuit=async()=>{const r=await post('/labs/failure/circuit/run',{scenario:'server_error_then_success'});renderMetrics('external-api',{outcome:r.outcome,state:r.state});renderEvidence('external-api',r.evidence)};
document.querySelector('[data-action="circuit-run"]')?.addEventListener('click',async()=>{for(let i=0;i<3;i++) await runCircuit()});
document.querySelector('[data-action="circuit-probe"]')?.addEventListener('click',runCircuit);
document.querySelector('[data-action="circuit-reset"]')?.addEventListener('click',async()=>{const r=await post('/labs/failure/circuit/reset');renderMetrics('external-api',{outcome:r.outcome,state:r.state});renderEvidence('external-api',[])});
