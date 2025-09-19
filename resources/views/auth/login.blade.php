@extends('layouts.app')

@section('content')
<div class="max-w-md mx-auto bg-white p-6 rounded shadow">
  <h2 class="text-xl font-bold mb-4">Login</h2>
  <form id="loginForm" class="space-y-3">
    <input name="email" type="email" required placeholder="Email" class="w-full p-2 border rounded">
    <input name="password" type="password" required placeholder="Password" class="w-full p-2 border rounded">
    <button class="w-full bg-blue-600 text-white p-2 rounded" type="submit">Login</button>
  </form>
  <p id="loginMsg" class="text-red-600 mt-2 text-sm"></p>
</div>
@endsection

@push('scripts')
<script>
document.getElementById('loginForm').addEventListener('submit', async e => {
  e.preventDefault();
  const form = Object.fromEntries(new FormData(e.target).entries());
  try {
    const res = await apiFetch('/login', { method:'POST', body: JSON.stringify(form), noAuth:true });
    saveToken(res.token);
    if (res.user.role === 'admin') window.location.href = '/admin/tasks';
    else window.location.href = '/user/tasks';
  } catch (err) {
    document.getElementById('loginMsg').innerText = err.message;
  }
});
</script>
@endpush
