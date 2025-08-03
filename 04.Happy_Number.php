<?php
function isHappy($n) {
    // Conjunto para rastrear números ya visitados
    $seen = [];
    while ($n != 1 && !in_array($n, $seen)) {
        // Agregar el número actual al conjunto de visitados
        $seen[] = $n;
        // Calcular la suma de los cuadrados de los dígitos
        $sum = 0;
        while ($n > 0) {
            $digit = $n % 10; // Obtener el último dígito
            // Calcular el cuadrado del dígito y sumarlo
            $sum += $digit * $digit; // Sumar el cuadrado del dígito
            $n = intdiv($n, 10); // Eliminar el último dígito
        }        
        $n = $sum;
    }
    // Si el número llega a 1, es feliz; de lo contrario, no lo es
    return $n == 1;
}

echo isHappy(19) ? "true\n" : "false\n"; // Output: true
echo isHappy(2) ? "true\n" : "false\n";  // Output: false
?>