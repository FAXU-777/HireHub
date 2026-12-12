@extends('layouts.app')

@section('title', $job['title'])

@section('content')

    <h1>{{ $job['title'] }}</h1>

    <p>Job ID: {{ $job['id'] }}</p>

    <p>Company: {{ $job['company'] }}</p>

    <p>Salary: ${{ $job['salary'] }}</p>

    <a href="/jobs">Back to Jobs</a>

@endsection