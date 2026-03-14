<?php
/**
 * Script de prueba para verificar la conexión a base de datos
 * Usar solo para diagnóstico, eliminar después de verificar
 */

// Incluir configuración
require_once 'includes/database.php';

echo "<h1>Prueba de Conexión - Biblioteca TECBA</h1>";

try {
    // Probar conexión
    $stmt = $pdo->query("SELECT 1");
    echo "<div style='color: green; font-weight: bold;'>✅ Conexión a base de datos exitosa</div>";
    
    // Mostrar información de la BD
    $stmt = $pdo->query("SELECT DATABASE() as db_name, VERSION() as mysql_version");
    $info = $stmt->fetch();
    echo "<div><strong>Base de datos:</strong> " . htmlspecialchars($info['db_name']) . "</div>";
    echo "<div><strong>MySQL versión:</strong> " . htmlspecialchars($info['mysql_version']) . "</div>";
    
    // Verificar tablas principales
    $stmt = $pdo->query("SHOW TABLES");
    $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
    echo "<div><strong>Tablas encontradas:</strong> " . count($tables) . "</div>";
    
    // Tablas esperadas
    $expected_tables = ['usuarios', 'libros', 'categorias', 'favoritos', 'solicitudes_libros'];
    $missing_tables = array_diff($expected_tables, $tables);
    
    if (!empty($missing_tables)) {
        echo "<div style='color: orange;'><strong>⚠️ Tablas faltantes:</strong> " . implode(', ', $missing_tables) . "</div>";
    } else {
        echo "<div style='color: green;'><strong>✅ Todas las tablas principales existen</strong></div>";
    }
    
    // Verificar configuración de PHP
    echo "<h2>Configuración de PHP</h2>";
    echo "<div><strong>Versión PHP:</strong> " . PHP_VERSION . "</div>";
    echo "<div><strong>Memoria límite:</strong> " . ini_get('memory_limit') . "</div>";
    echo "<div><strong>Upload máximo:</strong> " . ini_get('upload_max_filesize') . "</div>";
    echo "<div><strong>Max execution time:</strong> " . ini_get('max_execution_time') . "s</div>";
    
    // Extensiones necesarias
    $required_extensions = ['pdo', 'pdo_mysql', 'gd', 'curl', 'mbstring'];
    echo "<h2>Extensiones PHP</h2>";
    
    foreach ($required_extensions as $ext) {
        if (extension_loaded($ext)) {
            echo "<div style='color: green;'>✅ $ext - Activada</div>";
        } else {
            echo "<div style='color: red;'>❌ $ext - No encontrada</div>";
        }
    }
    
} catch (PDOException $e) {
    echo "<div style='color: red; font-weight: bold;'>❌ Error de conexión: " . htmlspecialchars($e->getMessage()) . "</div>";
    echo "<div><strong>Verifica:</strong></div>";
    echo "<ul>";
    echo "<li>Las credenciales en includes/database.php</li>";
    echo "<li>Que la base de datos 'bibliot3_biblioteca_nueva' existe</li>";
    echo "<li>Que el usuario tiene permisos</li>";
    echo "</ul>";
}

echo "<hr>";
echo "<div><strong>⚠️ IMPORTANTE:</strong> Elimina este archivo después de verificar la conexión</div>";
?>
