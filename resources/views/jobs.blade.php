<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jobs</title>
</head>
<body>
    
    <h1>Available Jobs</h1>

    @foreach ($jobs as $job)
           <h2>{{ $job['title'] }}</h2>

        <p>Company: {{ $job['company'] }}</p>

        <p>Salary: ${{ $job['salary'] }}</p>

        <a href="/jobs/{{ $job['id'] }}">
            View Details
        </a>

        <hr>

    @endforeach



</body>
</html>