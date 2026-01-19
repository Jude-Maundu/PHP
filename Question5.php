
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<form method="post" style="border: 3px red ;">
    <h2>Student Grade</h2>
    <label for="number">Score 1</label>
    <input type="number" placeholder="Enter grade" name="score1" required maxlength="100">
    <br><br>
    <label for="number">Score 2</label>
    <input type="number" placeholder="Enter grade" name="score2" required  maxlength="100">
    <br><br>
    <label for="number">Score 3</label>
    <input type="number" placeholder="Enter grade" name="score3" required  maxlength="100">
    <br><br>
    <label for="number">Score 4</label>
    <input type="number" placeholder="Enter grade" name="score4" required   maxlength="100">
    <br><br>
    <label for="number">Score 5</label>
    <input type="number" placeholder="Enter grade" name="score5" required  maxlength="100">
    <br><br>
    <h1>Check your grade</h1>
    <input type="submit" name="submit" value="calculate">
    
</form>
<?php

if(isset($_POST ['submit'])){
    $Marks = [];
 
 
// Subject marks
for($i=1; $i<=5; $i++){
    $Marks[]=(float)$_POST["score$i"];
}




// Calculate the average
$Total = array_sum($Marks);
$NumberOfSubjects = count($Marks);
$Average = $Total / $NumberOfSubjects;


// Assign average to grade variable
$grade = $Average;

// Check grade range and output grade letter
if ($grade >= 0 && $grade <= 40) {
    echo "Your Grade is " . $grade . " an ". "<b>F</b>";
} elseif ($grade >= 41 && $grade <= 60) {
    echo "Your Grade is " . $grade ." a "."<b>C+</b>";
} elseif ($grade >= 61 && $grade <= 80) {
    echo "Your Grade is " . $grade ." a "."<b>B</b>";
} elseif ($grade >= 81 && $grade <= 100) {
    echo "Your Grade is " . $grade ." an "."<b>A</b>";
}
}
?>
    

 
    
</body>
</html>




