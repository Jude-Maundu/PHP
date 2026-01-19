<!DOCTYPE html>
<html>
<head>
    <title>Doc</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f6f8;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .container {
            background-color: #ffffff;
            padding: 25px;
            width: 380px;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }

        h2 {
            text-align: center;
        }

        label {
            font-weight: bold;
        }

        input[type="number"] {
            width: 100%;
            padding: 8px;
            margin-bottom: 15px;
        }

        input[type="submit"] {
            width: 100%;
            padding: 10px;
            background-color: #007bff;
            color: white;
            border: none;
            font-size: 16px;
            cursor: pointer;
        }

        .result {
            margin-top: 20px;
            font-weight: bold;
            text-align: center;
        }

        /* Graph styling */
        .graph-container {
            width: 100%;
            background-color: #ddd;
            border-radius: 5px;
            margin-top: 10px;
        }

        .graph-bar {
            height: 25px;
            background-color: #28a745;
            text-align: center;
            color: white;
            line-height: 25px;
            border-radius: 5px;
        }
    </style>
</head>

<body>

<div class="container">
    <h2>Enter Four Subject Marks</h2>

    <form method="post">
        <label>Subject 1</label>
        <input type="number" name="marks[]" required>

        <label>Subject 2</label>
        <input type="number" name="marks[]" required>

        <label>Subject 3</label>
        <input type="number" name="marks[]" required>

        <label>Subject 4</label>
        <input type="number" name="marks[]" required>

        <input type="submit" name="submit" value="Calculate Average">
    </form>

    <?php
    if (isset($_POST['submit'])) {

        $marks = $_POST['marks'];
        $total = array_sum($marks);
        $average = $total / count($marks);

        echo "<div class='result'>Average Mark: $average</div>";

        // Draw graph (percentage bar)
        echo "
        <div class='graph-container'>
            <div class='graph-bar' style='width: {$average}%'>
                {$average}%
            </div>
        </div>
        ";
    }
    ?>
</div>

</body>
</html>
