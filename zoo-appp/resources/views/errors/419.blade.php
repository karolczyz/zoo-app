@extends('errors.layout')

@section('title', 'Page Expired')

@section('message')
<div class="text-center">
    <h1 class="display-1">419</h1>
    <h2>Page Expired</h2>
    <p>Sorry, your session has expired. Please refresh the page or return to the main page.</p>
    <a href="{{ url('/') }}" class="btn btn-primary">Go to Main Page</a>
</div>
@endsection