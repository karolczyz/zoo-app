@extends('errors.layout')

@section('title', '403 Forbidden')

@section('message')
<div class="text-center">
    <h1 class="display-1">403</h1>
    <h2>Forbidden</h2>
    <p>You do not have permission to access this page.</p>
    <a href="{{ url('/') }}" class="btn btn-primary">Return to Home</a>
</div>
@endsection