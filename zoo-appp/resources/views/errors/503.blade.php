@extends('errors.layout')

@section('title', 'Service Unavailable')

@section('content')
<div class="error-container">
    <h1 class="error-code">503</h1>
    <h2 class="error-message">Service Unavailable</h2>
    <p class="error-description">Sorry, the service is temporarily unavailable. Please try again later.</p>
    <a href="{{ url('/') }}" class="btn btn-primary">Return to Home</a>
</div>
@endsection