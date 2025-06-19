<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - ZOO</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.3/font/bootstrap-icons.css">
    <style>
        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(to right, #e2e8f0, #e5e7eb);
            padding: 20px;
        }

        .error-container {
            max-width: 600px;
            text-align: center;
            background-color: white;
            padding: 3rem;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        }

        .error-code {
            font-size: 8rem;
            font-weight: bold;
            color: #0072CE;
            line-height: 1;
        }

        .btn-primary {
            background-color: #0072CE;
            border-color: #0072CE;
        }

        .btn-primary:hover {
            background-color: #005bb7;
            border-color: #005bb7;
        }
    </style>
</head>
<body>
    <div class="error-container">
        <h1 class="error-code">@yield('code')</h1>
        <h2 class="mb-4">@yield('title')</h2>
        <p class="lead mb-5">@yield('message')</p>
        <a href="{{ url('/') }}" class="btn btn-primary btn-lg px-4">
            <i class="bi bi-house-door me-2"></i>Powrót do strony głównej
        </a>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
