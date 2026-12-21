<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Event Registration') | Event Registration</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <style>
        :root { --brand: #183b66; --brand-dark: #102b4c; }
        body { background: #f4f7fb; color: #1f2937; }
        .navbar-brand, .brand-text { color: var(--brand) !important; font-weight: 750; letter-spacing: -.02em; }
        .btn-primary { background: var(--brand); border-color: var(--brand); }
        .btn-primary:hover { background: var(--brand-dark); border-color: var(--brand-dark); }
        .hero { background: linear-gradient(135deg, #183b66, #2874a6); color: white; }
        .form-control { min-height: 46px; }
        .card { border: 0; border-radius: 16px; box-shadow: 0 8px 28px rgba(22, 44, 72, .07); }
        .table thead th { color: #667085; font-size: .78rem; text-transform: uppercase; letter-spacing: .04em; white-space: nowrap; }
    </style>
    @stack('styles')
</head>
<body>
@yield('content')
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
@stack('scripts')
</body>
</html>
