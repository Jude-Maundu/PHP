<?php
 $fruits =["Mango", "apple", "Melon" , "Banana", "Orange"];

 for ($i=0; $i<count ($fruits); $i++){

    echo $fruits[$i] . "<br>";

 }


//  how to seach items in an array

if (in_array("Red", $fruits)){
    echo "found";
}else{
     echo "not found";
}

// sort($fruits);
// rsort($fruits);
// asort($fruits);
// ksort($fruits);

array_push($fruits, "Avocado"); // add item to the end of the array 
array_pop($fruits); 

// how to remove an item from an array  both indexed and associative arrays 
?>


