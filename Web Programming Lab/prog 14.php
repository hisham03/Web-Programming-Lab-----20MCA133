<?php
// Store student names in an array 
$students = array("Rahul", "Anu", "Sneha", "Arjun", "Meera");

// Display the original array 
echo "<h3>Original Array:</h3>";
echo "<pre>";
print_r($students);
echo "</pre>";

// Sort the array in ascending order 
asort($students);

echo "<h3>Ascending Order (asort):</h3>";
echo "<pre>";
print_r($students);
echo "</pre>";

// Sort the array in descending order 
arsort($students);

echo "<h3>Descending Order (arsort):</h3>";
echo "<pre>";
print_r($students);
echo "</pre>";
?>