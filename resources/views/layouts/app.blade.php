<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>{{ $title ?? 'Task App' }}</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 min-h-screen flex flex-col">
  <main class="flex-1 p-6">
    @yield('content')
  </main>
  <script src="{{ asset('js/api.js') }}"></script>
  @stack('scripts')
</body>
</html>
