<?php
function binarySearch($nums, $target) {
    
    $left = 0;
    $right = count($nums) - 1;

    
    while ($left <= $right) {
        
        $mid = floor(($left + $right) / 2);

        
        if ($nums[$mid] === $target) {
            
            return $mid;
        } elseif ($nums[$mid] < $target) {
            
            $left = $mid + 1;
        } else {
            
            $right = $mid - 1;
        }
    }
    // Si salimos del bucle, el target(el objetivo como se le llamaría) no existe en el arreglo
    return -1;
}

echo binarySearch([-1, 0, 3, 5, 9, 12], 9) . "\n"; // Output: 4
echo binarySearch([-1, 0, 3, 5, 9, 12], 2) . "\n"; // Output: -1
echo binarySearch([5], 5) . "\n";                  // Output: 0
echo binarySearch([1, 3, 5, 7, 9], 7) . "\n";      // Output: 3
echo binarySearch([1, 3, 5, 7, 9], 6) . "\n";      // Output: -1
?>