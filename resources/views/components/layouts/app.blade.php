
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? 'Training Institute Management System' }}</title>

    <style>
        :root {
            --bg: #f4f6f9;
            --surface: #ffffff;
            --text: #1f2937;
            --muted: #6b7280;
            --border: #d1d5db;
            --primary: #2563eb;
            --primary-hover: #1d4ed8;
            --danger: #dc2626;
            --danger-hover: #b91c1c;
            --success-bg: #dcfce7;
            --success-text: #166534;
            --error-text: #dc2626;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            background-color: var(--bg);
            color: var(--text);
            line-height: 1.5;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        header {
            background-color: var(--surface);
            border-bottom: 1px solid var(--border);
            padding: 0.85rem 1.5rem;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.04);
        }

        nav {
            max-width: 1000px;
            margin: 0 auto;
            display: flex;
            align-items: center;
            gap: 1.25rem;
            flex-wrap: wrap;
        }

        nav a {
            text-decoration: none;
            color: var(--text);
            font-weight: 600;
            padding: 0.35rem 0.6rem;
            border-radius: 6px;
            transition: background-color 0.15s ease, color 0.15s ease;
        }

        nav a:hover {
            background-color: #eff6ff;
            color: var(--primary);
        }

        main {
            flex: 1;
            width: 100%;
            max-width: 1000px;
            margin: 2rem auto;
            padding: 0 1.5rem;
        }

        h1 {
            margin-top: 0;
            margin-bottom: 1rem;
            font-size: 1.75rem;
            font-weight: 700;
        }

        .btn,
        button {
            display: inline-block;
            background-color: var(--primary);
            color: #ffffff;
            text-decoration: none;
            border: none;
            border-radius: 6px;
            padding: 0.5rem 0.95rem;
            font-size: 0.9rem;
            font-weight: 500;
            cursor: pointer;
            transition: background-color 0.15s ease, opacity 0.15s ease;
        }

        .btn:hover,
        button:hover:not(:disabled) {
            background-color: var(--primary-hover);
        }

        button:disabled {
            opacity: 0.45;
            cursor: not-allowed;
        }

        .form-group {
            margin-bottom: 1rem;
        }

        label {
            display: block;
            font-weight: 600;
            margin-bottom: 0.35rem;
            font-size: 0.92rem;
        }

        input[type="text"],
        input[type="email"],
        input[type="password"],
        input[type="number"],
        input[type="date"],
        input[type="search"],
        textarea,
        select {
            width: 100%;
            max-width: 420px;
            padding: 0.55rem 0.75rem;
            border: 1px solid var(--border);
            border-radius: 6px;
            background-color: var(--surface);
            color: var(--text);
            font-size: 0.95rem;
            font-family: inherit;
        }

        input[type="search"] {
            max-width: 340px;
        }

        input:focus,
        textarea:focus,
        select:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
        }

        .error,
        .text-danger,
        [class*="error"] {
            color: var(--error-text);
            font-size: 0.85rem;
            margin-top: 0.25rem;
        }

        .inline-form {
            display: inline-block;
            margin: 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background-color: var(--surface);
            border: 1px solid var(--border);
            border-radius: 8px;
            overflow: hidden;
            margin-top: 1rem;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04);
        }

        th,
        td {
            padding: 0.7rem 0.9rem;
            text-align: left;
            border-bottom: 1px solid var(--border);
            font-size: 0.92rem;
        }

        th {
            background-color: #f9fafb;
            font-weight: 600;
            color: #374151;
        }

        tr:last-child td {
            border-bottom: none;
        }

        tr:hover td {
            background-color: #f9fafb;
        }

        td a {
            color: var(--primary);
            text-decoration: none;
            font-weight: 500;
            margin-right: 0.5rem;
        }

        td a:hover {
            text-decoration: underline;
        }

        td button.btn,
        td form button {
            background-color: var(--danger);
            padding: 0.3rem 0.65rem;
            font-size: 0.82rem;
        }

        td button.btn:hover,
        td form button:hover {
            background-color: var(--danger-hover);
        }

        #student-pagination {
            margin-top: 1.25rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        #student-page {
            font-weight: 600;
            color: var(--muted);
        }

        .alert {
            padding: 0.75rem 1rem;
            border-radius: 6px;
            margin-bottom: 1.25rem;
            font-weight: 500;
        }

        .alert-success {
            background-color: var(--success-bg);
            color: var(--success-text);
            border: 1px solid #86efac;
        }

        footer {
            background-color: var(--surface);
            border-top: 1px solid var(--border);
            text-align: center;
            padding: 1rem;
            color: var(--muted);
            font-size: 0.88rem;
        }
    </style>
</head>

<body>

    <x-navbar />

    <main>
        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        {{ $slot }}
    </main>

    <footer>
        &copy; {{ date('Y') }} Training Institute Management System
    </footer>

</body>

</html>
