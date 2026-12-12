<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Job Details</title>
</head>
<body>

    <h1>{{$job ['title']}}</h1>
    <p>Job ID: {{$job ['id']}}</p>
    <p>Company: {{$job ['company'] }}</p>
    <p>Salary: {{$job ['salary']}}</p>


    

    <a href ="/jobs"> Go back to jobs</a>


</body>
</html>