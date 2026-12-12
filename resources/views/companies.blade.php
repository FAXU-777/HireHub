@extends('layouts.app')

@section('title', 'Companies')

@section('content')

    <h1>Available Companies</h1>

    @foreach ($companies as $company)

        <h2>{{ $company['name'] }}</h2>

        <p>Industry: {{ $company['industry'] }}</p>

        <p>Location: {{ $company['location'] }}</p>

        <a href="/companies/{{ $company['id'] }}">
            View Details
        </a>

        <hr>

    @endforeach

@endsection