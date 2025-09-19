// public/js/api.js
const API_BASE = '/api';

function saveToken(token) {
  localStorage.setItem('api_token', token);
  document.cookie = "api_token=" + token + "; path=/";
}

function getToken() {
  return localStorage.getItem('api_token');
}

function authHeaders() {
  const token = getToken();
  return token ? { 'Authorization': 'Bearer ' + token } : {};
}

async function apiFetch(path, opts = {}) {
  opts.headers = { 'Accept': 'application/json', 'Content-Type': 'application/json', ...(opts.headers || {}) };
  if (!opts.noAuth) {
    Object.assign(opts.headers, authHeaders());
  }
  const res = await fetch(API_BASE + path, opts);
  if (res.status === 401) {
    // token invalid or expired - simple handling: clear token
    localStorage.removeItem('api_token');
    throw new Error('Unauthorized - please login.');
  }
  const data = await res.json().catch(()=>null);
  if (!res.ok) {
    const message = data?.message || (data?.errors ? JSON.stringify(data.errors) : res.statusText);
    throw new Error(message);
  }
  return data;
}
