<?php
function heightChecker($heights) {
    // Aqui Kenia creamos una copia del arreglo original
    $expected = $heights;
    
    // Ordenamos el arreglo 'expected' en orden no decreciente
    sort($expected);
    
    // Inicializamos el contador de desorden
    $count = 0;
    
    // Comparamos los arreglos heights y expected
    for ($i = 0; $i < count($heights); $i++) {
        if ($heights[$i] !== $expected[$i]) {
            $count++;
        }
    }
    
    // Devolveremos el número de índices que no coinciden
    return $count;
}

// Ejemplos de uso
echo heightChecker([1, 1, 4, 2, 1, 3]) . "\n"; // Output: 3
echo heightChecker([5, 1, 2, 3, 4]) . "\n";   // Output: 5
echo heightChecker([1, 2, 3, 4, 5]) . "\n";   // Output: 0
?>