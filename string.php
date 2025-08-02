<?php
$strings = ["Hello", "World", "PHP", "Programming"];

foreach ($strings as $string) {
    $vowels = ['a', 'e', 'i', 'o', 'u'];
    $count = 0;
    $chars = str_split(strtolower($string));
    
    foreach ($chars as $char) {
        if (in_array($char, $vowels)) {
            $count++;
        }
    }
    
    $reversed = strrev($string);
    
    echo "Original String: $string, Vowel Count: $count, Reversed String: $reversed\n\n";
}
?>