<?php
function airtimeBalance($currentBalance, $costPerMinute, $minutesUsed) {
    $totalCharge = $costPerMinute * $minutesUsed;

    if ($totalCharge > $currentBalance) {
        return "Insufficient balance";
    } else {
        return $totalCharge;
    }
}

// Call the function once
$result = airtimeBalance(40, 2, 30);

// Output result
if (is_string($result)) {
    echo $result;
} else {
    echo "Total charge for the call is: " . $result;
}
?>
