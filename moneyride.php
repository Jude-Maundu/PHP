<?php
function calculateFare($distanceKm) {
    $baseFare = 200;
    $costPerKm = 50;

    $totalFare = $baseFare + ($distanceKm * $costPerKm);

    return $totalFare;
}

// Example usage
echo "Total fare is: " . calculateFare(10);
?>
