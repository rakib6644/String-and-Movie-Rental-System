<?php

$strings = ["Bangladesh", "Laravel", "PHP", "Assignment"];

foreach ($strings as $string) {
    $match = preg_match_all('/[aeiou]/i', $string);
    $count = strlen($string) - $match;
    echo "Original String: $string\n";
    echo "Consonant Count: $count\n";
    echo "Uppercase String: " . strtoupper($string) . "\n";
    echo "------------------------------\n";
}