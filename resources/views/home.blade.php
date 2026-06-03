<?php
    $x = "Hello World";
    $y = 10;
    $z = 25.50;

    echo $x;
    echo $sum;
    // if($_POST){
    //     echo $_POST['num1'];
    // }
    
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Homepage</title>

    <link href="{{ asset ('bootstrap-5.3.8-dist/css/bootstrap.min.css') }}" rel="stylesheet">
<script src="{{ asset ('bootstrap-5.3.8-dist/js/bootstrap.bundle.min.js') }}"></script>
</head>
<body>
    <h1>MY DEMONSTRATION PAGE</h1>
    
    {{$x}}
    <p>The sum of {{$y}} and {{$z}} is:</p>
    
    <h2>Forms</h2>
    <!--form-->
<form method="POST" action="/submit-calculate">
    <div class="form-group col-md-6">
        <label>1st Num:</label>
        <input type="text" class="form-control" name="num1">
    </div>

    <div class="form-group col-md-6">
        <label>2nd Num:</label>
        <input type="text" class="form-control" name = "num2">
    </div>

    <button type="submit" class="btn btn-primary">Calculate</button>
</form>
@if($_POST)
    <p>{{$num1}} + {{$num2}} is {{$sum}} <p>
@endif

</body>
</html>