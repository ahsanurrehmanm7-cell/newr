    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $number1 = (int)$_POST["num1"]; // Get the value from the input field named "username"
        $number2 =(int) $_POST["num2"]; // Get the value from the input field named "username"
        $sum=$number1+$number2;
        echo $sum;
        // You can now process $username, e.g., save it to a database, perform validation, etc.
    }
    ?>
