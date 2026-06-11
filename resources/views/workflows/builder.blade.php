@extends('layouts.app')
@section('title', 'Workflow Builder')
@section('page-title', 'Workflow Builder: ' . $workflow->name)
@section('page-actions')
    <button id="saveWorkflow" class="btn btn-success btn-sm"><i class="bi bi-save me-1"></i>Save Workflow</button>
@endsection

@push('styles')
<style>
    #workflow-canvas { min-height: 500px; background: #f8fafc; border: 2px dashed #cbd5e1; border-radius: .75rem; position: relative; overflow: auto; }
    .wf-step { position: absolute; width: 180px; background: #fff; border: 2px solid #3b82f6; border-radius: .5rem; padding: .75rem; cursor: move; box-shadow: 0 2px 8px rgba(0,0,0,.1); z-index: 10; }
    .wf-step .step-header { font-weight: 600; font-size: .9rem; margin-bottom: .5rem; }
    .wf-step select, .wf-step input { font-size: .75rem; }
    .transition-row { background: #f8f9fa; border-radius: .375rem; padding: .5rem; margin-bottom: .5rem; }
</style>
@endpush

@section('content')
<div class="row g-4">
    <div class="col-lg-9">
        <div class="card">
            <div class="card-header bg-white d-flex justify-content-between">
                <h6 class="mb-0">Drag & Drop Canvas</h6>
                <button id="addStep" class="btn btn-sm btn-outline-primary"><i class="bi bi-plus"></i> Add Step</button>
            </div>
            <div class="card-body p-0">
                <div id="workflow-canvas"></div>
            </div>
        </div>
    </div>
    <div class="col-lg-3">
        <div class="card">
            <div class="card-header bg-white d-flex justify-content-between">
                <h6 class="mb-0">Transitions</h6>
                <button id="addTransition" class="btn btn-sm btn-outline-primary"><i class="bi bi-plus"></i></button>
            </div>
            <div class="card-body" id="transitions-panel"></div>
        </div>
        <div class="alert alert-info mt-3 small">
            <strong>Status keys:</strong> pending, in_review, approved, rejected, completed
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/interactjs@1.10.27/dist/interact.min.js"></script>
<script>
const statusOptions = ['pending','in_review','approved','rejected','completed'];
const roles = @json($roles);
const permissions = @json($permissions);
let steps = @json($builderSteps);
let transitions = @json($builderTransitions);
let nextId = Date.now();

function renderSteps() {
    const canvas = document.getElementById('workflow-canvas');
    canvas.innerHTML = '';
    steps.forEach((step, i) => {
        const el = document.createElement('div');
        el.className = 'wf-step';
        el.dataset.id = step.temp_id;
        el.style.left = (step.position_x || (i * 220 + 50)) + 'px';
        el.style.top = (step.position_y || 100) + 'px';
        el.innerHTML = `
            <div class="step-header">${step.name}</div>
            <input type="text" class="form-control form-control-sm mb-1 step-name" value="${step.name}" placeholder="Step name">
            <select class="form-select form-select-sm mb-1 step-status">
                ${statusOptions.map(s => `<option value="${s}" ${step.status_key===s?'selected':''}>${s}</option>`).join('')}
            </select>
            <select class="form-select form-select-sm step-role">
                <option value="">Any role</option>
                ${roles.map(r => `<option value="${r.id}" ${step.required_role_id==r.id?'selected':''}>${r.name}</option>`).join('')}
            </select>
            <button class="btn btn-sm btn-outline-danger w-100 mt-1 remove-step">Remove</button>
        `;
        canvas.appendChild(el);
        el.querySelector('.step-name').onchange = e => { step.name = e.target.value; el.querySelector('.step-header').textContent = step.name; };
        el.querySelector('.step-status').onchange = e => step.status_key = e.target.value;
        el.querySelector('.step-role').onchange = e => step.required_role_id = e.target.value || null;
        el.querySelector('.remove-step').onclick = () => { steps = steps.filter(s => s.temp_id !== step.temp_id); renderSteps(); renderTransitions(); };
    });
    initDrag();
}

function renderTransitions() {
    const panel = document.getElementById('transitions-panel');
    panel.innerHTML = '';
    transitions.forEach((t, i) => {
        const div = document.createElement('div');
        div.className = 'transition-row';
        div.innerHTML = `
            <select class="form-select form-select-sm mb-1 trans-from">${steps.map(s => `<option value="${s.temp_id}" ${t.from==s.temp_id?'selected':''}>${s.name}</option>`).join('')}</select>
            <select class="form-select form-select-sm mb-1 trans-to">${steps.map(s => `<option value="${s.temp_id}" ${t.to==s.temp_id?'selected':''}>${s.name}</option>`).join('')}</select>
            <input type="text" class="form-control form-control-sm mb-1 trans-action" value="${t.action}" placeholder="action key">
            <input type="text" class="form-control form-control-sm mb-1 trans-label" value="${t.label}" placeholder="Button label">
            <select class="form-select form-select-sm mb-1 trans-perm">
                <option value="">No permission required</option>
                ${permissions.map(p => `<option value="${p.id}" ${t.required_permission_id==p.id?'selected':''}>${p.name}</option>`).join('')}
            </select>
            <button class="btn btn-sm btn-outline-danger w-100 remove-trans">Remove</button>
        `;
        panel.appendChild(div);
        const inputs = div.querySelectorAll('select, input');
        inputs[0].onchange = e => t.from = e.target.value;
        inputs[1].onchange = e => t.to = e.target.value;
        inputs[2].onchange = e => t.action = e.target.value;
        inputs[3].onchange = e => t.label = e.target.value;
        inputs[4].onchange = e => t.required_permission_id = e.target.value || null;
        div.querySelector('.remove-trans').onclick = () => { transitions.splice(i, 1); renderTransitions(); };
    });
}

function initDrag() {
    interact('.wf-step').draggable({
        listeners: {
            move(e) {
                const target = e.target;
                const id = target.dataset.id;
                const step = steps.find(s => s.temp_id == id);
                const x = (parseFloat(target.style.left) || 0) + e.dx;
                const y = (parseFloat(target.style.top) || 0) + e.dy;
                target.style.left = x + 'px';
                target.style.top = y + 'px';
                if (step) { step.position_x = x; step.position_y = y; }
            }
        }
    });
}

document.getElementById('addStep').onclick = () => {
    steps.push({ temp_id: nextId++, name: 'New Step', status_key: 'pending', step_order: steps.length, required_role_id: null, position_x: steps.length * 220 + 50, position_y: 100 });
    renderSteps(); renderTransitions();
};

document.getElementById('addTransition').onclick = () => {
    if (steps.length < 2) return alert('Add at least 2 steps first');
    transitions.push({ from: steps[0].temp_id, to: steps[1].temp_id, action: 'action', label: 'Action', required_permission_id: null });
    renderTransitions();
};

document.getElementById('saveWorkflow').onclick = async () => {
    steps.forEach((s, i) => s.step_order = i);
    const res = await fetch('{{ route("workflows.builder.save", $workflow) }}', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content, 'Accept': 'application/json' },
        body: JSON.stringify({ steps, transitions })
    });
    const data = await res.json();
    if (res.ok) alert(data.message);
    else alert('Error saving workflow');
};

renderSteps();
renderTransitions();
</script>
@endpush
