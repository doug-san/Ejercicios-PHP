<?php
function esPalindromo($texto) {
    // Convertimos a minúsculas y quitamos espacios
    $limpio = strtolower(str_replace(' ', '', $texto));
    // Comparamos con su versión invertida
    return $limpio === strrev($limpio);
}

$cadena = isset($_GET['texto']) ? $_GET['texto'] : "oso";
$resultado = esPalindromo($cadena);
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Palíndromos</title>
<style>
    body { font-family: Arial; background:#f4f4f9; text-align:center; padding:30px; }
    input, button { padding:6px 10px; margin:5px; }
    .ok { background:#00df9a; color:white; padding:10px; border-radius:6px; display:inline-block; }
    .fail { background:#ef4444; color:white; padding:10px; border-radius:6px; display:inline-block; }
</style>
</head>
<body>
    <h1>¿Es Palíndromo?</h1>
    <form method="get">
        <label>Escribe un texto:</label>
        <input type="text" name="texto" value="<?php echo htmlspecialchars($cadena); ?>">
        <button type="submit">Verificar</button>
    </form>
    <div class="<?php echo $resultado ? 'ok' : 'fail'; ?>">
        <?php echo $resultado ? "✅ \"$cadena\" es un palíndromo" : "❌ \"$cadena\" no es un palíndromo"; ?>
    </div>
</body>
</html>
