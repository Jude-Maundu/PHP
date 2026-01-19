<?php

// A function is a reusable block of code that performs a specific task.
// they improve  readability 
// simplify code maintenance
// avoid repetition of code
// as php apps grow in size n complexity the use of function becomes essential

// TYPES OF FUNCTIONS
// Built-in-functions - predefined functions provided by php
// User-defined functions - functions created by programmers to perform specific tasks


function sum($num1 , $num2=50){
    return $num1 + $num2;
}

 echo sum(90, 78);











 function username($firstName){

    return strtoupper($firstName);
 }

 echo username("Jude") ;










?>
