@extends('errors.layout')

@section('title', '500 Internal Server Error')

@section('message')
<div class="error-container">
    <h1>500</h1>
    <h2>Internal Server Error</h2>
    <p>Oops! Something went wrong on our end. Please try again later.</p>
    <a href="{{ url('/') }}" class="btn btn-primary">Go to Home</a>
</div>
@endsection

@section('styles')
<style>
    .error-container {
        text-align: center;
        padding: 50px;
    }
    .error-container h1 {
        font-size: 100px;
        margin: 0;
    }
    .error-container h2 {
        font-size: 24px;
        margin: 10px 0;
    }
    .error-container p {
        font-size: 18px;
        margin: 20px 0;
    }
    .btn {
        padding: 10px 20px;
        font-size: 16px;
        text-decoration: none;
        color: white;
        background-color: #007bff;
        border-radius: 5px;
    }
</style>
@endsection