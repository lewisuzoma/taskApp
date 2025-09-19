@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto">
  <header class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold">Admin Dashboard</h1>
    <button id="logoutBtn" class="px-3 py-2 bg-red-500 text-white rounded">Logout</button>
  </header>

  <div class="grid md:grid-cols-2 gap-6">
    <div class="bg-white p-4 rounded shadow">
      <h2 class="font-semibold mb-2">Create Task</h2>
      <form id="createTask">
        <input name="title" placeholder="Title" required class="w-full p-2 border rounded mb-2">
        <textarea name="description" placeholder="Description" class="w-full p-2 border rounded mb-2"></textarea>
        <button class="w-full bg-blue-600 text-white p-2 rounded">Create</button>
      </form>
    </div>

    <div class="bg-white p-4 rounded shadow">
      <h2 class="font-semibold mb-2">Tasks</h2>
      <div id="tasksList" class="space-y-3"></div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
async function loadTasks(){
  const container = document.getElementById('tasksList');
  container.innerHTML = 'Loading...';
  try {
    const res = await apiFetch('/tasks', { method:'GET', noAuth:true });
    const items = res.data || res;
    container.innerHTML = '';
    items.forEach(t=>{
      const el = document.createElement('div');
      el.className = 'p-3 border rounded flex justify-between';
      el.innerHTML = `
        <div>
          <h3 class="font-semibold">${escapeHtml(t.title)}</h3>
          <p class="text-sm">${escapeHtml(t.description || '')}</p>
        </div>
        <div class="flex gap-2">
          <button class="editBtn bg-yellow-400 px-2 rounded" data-id="${t.id}">Edit</button>
          <button class="delBtn bg-red-500 text-white px-2 rounded" data-id="${t.id}">Delete</button>
        </div>
      `;
      container.appendChild(el);
    });
    bindTaskButtons(items);
  } catch(err){
    container.innerHTML = `<p class="text-red-600">${err.message}</p>`;
  }
}
function bindTaskButtons(items){
  document.querySelectorAll('.delBtn').forEach(b=>{
    b.addEventListener('click', async ()=>{
      if(!confirm('Delete task?')) return;
      try {
        await apiFetch('/tasks/'+b.dataset.id, { method:'DELETE' });
        loadTasks();
      } catch(e){ alert(e.message); }
    });
  });
  document.querySelectorAll('.editBtn').forEach(b=>{
    b.addEventListener('click', async ()=>{
      const t = items.find(x=>x.id==b.dataset.id);
      const newTitle = prompt('Edit title', t.title);
      if(newTitle){
        try {
          await apiFetch('/tasks/'+b.dataset.id, { method:'PUT', body: JSON.stringify({title:newTitle, description:t.description}) });
          loadTasks();
        } catch(e){ alert(e.message); }
      }
    });
  });
}
function escapeHtml(s=''){ return s.replaceAll('&','&amp;').replaceAll('<','&lt;').replaceAll('>','&gt;'); }
document.getElementById('createTask').addEventListener('submit', async e=>{
  e.preventDefault();
  const data = Object.fromEntries(new FormData(e.target).entries());
  try{
    await apiFetch('/tasks', { method:'POST', body: JSON.stringify(data) });
    e.target.reset();
    loadTasks();
  }catch(e){ alert(e.message); }
});
document.getElementById('logoutBtn').addEventListener('click', async ()=>{
  await apiFetch('/logout',{method:'POST'}).catch(()=>{});
  localStorage.removeItem('api_token');
  document.cookie = "api_token=; expires=Thu, 01 Jan 1970 00:00:00 UTC; path=/;";
  window.location.href = '/login';
});
loadTasks();
</script>
@endpush
