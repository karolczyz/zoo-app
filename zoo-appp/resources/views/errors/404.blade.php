<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 Not Found</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    @include('errors.layout')

    <div class="container">
        <h1 class="error-title">404</h1>
        <h2 class="error-message">Page Not Found</h2>
        <p>Sorry, the page you are looking for could not be found.</p>
        <a href="{{ url('/') }}" class="btn btn-primary">Go to Home</a>
    </div>

    @include('errors.footer')
</body>
</html>