<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>trial5</title>
</head>
<body>
    <h2>Enter Your grades here</h2>

    <form method="post">
        grade 1 : <input type="number" name="grade[]" required> <br><br>
         grade 2 : <input type="number" name="grade[]" required> <br><br>
          grade 3 : <input type="number" name="grade[]" required> <br><br>
           grade 4 : <input type="number" name="grade[]" required> <br><br>
            grade 5 : <input type="number" name="grade[]" required> <br><br>
             grade 6 : <input type="number" name="grade[]" required> <br><br>
        
             
    <input type="submit" name="submit" value="Calculate Average">
    </form>
    <?php
    if (isset($_POST['submit'] )){

        $grade = $_POST ['grade'];

        $total = array_sum($grade);

        $average = $total/count($grade);

    echo "<h2>Average is : . $average</h2>";

    }






?>
</body>
</html>