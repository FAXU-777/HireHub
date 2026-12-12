<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Company Detail</title>
</head>
<body>
    <p>Company Name: {{$company ['name'] }}</p>
    <p>Company iD: {{$company ['id']}}</p>
    <p>Company Location: {{$company ['location']}}</p>
    <p>Company Industry: {{$company ['industry']}}</p>

    <a href="/companies">Go back to companies</a>
</body>
</html>