<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Companies</title>
</head>
<body>
    <h1>Available Companies</h1>

    @foreach ($companies as $company)
    <h2>{{$company ['name']}}</h2>
    <p>Industry {{$company ['industry']}}</p>

    <a href="/companies/{{$company['id'] }}"> View Details</a>

    <hr>
    @endforeach
</body>
</html>