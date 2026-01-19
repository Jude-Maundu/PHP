<?php

// We want to print all prime numbers from 1 to 20
// A prime number can ONLY be divided by 1 and itself

// This loop goes through all numbers from 1 to 20
for ($number = 0; $number <= 20; $number++) {

    // This will count how many numbers divide $number
    $divisors = 0;

    // This loop checks every number from 0 up to the current $number
    for ($i = 1; $i <= $number; $i++) {

        // The % operator gives the remainder
        // If remainder is 0, it means $i divides $number perfectly
        if ($number % $i == 0) {
            // Increase the divisor count
            $divisors++;
        }
    }

    // A prime number has EXACTLY 2 divisors: 1 and itself
    if ($divisors == 2) {

        // Print the number followed by a coma
        echo  "<button>$number</button>"."  "; 
    }
}

?>
 