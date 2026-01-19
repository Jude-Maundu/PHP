<?php 

$grade = "A";

switch ($grade){
    case ($grade === "A"):
        echo "$grade"."Excellent";
        break;
    case ($grade === "B"):
        echo "$grade"." Very Good";
        break;
    case ($grade === "C"):
        echo "$grade"."Good";
        break;
    case ($grade === "D"):
        echo "$grade"."Fair";
        break;
    case ($grade === "F"):
        echo "$grade"."Fail";
        break; 
    default:
        echo "$grade"."Invalid grade!";
        break;
}  ; 

?> 