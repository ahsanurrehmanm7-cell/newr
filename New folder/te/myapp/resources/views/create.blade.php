
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Record</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-5">

<div class="row d-flex justify-content-center">
    <div class="col-6">
        <h4 class="mb-3">Add New Record</h4>

        <form action="{{ route('userdata.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Name:</label>
                <input type="text" class="form-control" name="name">
             
            </div>

            <div class="mb-3">
                <label class="form-label">Contact:</label>
                <input type="number" class="form-control" name="number">
               
            </div>

            <button type="submit" class="btn btn-primary">Save</button>
        </form>
    </div>
</div>

</body>
</html>
