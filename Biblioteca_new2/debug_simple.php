<?php
// Versión simple para depurar errores
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>Debug Simple</h1>";

// 1. Verificar PHP
echo "<div>PHP Version: " . PHP_VERSION . "</div>";

// 2. Verificar si el archivo de configuración existe
if (file_exists('includes/database.php')) {
    echo "<div style='color: green;'>✅ includes/database.php existe</div>";
} else {
    echo "<div style='color: red;'>❌ includes/database.php NO existe</div>";
    exit();
}

// 3. Intentar incluir el archivo
try {
    require_once 'includes/database.php';
    echo "<div style='color: green;'>✅ Archivo database.php incluido</div>";
} catch (Exception $e) {
    echo "<div style='color: red;'>❌ Error al incluir database.php: " . $e->getMessage() . "</div>";
    exit();
}

// 4. Verificar variables
echo "<div><strong>Host:</strong> " . htmlspecialchars($host) . "</div>";
echo "<div><strong>DB:</strong> " . htmlspecialchars($db) . "</div>";
echo "<div><strong>User:</strong> " . htmlspecialchars($user) . "</div>";
echo "<div><strong>Pass:</strong> " . (empty($pass) ? 'VACÍA' : 'CONFIGURADA') . "</div>";

// 5. Intentar conexión
try {
    $pdo = new PDO("mysql:host=$host;dbname=$db", $user, $pass);
    echo "<div style='color: green;'>✅ Conexión exitosa</div>";
} catch (PDOException $e) {
    echo "<div style='color: red;'>❌ Error de conexión: " . $e->getMessage() . "</div>";
}

?>
