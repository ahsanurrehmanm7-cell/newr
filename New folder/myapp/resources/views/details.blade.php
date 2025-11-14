<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
<table class="table table-bordered">
    <thead class="table-info">
        <tr>
            <th>Name</th>
            <th>Contact</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($users as $user)
            <tr>
                <td>{{ $user->name }}</td>
                <td>{{ $user->contact }}</td>
                
                    <td> <a class="btn btn-warning" href="{{ route('usermodel.show',$user->id)}}">Details</a></td>
            </tr>
          @endforeach
    </tbody>
</table>
</body>
</html>