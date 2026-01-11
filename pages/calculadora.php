<?php
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}

if (!isset($_SESSION['pantalla'])) $_SESSION['pantalla'] = '';
if (!isset($_SESSION['numero1'])) $_SESSION['numero1'] = null;
if (!isset($_SESSION['operacion'])) $_SESSION['operacion'] = null;
if (!isset($_SESSION['error'])) $_SESSION['error'] = '';

$pantalla = &$_SESSION['pantalla'];
$numero1 = &$_SESSION['numero1'];
$operacion = &$_SESSION['operacion'];
$error = &$_SESSION['error'];

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
  $pantalla  = '';
  $numero1   = null;
  $operacion = null;
  $error     = '';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $tecla = $_POST['tecla'] ?? '';
  $error = '';

  $esNumero = ctype_digit($tecla);
  $esOperacion = in_array($tecla, ['+', '-', 'x', '/'], true);

  if ($esNumero) {
    $pantalla .= $tecla;
  } elseif ($tecla === 'C') {
    $pantalla = '';
    $numero1 = null;
    $operacion = null;
  } elseif ($tecla === '←') {
    $pantalla = mb_substr($pantalla, 0, max(0, mb_strlen($pantalla) - 1));
  } elseif ($esOperacion) {
    if ($pantalla !== '') {
      $numero1 = (float)$pantalla;
      $pantalla = '';
      $operacion = $tecla;
    }
  } elseif ($tecla === '=') {
    if ($operacion !== null && $numero1 !== null && $pantalla !== '') {
      $numero2 = (float)$pantalla;

      if ($operacion === '/' && $numero2 == 0.0) {
        $error = 'No se puede dividir para cero';
        $pantalla = '';
        $numero1 = null;
        $operacion = null;
      } else {
        switch ($operacion) {
          case '+': $resultado = $numero1 + $numero2; break;
          case '-': $resultado = $numero1 - $numero2; break;
          case 'x': $resultado = $numero1 * $numero2; break;
          case '/': $resultado = $numero1 / $numero2; break;
        }

        if (is_float($resultado)) {
          $texto = rtrim(rtrim((string)$resultado, '0'), '.');
        } else {
          $texto = (string)$resultado;
        }

        $pantalla = $texto;
        $numero1 = null;
        $operacion = null;
      }
    }
  }
}
?>

<div class="espaciado">
  <h2 class="centrar mb-4">Calculadora</h2>

  <div class="calculadora">
    <div class="pantalla">
      <?php echo htmlspecialchars($pantalla === '' ? '0' : $pantalla); ?>
    </div>

    <?php if (!empty($error)): ?>
      <div class="alert alert-danger mt-3 mb-0" role="alert">
        <?php echo htmlspecialchars($error); ?>
      </div>
    <?php endif; ?>

    <form method="post" action="index.php?page=calculadora" class="mt-3">
      <div class="grid-calc">
        <button class="tecla" type="submit" name="tecla" value="1">1</button>
        <button class="tecla" type="submit" name="tecla" value="2">2</button>
        <button class="tecla" type="submit" name="tecla" value="3">3</button>
        <button class="tecla op" type="submit" name="tecla" value="+">+</button>

        <button class="tecla" type="submit" name="tecla" value="4">4</button>
        <button class="tecla" type="submit" name="tecla" value="5">5</button>
        <button class="tecla" type="submit" name="tecla" value="6">6</button>
        <button class="tecla op" type="submit" name="tecla" value="-">-</button>

        <button class="tecla" type="submit" name="tecla" value="7">7</button>
        <button class="tecla" type="submit" name="tecla" value="8">8</button>
        <button class="tecla" type="submit" name="tecla" value="9">9</button>
        <button class="tecla op" type="submit" name="tecla" value="x">x</button>

        <button class="tecla limpiar" type="submit" name="tecla" value="C">C</button>
        <button class="tecla" type="submit" name="tecla" value="0">0</button>
        <button class="tecla borrar" type="submit" name="tecla" value="←">←</button>
        <button class="tecla op" type="submit" name="tecla" value="/">÷</button>

        <button class="tecla igual" type="submit" name="tecla" value="=">=</button>
      </div>
    </form>
  </div>
</div>