<?php
function generarFibonacci($n) {
    if ($n <= 0) return [];
    if ($n == 1) return [0];
    $fibonacci = [0, 1];
    for ($i = 2; $i < $n; $i++) {
        $fibonacci[$i] = $fibonacci[$i - 1] + $fibonacci[$i - 2];
    }
    return $fibonacci;
}

$n = isset($_GET['n']) ? intval($_GET['n']) : 10;
$serie = generarFibonacci($n);
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Fibonacci</title>
<style>
    body { font-family: Arial; background:#f4f4f9; text-align:center; padding:30px; }
    .chip { background:#00df9a; color:white; padding:6px 10px; margin:4px; border-radius:12px; display:inline-block; }
</style>
</head>
<body>
    <h1>Serie Fibonacci</h1>
    <form method="get">
        <label>¿Cuántos términos?</label>
        <input type="number" name="n" min="1" value="<?php echo $n; ?>">
        <button type="submit">Generar</button>
    </form>
    <div>
        <?php foreach ($serie as $valor): ?>
            <span class="chip"><?php echo $valor; ?></span>
        <?php endforeach; ?>
    </div>
</body>
</html>
