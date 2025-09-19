@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto">
  <header class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold">User Dashboard</h1>
    <button id="logoutBtn" class="px-3 py-2 bg-red-500 text-white rounded">Logout</button>
  </header>

  <div class="grid lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 bg-white p-4 rounded shadow">
      <h2 class="font-semibold mb-2">Tasks</h2>
      <div id="tasks"></div>
    </div>
    <div class="bg-white p-4 rounded shadow">
      <h2 class="font-semibold mb-2">My Lists</h2>
      <div id="myLists"></div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
async function loadTasks(){
  const el = document.getElementById('tasks');
  el.innerHTML = 'Loading...';
  try{
    const res = await apiFetch('/tasks',{method:'GET',noAuth:true});
    const tasks = res.data || res;
    el.innerHTML='';
    tasks.forEach(t=>{
      const node = document.createElement('div');
      node.className = 'p-3 border rounded mb-3';
      node.innerHTML=`
        <h3 class="font-semibold">${escapeHtml(t.title)}</h3>
        <p class="text-sm">${escapeHtml(t.description||'')}</p>
        <div class="flex gap-2 mt-2">
          <input data-task="${t.id}" placeholder="New list title" class="flex-1 p-2 border rounded">
          <button class="addBtn bg-green-600 text-white px-2 rounded" data-task="${t.id}">Add</button>
        </div>
      `;
      el.appendChild(node);
    });
    document.querySelectorAll('.addBtn').forEach(b=>{
      b.addEventListener('click', async ()=>{
        const input=document.querySelector(`input[data-task="${b.dataset.task}"]`);
        if(!input.value.trim()) return;
        await apiFetch('/lists',{method:'POST',body:JSON.stringify({task_id:b.dataset.task,title:input.value})});
        input.value='';
        loadMyLists();
      });
    });
  }catch(e){ el.innerHTML=`<p class="text-red-600">${e.message}</p>`; }
}
async function loadMyLists(){
  const el=document.getElementById('myLists');
  el.innerHTML='Loading...';
  try{
    const res=await apiFetch('/my-lists');
    const lists=res.data||res;
    el.innerHTML='';
    lists.forEach(l=>{
      const n=document.createElement('div');
      n.className='p-2 border rounded mb-2 flex justify-between';
      n.innerHTML=`
        <div>
          <p class="font-medium">${escapeHtml(l.title)}</p>
          <p class="text-xs text-gray-500">Task: ${l.task_id}</p>
        </div>
        <div class="flex gap-2">
          <button class="toggleBtn px-2 bg-yellow-400 rounded" data-id="${l.id}">${l.completed?'✓':'Mark'}</button>
          <button class="delBtn px-2 bg-red-500 text-white rounded" data-id="${l.id}">Del</button>
        </div>`;
      el.appendChild(n);
    });
    document.querySelectorAll('.toggleBtn').forEach(b=>{
      b.addEventListener('click',async()=>{
        await apiFetch('/lists/'+b.dataset.id,{method:'PUT',body:JSON.stringify({completed:true})});
        loadMyLists();
      });
    });
    document.querySelectorAll('.delBtn').forEach(b=>{
      b.addEventListener('click',async()=>{
        await apiFetch('/lists/'+b.dataset.id,{method:'DELETE'});
        loadMyLists();
      });
    });
  }catch(e){ el.innerHTML=`<p class="text-red-600">${e.message}</p>`; }
}
function escapeHtml(s=''){return s.replaceAll('&','&amp;').replaceAll('<','&lt;').replaceAll('>','&gt;');}
document.getElementById('logoutBtn').addEventListener('click',async()=>{
  await apiFetch('/logout',{method:'POST'}).catch(()=>{});
  localStorage.removeItem('api_token');
  window.location.href='/login';
});
loadTasks(); loadMyLists();
</script>
@endpush
