@extends('layouts.app')

@section('content')
<div class="max-w-md mx-auto bg-white p-6 rounded shadow">
  <h2 class="text-xl font-bold mb-4">Register</h2>
  <form id="registerForm" class="space-y-3">
    <input name="name" required placeholder="Full name" class="w-full p-2 border rounded">
    <input name="email" type="email" required placeholder="Email" class="w-full p-2 border rounded">
    <input name="password" type="password" required placeholder="Password" class="w-full p-2 border rounded">
    <input name="password_confirmation" type="password" required placeholder="Confirm password" class="w-full p-2 border rounded">
    <select name="role" class="w-full p-2 border rounded">
      <option value="user">User</option>
      <option value="admin">Admin</option>
    </select>
    <button class="w-full bg-green-600 text-white p-2 rounded" type="submit">Register</button>
  </form>
  <p id="regMsg" class="text-red-600 mt-2 text-sm"></p>
</div>
@endsection

@push('scripts')
<script>
document.getElementById('registerForm').addEventListener('submit', async e => {
  e.preventDefault();
  const form = Object.fromEntries(new FormData(e.target).entries());
  try {
    const res = await apiFetch('/register', { method:'POST', body: JSON.stringify(form), noAuth:true });
    saveToken(res.token);
    if (res.user.role === 'admin') window.location.href = '/admin/tasks';
    else window.location.href = '/user/tasks';
  } catch (err) {
    document.getElementById('regMsg').innerText = err.message;
  }
});
</script>
@endpush
