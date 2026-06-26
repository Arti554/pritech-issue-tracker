<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Issue Tracker')</title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: -apple-system, Arial, sans-serif; margin: 0; background: #f4f5f7; color: #1a1a1a; }
        nav { background: #1f2937; color: white; padding: 1rem 2rem; }
        nav a { color: white; text-decoration: none; font-weight: bold; font-size: 1.2rem; }
        .container { max-width: 1000px; margin: 2rem auto; padding: 0 1rem; }
        .card { background: white; border-radius: 8px; padding: 1.5rem; margin-bottom: 1rem; box-shadow: 0 1px 3px rgba(0,0,0,0.1); }
        .btn { display: inline-block; padding: 0.5rem 1rem; border-radius: 6px; text-decoration: none; border: none; cursor: pointer; font-size: 0.9rem; }
        .btn-primary { background: #2563eb; color: white; }
        .btn-danger { background: #dc2626; color: white; }
        .btn-secondary { background: #6b7280; color: white; }
        table { width: 100%; border-collapse: collapse; }
        th, td { text-align: left; padding: 0.75rem; border-bottom: 1px solid #e5e7eb; }
        .alert-success { background: #dcfce7; color: #166534; padding: 1rem; border-radius: 6px; margin-bottom: 1rem; }
        .badge { padding: 0.2rem 0.6rem; border-radius: 4px; font-size: 0.8rem; color: white; }
        .badge-open { background: #2563eb; }
        .badge-in_progress { background: #d97706; }
        .badge-closed { background: #16a34a; }
        .badge-low { background: #6b7280; }
        .badge-medium { background: #d97706; }
        .badge-high { background: #dc2626; }
        input, textarea, select { width: 100%; padding: 0.5rem; margin-bottom: 1rem; border: 1px solid #d1d5db; border-radius: 4px; }
        label { font-weight: bold; display: block; margin-bottom: 0.25rem; }
        .error { color: #dc2626; font-size: 0.85rem; }
    </style>
</head>
<body>
    <nav>
        <a href="{{ route('projects.index') }}">Issue Tracker</a>
    </nav>
    <div class="container">
        @if (session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif
        @yield('content')
    </div>
</body>
</html>
