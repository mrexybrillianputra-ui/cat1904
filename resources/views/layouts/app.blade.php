 <!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title','KUIS 1904')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        :root {
            --navy: #102a43;
            --blue: #2563eb;
            --light: #f3f7fc;
        }

        body {
            background: var(--light);
            color: #172b4d;
            font-family: system-ui, sans-serif;
        }

        .navbar {
            background: var(--navy);
        }

        .brand {
            font-weight: 800;
            letter-spacing: .5px;
        }

        .hero {
            background: linear-gradient(135deg, #102a43, #2563eb);
            color: white;
            border-radius: 24px;
            padding: 42px;
        }

        .card {
            border: 0;
            border-radius: 18px;
            box-shadow: 0 8px 28px #102a4310;
        }

        .btn-primary {
            background: #2563eb;
            border-color: #2563eb;
        }

        .form-control,
        .form-select {
            padding: .7rem;
            border-radius: 10px;
        }

        .container {
            max-width: 1100px;
        }

        /* Tampilan khusus halaman ujian */
        body.exam-page {
            background: #f1f5f9;
            margin: 0;
        }

        body.exam-page main {
            max-width: 100%;
            padding: 20px;
            margin: 0;
        }
    </style>
</head>

<body class="@yield('body-class')">

    @if (!request()->routeIs('public.take', 'public.result'))
        <nav class="navbar navbar-dark mb-4">
            <div class="container">
                <a class="navbar-brand brand" href="/">
                    KUIS <span class="text-info">1904</span>
                </a>

                <div class="d-flex gap-2">
                    <a class="btn btn-sm btn-outline-light" href="/control/login">Control</a>
                    <a class="btn btn-sm btn-outline-light" href="/admin/login">Admin</a>
                </div>
            </div>
        </nav>
    @endif

    <main class="container pb-5">
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @yield('content')
    </main>

    @if (!request()->routeIs('public.take'))
        <footer class="text-center text-secondary small py-4">
            KUIS 1904 | BPS BANGKA TENGAH
        </footer>
    @endif

    {{-- Bootstrap JavaScript --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    @stack('scripts')

</body>
</html>