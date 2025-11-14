<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        .form-check-label {
            width: 350px;
        }

        #button {
            width: 87px;

        }

        #color {
            color: yellow;
            background-color: fuchsia;
        }
    </style>
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
</head>

<h3>My Application</h3>

<div class="d-flex justify-content-center">
    <div class="p-2 d-flex flex-column">
        <label for="name">Name</label>
        <input type="text" name="name" placeholder="search by name" class="form-check-label">

        <label for="contact">Contact</label>
        <input type="text" name="contact" placeholder="search by contact" class="form-check-label">
        <div class="d-flex justify-content-center">
            <input id="button" class=" mt-2 btn btn-primary" type="submit" name="submit" value="search">
        </div>

    </div>



</div>

<body class="p-5">
    <h3 class="mb-3">User Records</h3>
    @if (session('success'))
    <div class="alert alert-primary">
        {{ session('success') }}
    </div>
    @endif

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


                <td>
                    <div class="d-flex gap-2">

                        <a class="btn btn-danger" href="{{ route('usermodel.edit',$user->id)}}">Edit</a>
                        <a class="btn btn-warning" href="{{ route('usermodel.show',$user->id)}}">Details</a>
                        <form onclick="return confirm('are you sure ,you want to delete this data')" action="{{ route('usermodel.destroy',$user->id)}}" method="POST">
                            @csrf
                            @method("DELETE")
                            <button class="btn btn-primary">Delete</button>

                        </form>

                    </div>

                </td>

                <td>
                    <img src="{{asset('storage/'.$user->image)}}">
                </td>

            </tr>
            @endforeach
        </tbody>

    </table>
    <a href="{{ route('usermodel.create') }}" id="color" class="btn btn-info text-dark">Add New Record</a>
</body>

</html>