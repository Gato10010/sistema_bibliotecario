<?php
// app/test.php
echo "<h1>🔧 Prueba de Conexión AlwaysData</h1>";

// 1. Probar PHP
echo "<p>✅ PHP funciona: v" . phpversion() . "</p>";

// 2. Probar PostgreSQL
try {
    require_once 'conexion.php';
    $conexion = new Conexion();
    $conn = $conexion->conectar();
    
    // Probar consulta simple
    $result = $conn->query("SELECT COUNT(*) as total FROM libro");
    $data = $result->fetch(PDO::FETCH_ASSOC);
    
    echo "<p style='color:green;'>✅ PostgreSQL CONECTADO</p>";
    echo "<p>Libros en BD: " . $data['total'] . "</p>";
    
} catch (Exception $e) {
    echo "<p style='color:red;'>❌ Error: " . $e->getMessage() . "</p>";
}

// 3. Mostrar información del servidor
echo "<hr>";
echo "<h3>Información del servidor:</h3>";
echo "<pre>";
echo "Host BD: postgresql-stgonzalezt.alwaysdata.net\n";
echo "Base de datos: stgonzalezt_sistema_bibliotecario\n";
echo "Usuario: stgonzalezt";
echo "</pre>";
?>