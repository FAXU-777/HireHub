@extends('layouts.app')

@section('title', 'Create Company')

@section('content')

    <h1>Create Company</h1>

    @if ($errors->any())
        <ul style="color: red;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form method="POST" action="/companies">

        @csrf

        <div>
            <label>Company Name:</label>
            <input type="text" name="name"
                   value="{{ old('name') }}">
        </div>

        <br>

        <div>
            <label>Location:</label>
            <input type="text" name="location"
                   value="{{ old('location') }}">
        </div>

        <br>

        <div>
            <label>Industry:</label>
            <input type="text" name="industry"
                   value="{{ old('industry') }}">
        </div>

        <br>

        <button type="submit">Create Company</button>

    </form>

    <br>

    <a href="/companies">Back to Companies</a>

@endsection