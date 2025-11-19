<?php
try {
    $filename = "data.txt";

    if (!file_exists($filename)) {
        throw new Exception("File not found. Please upload it first.");
    }

    $content = file_get_contents($filename);
    echo "File Content: <br>";
    echo nl2br($content); // keep line breaks
} catch (Exception $e) {
    echo $e->getMessage();
}
?>