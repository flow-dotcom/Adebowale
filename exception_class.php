<?php
class NegativeNumberException extends Exception {}

function check_number($num) {
    if ($num < 0) {
        throw new NegativeNumberException("Negative numbers are not allowed: $num");
    }
    return $num;
}

try {
    if (isset($_GET['num'])) {
        $num = (int) $_GET['num'];
        $checked = check_number($num);
        echo "Number is valid: $checked";
    } else {
        echo "Please provide a number in the URL (?num=5)";
    }
} catch (NegativeNumberException $e) {
    echo "Error: " . $e->getMessage();
}
?>