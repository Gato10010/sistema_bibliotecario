<?php 
    //conexion a la BD
    class Conexion{
    private $host="db";
    private $dbname="sistema_bibliotecario";
    private $username="admin";
    private $password="admin123";

    public function conectar(){
        try{
            //verificar si la extension esta instalada
            if(!extension_loaded('pdo.psql')){
                die("Error: la extension no esta instalada");
            }

            //crear la conexion
            $dsn = "pgsql:host={$this->host};dbname={$this->dbname}";
            $conn = new PDO($dsn, $this->username,$this->password);

            //configurar para que muestre errores
            $conn->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
            return $conn;
        } catch (PDOException $e){
            die("Error de conexion a la BD: " .$e->getMessage());
        }
    }
}

    //probar conexion
    try{
        $conexion = new $Conexion();
        $conn = $conexion->conectar();
    }catch(Exception $e){
        die("Error al conectar: " . $e->getMessage());
    }
?>