<?php
class DivisionByZeroException extends Exception {}

function safe_divide($a, $b) {
    if ($b == 0) {
        throw new DivisionByZeroException("Cannot divide by zero.");
    }
    return $a / $b;
}

try {
    if (isset($_GET['num1']) && isset($_GET['num2'])) {
        $num1 = (float) $_GET['num1'];
        $num2 = (float) $_GET['num2'];

        $result = safe_divide($num1, $num2);
        echo "Result: $num1 ÷ $num2 = $result";
    } else {
        echo "Please provide num1 and num2 in the URL.";
    }
} catch (DivisionByZeroException $e) {
    echo "Error: " . $e->getMessage();
} catch (Exception $e) {
    echo "Unexpected error: " . $e->getMessage();
}
?>