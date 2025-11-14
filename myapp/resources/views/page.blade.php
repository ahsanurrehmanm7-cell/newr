<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=
     initial-scale=1.0">
    <title>Document</title>
    <link href="./">
</head>
<body>
    <div class="container">
        <h3>Simple form in laravel</h3> 
        <form>
            <label for="name" class="form_label">Name</label>
            <input type="text" name="name" class="input_controler"> <br><br>

            <label for="email" class="form_label">Email</label>
            <input type="text" name="email" class="input_controler"> <br><br>

            <label for="pwd" class="form_label">Password</label>
            <input type="password" name="pwd" class="input_controler"><br><br> 

            <label for="phone" class="form_label">phone</label>
            <input type="number" name="phone" class="input_controler"> <br><br>

            <label for="dsc" class="form_label">description</label>
            <textarea rows="5" cols="6" placeholder="write about yourself"></textarea><br><br>

            <input type="button" name="btn" class="btn-danger" value="submit">
        </form>
    </div>
</body>
</html>