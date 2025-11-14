
@php
$name="Khizer";
$age=18;

@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
<p>{{$name}}</p>
<p>{{$age}}</p>

<form method="post" action="submit">
    <label for="name">Name:</label>
    <input type="text" name="name">
    <label for="name">Number:</label>
    <input type="number" class="form-check-input" name="number">
</form>

</body>
</html>