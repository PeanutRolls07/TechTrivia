(function () {
  const form = document.getElementById('aiGenerateForm');
  const status = document.getElementById('aiStatus');
  const list = document.getElementById('pendingQuestions');
  const modal = document.getElementById('aiGeneratorModal');
  const methodModal = document.getElementById('questionMethodModal');
  const manualModal = document.getElementById('manualQuestionModal');
  const session = (crypto.randomUUID ? crypto.randomUUID() : Date.now().toString(36));
  const api = '../controllers/AiQuestionController.php';

  function hideModal(element) {
    if (!element) return;
    element.classList.remove('open');
    element.setAttribute('aria-hidden', 'true');
  }

  function hideAllQuestionModals() {
    hideModal(methodModal);
    hideModal(manualModal);
    hideModal(modal);
  }

  window.openQuestionMethodModal = function () {
    hideAllQuestionModals();
    methodModal?.classList.add('open');
    methodModal?.setAttribute('aria-hidden', 'false');
  };
  window.closeQuestionMethodModal = function () { hideModal(methodModal); };
  window.openManualQuestionModal = function () {
    hideAllQuestionModals();
    manualModal?.classList.add('open');
    manualModal?.setAttribute('aria-hidden', 'false');
  };
  window.closeManualQuestionModal = function () { hideModal(manualModal); };
  window.openAiGeneratorModal = function () {
    hideAllQuestionModals();
    if (!modal) return;
    modal.classList.add('open');
    modal.setAttribute('aria-hidden', 'false');
    load();
  };
  window.closeAiGeneratorModal = function () { hideModal(modal); };
  [methodModal, manualModal, modal].forEach(function (element) {
    element?.addEventListener('click', function (event) {
      if (event.target === element) hideModal(element);
    });
  });
  document.addEventListener('keydown', function (event) {
    if (event.key !== 'Escape') return;
    if (modal?.classList.contains('open')) closeAiGeneratorModal();
    else if (manualModal?.classList.contains('open')) closeManualQuestionModal();
    else if (methodModal?.classList.contains('open')) closeQuestionMethodModal();
  });

  function render(items) {
    list.innerHTML = items.length ? items.map(q => `<article class="ai-card"><h3>${escapeHtml(q.question_text)}</h3><p>${escapeHtml(q.category)} · ${escapeHtml(q.difficulty)}</p><ul>${q.choices.map(c => `<li class="${c.is_correct ? 'correct' : ''}">${escapeHtml(c.choice_text)}${c.is_correct ? ' (correct)' : ''}</li>`).join('')}</ul><div class="ai-actions"><button class="approve" data-action="approve" data-id="${q.ai_question_id}">Approve</button><button class="reject" data-action="reject" data-id="${q.ai_question_id}">Reject</button></div></article>`).join('') : '<p>No pending questions.</p>';
  }
  function escapeHtml(value) { const d=document.createElement('div'); d.textContent=value == null ? '' : value; return d.innerHTML; }
  async function post(data) { const response = await fetch(api, {method:'POST', headers:{'Content-Type':'application/x-www-form-urlencoded'}, body:new URLSearchParams(data)}); const json=await response.json(); if(!response.ok || !json.success) throw new Error(json.message || 'Request failed'); return json; }
  async function load() { try { const r=await fetch(`${api}?action=list_pending`); const j=await r.json(); render(j.questions || []); } catch(e) { status.textContent=e.message; } }
  form.addEventListener('submit', async function(e) {
    e.preventDefault(); const data=Object.fromEntries(new FormData(form)); data.action='generate_batch'; data.csrf_token=window.aiCsrf; data.generation_session=session;
    const target=Number(data.quantity); let completed=0; form.querySelector('button').disabled=true;
    let paused=false;
    try { while(completed < target) { const batch=Math.min(5,target-completed); data.quantity=batch; status.textContent=`Generating ${completed}/${target}...`; const r=await post(data); completed += Number(r.result.inserted || 0); render(r.pending || []); if(!r.result.inserted && r.result.received) { paused=true; break; } if(completed < target) await new Promise(resolve=>setTimeout(resolve,1000)); } status.textContent=paused ? `Generation paused: ${completed}/${target} questions entered pending review (remaining responses were duplicates or invalid).` : `Generation completed: ${completed}/${target} questions entered pending review.`; }
    catch(e) { status.textContent=`Generation paused: ${e.message}`; } finally { form.querySelector('button').disabled=false; }
  });
  list.addEventListener('click', async function(e) { const button=e.target.closest('button[data-action]'); if(!button)return; button.disabled=true; try { const r=await post({action:button.dataset.action,id:button.dataset.id,csrf_token:window.aiCsrf}); render(r.pending || []); } catch(err) { status.textContent=err.message; button.disabled=false; } });
  if (form) load();
})();
