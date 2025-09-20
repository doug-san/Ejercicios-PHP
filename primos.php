<?php
function esPrimo($num) {
    if ($num < 2) return false;
    for ($i = 2; $i <= sqrt($num); $i++) {
        if ($num % $i == 0) return false;
    }
    return true;
}

$numero = isset($_GET['num']) ? intval($_GET['num']) : 7;
$resultado = esPrimo($numero);
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Número Primo</title>
<style>
    body { font-family: Arial; background:#f4f4f9; text-align:center; padding:30px; }
    .ok { background:#00df9a; color:white; padding:10px; border-radius:6px; display:inline-block; }
    .fail { background:#ef4444; color:white; padding:10px; border-radius:6px; display:inline-block; }
</style>
</head>
<body>
    <h1>¿Es primo?</h1>
    <form method="get">
        <label>Ingresa un número:</label>
        <input type="number" name="num" min="1" value="<?php echo $numero; ?>">
        <button type="submit">Verificar</button>
    </form>
    <div class="<?php echo $resultado ? 'ok' : 'fail'; ?>">
        <?php echo $resultado ? "✅ $numero es primo" : "❌ $numero no es primo"; ?>
    </div>
</body>
</html>
