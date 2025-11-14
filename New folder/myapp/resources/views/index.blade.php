<!DOCTYPE html>
<html lang="en">
<head>
  <title>Bootstrap Example</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body class="bg-light">

<div class="container mt-3">
  <h2 class="text-center mb-4">Add Student</h2>
  @if(session('success'))
  <div class="alert alert-danger">
    {{(session('success'))}}
  </div>
  @endif
  <form action="{{route('students.store'}}" method="post" class="mb-4">
    @csrf

    <div class="row">
        <div class="col md-4"></div>
      <label for="name">name:</label>
      <input type="text" class="form-control" id="name" placeholder="Enter name" name="name" required>
    </div>
         <div class="col md-4"></div>
      <label for="email">email:</label>
      <input type="text" class="form-control" id="email" placeholder="Enter email" name="email" required>
    </div>
    <div class="mb-3">
      <label for="phone">phone:</label>
      <input type="phone" class="form-control" id="phone" placeholder="Enter phone" name="phone" required>
    </div>
    <div class="col-md-1">
    <button type="submit" class="btn btn-primary">Submit</button>
    </div>
  </form>
  <h3 class="tect-center mb-3">student list</h3>
</div>
<table class="table table-border bg-white">
    <thead class="table-dark">
        <tr>
            <th>id</th>
            <th>name</th>
            <th>email</th>
            <th>phone</th>
            <th>Created at</th>
        </tr>
    </thead>
    <tbody>
        @foreach($students as stu)
        <tr>
            <td>{{ $stu->id }}</td>
            <td>{{ $stu->name }}</td>
            <td>{{ $stu->email }}</td>
            <td>{{ $stu->phone }}</td>
            <td>{{ $stu->created_at->formate('d M Y') }}</td>
        </tr>
        @endforeach

    </tbody>
</table>
<div class="d-flex justify-content-center">
    {{ $students->links() }}
</div>
</div>
</body>
</html>
