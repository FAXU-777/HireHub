@extends('layouts.app')

@section('title', 'Create Job')

@section('content')

    <h1>Create a New Job</h1>

    @if ($errors->any())
        <ul style="color: red;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form method="POST" action="/jobs">

        @csrf

        <div>
            <label>Job Title:</label>
            <input type="text" name="title"
                   value="{{ old('title') }}">
        </div>

        <br>

        <div>
            <label>Company:</label>

            <select name="company_id">
                @foreach ($companies as $company)
                    <option value="{{ $company->id }}"
                        @selected(old('company_id') == $company->id)>
                        {{ $company->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <br>

        <div>
            <label>Description:</label>
            <textarea name="description">{{ old('description') }}</textarea>
        </div>

        <br>

        <div>
            <label>Salary:</label>
            <input type="number" name="salary" step="0.01"
                   value="{{ old('salary') }}">
        </div>

        <br>

        <button type="submit">Create Job</button>

    </form>

    <br>

    <a href="/jobs">Back to Jobs</a>

@endsection