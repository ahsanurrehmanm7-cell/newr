<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=\, initial-scale=1.0">
    <title>Document</title>
    
</head>
<body>
   <div class="row d-flex justify-content-center">
    <div class="col-6">
        <h4 class="mb-3">Add New Record</h4>

        <form action="{{ route('product.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Name:</label>
                <input type="text" class="form-control" name="name">
             
            </div>

               <div class="mb-3">
                <label class="form-label">email:</label>
                <input type="number" class="form-control" name="email">
               
            </div>

            <div class="mb-3">
                <label class="form-label">Contact:</label>
                <input type="number" class="form-control" name="number">
               
            </div>

              

            <button type="submit" class="btn btn-primary">Save</button>
        </form>
</body>
</html>