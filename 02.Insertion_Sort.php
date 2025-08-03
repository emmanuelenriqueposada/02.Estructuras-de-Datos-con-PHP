<?php
function insertionSort($arr) {
    // Obtener el tamaño del arreglo
    $n = count($arr);
    
    // Guardar el último elemento
    $value = $arr[$n - 1];
    
    // Iniciar desde el penúltimo índice
    $i = $n - 2;
    
    // Mover elementos mayores hacia la derecha
    while ($i >= 0 && $arr[$i] > $value) {
        // Mover el elemento actual a la derecha
        $arr[$i + 1] = $arr[$i];
        
        // Imprimir el arreglo después de cada movimiento
        echo implode(", ", $arr) . "\n";
        
        // Mover al siguiente índice
        $i--;
    }
    
    // Colocar el valor en su posición correcta
    $arr[$i + 1] = $value;
    // Imprimir el arreglo final
    echo implode(", ", $arr) . "\n";
}

$arr = [1, 2, 4, 5, 3];
insertionSort($arr);
?>