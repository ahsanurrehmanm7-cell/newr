<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css')}}">
</head>
<h1>Simple form</h1>
<body class="p-5">

 <div class="row d-flex justify-content-center">
    <div class="col-6">
        <h4 class="mb-3">Add New Record</h4>

        <form action="{{ route('usermodel.store') }}" method="post" enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                <label class="form-label">Name:</label>
                <input type="text" class="form-control" name="name">
             
            </div>

            <div class="mb-3">
                <label class="form-label">Contact:</label>
                <input type="number" class="form-control" name="number">
               
            </div>
            <div class="mb-3">
                <label class="form-label">Image:</label>
                <input type="file" class="form-control" name="image">
               
            </div>

            <button type="submit" class="btn btn-primary">Save</button>
        </form>
    </div>
</div>

</body>
</html>