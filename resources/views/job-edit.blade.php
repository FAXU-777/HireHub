@extends('layouts.app')

@section('title', 'Edit Job')

@section('content')

    <h1>Edit Job</h1>

    @if ($errors->any())
        <ul style="color: red;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form method="POST" action="/jobs/{{ $job->id }}">

        @csrf
        @method('PUT')

        <div>
            <label>Job Title:</label>

            <input type="text" name="title"
                   value="{{ old('title', $job->title) }}">
        </div>

        <br>

        <div>
            <label>Company:</label>

            <select name="company_id">

                @foreach ($companies as $company)

                    <option value="{{ $company->id }}"
                        @selected(old('company_id', $job->company_id) == $company->id)>

                        {{ $company->name }}

                    </option>

                @endforeach

            </select>
        </div>

        <br>

        <div>
            <label>Description:</label>

            <textarea name="description">{{ old('description', $job->description) }}</textarea>
        </div>

        <br>

        <div>
            <label>Salary:</label>

            <input type="number" name="salary" step="0.01"
                   value="{{ old('salary', $job->salary) }}">
        </div>

        <br>

        <button type="submit">Update Job</button>

    </form>

    <br>

    <a href="/jobs/{{ $job->id }}">Cancel</a>

@endsection