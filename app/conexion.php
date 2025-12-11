<?php
// Conexión a la base de datos PostgreSQL
class Conexion {
    private $host = "postgresql-migamvz.alwaysdata.net";
    private $dbname = "migamvz_sistema_bibliotecario";
    private $username = "migamvz";
    private $password = "CanonG120913?";
    
    public function conectar() {
        try {
            // Verificar si la extensión está instalada
            if (!extension_loaded('pdo_pgsql')) {
                die("Error: La extensión pdo_pgsql no está instalada en PHP");
            }
            
            // Crear conexión PDO
            $dsn = "pgsql:host={$this->host};dbname={$this->dbname}";
            $conn = new PDO($dsn, $this->username, $this->password);
            
            // Configurar para que muestre errores
            $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            
            return $conn;
            
        } catch (PDOException $e) {
            die("Error de conexión a la base de datos: " . $e->getMessage());
        }
    }
}

// Probar la conexión
try {
    $conexion = new Conexion();
    $conn = $conexion->conectar();
    // Si llegamos aquí, la conexión funciona
} catch (Exception $e) {
    die("Error al conectar: " . $e->getMessage());
}
?>