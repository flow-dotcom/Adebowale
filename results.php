<?php
if (isset($_GET['keyword'])) {
    $keyword = htmlspecialchars($_GET['keyword']);
    echo "You searched for: " . $keyword;
} else {
    echo "No search keyword provided.";
}
?>\