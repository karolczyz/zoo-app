@extends('errors.layout')

@section('title', 'Unauthorized')

@section('message')
<div class="error-container">
    <h1>401</h1>
    <h2>Unauthorized Access</h2>
    <p>Sorry, you are not authorized to access this page.</p>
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
        color: #fff;
        background-color: #007bff;
        border-radius: 5px;
    }
</style>
@endsection