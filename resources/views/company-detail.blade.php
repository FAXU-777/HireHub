@extends('layouts.app')

@section('title', $company['name'])

@section('content')

    <h1>{{ $company['name'] }}</h1>

    <p>Company ID: {{ $company['id'] }}</p>

    <p>Location: {{ $company['location'] }}</p>

    <p>Industry: {{ $company['industry'] }}</p>

    <a href="/companies">Back to Companies</a>

@endsection