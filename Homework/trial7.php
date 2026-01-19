<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2>Subject marks</h2>
    <form bindsubmit="" method="post">
        Subject 1: <input type="number" name="marks[]" required> <br><br>
        Subject 2: <input type="number" name="marks[]" required> <br><br>
        Subject 3: <input type="number" name="marks[]" required> <br><br>
        Subject 4: <input type="number" name="marks[]" required> <br><br>

        <input type="submit" name="submit" value="Calculate Average">

        </form>
        <?php
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {

            $marks = $_POST['marks'];

            $total = array_sum($marks);

            $average = $total / count($marks);

            echo "<h2>Average Marks: " . $average . "</h2>";
        }



?>

    
</body>
</html>