<?php

$text = "Welcome to PHP Programming";

echo "Original String: " . $text . "<br><br>";

echo "Length: " . strlen($text) . "<br>";

echo "Reverse: " . strrev($text) . "<br>";

echo "Position of 'PHP': " . strpos($text, "PHP") . "<br>";

echo "Lowercase: " . strtolower($text) . "<br>";

echo "Uppercase: " . strtoupper($text) . "<br>";

echo "Substring: " . substr($text, 11, 3) . "<br>";

echo "Replace: " . str_replace("PHP", "Java", $text) . "<br>";

echo "First Letter Capital: " . ucfirst("php programming") . "<br>";

?>