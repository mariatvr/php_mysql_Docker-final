<?php
require_once('config/db.php');

class UserModel
{
    private $conexion;

    public function __construct()
    {
        $this->conexion = db::conexion();
    }

    public function insert(array $user): ?int //devuelve entero o null
    {
        $sql = "INSERT INTO users(usuario, password, name, email)  VALUES (:usuario, :password, :name, :email);";

        try {
            $sentencia = $this->conexion->prepare($sql);
            $arrayDatos = [
                ':usuario'=>$user["usuario"],
                ':password'=>$user["password"],
                ':name'=>$user["name"],
                ':email'=>$user["email"],
            ];
            $resultado = $sentencia->execute($arrayDatos);

            /*Pasar en el mismo orden de los ? execute devuelve un booleano. 
            True en caso de que todo vaya bien, falso en caso contrario.*/
            //Así podriamos evaluar
            return ($resultado == true) ? $this->conexion->lastInsertId() : null;
        } catch (Exception $e) {
            echo 'Excepción capturada: ', $e->getMessage(), "<br>";
            return null;
        }




    }

    public function read(int $id): ?stdClass
    {

        try {
            
            $sentencia = $this->conexion->prepare("SELECT * FROM users WHERE id=:id");
        $arrayDatos = [":id" => $id];
        $resultado = $sentencia->execute($arrayDatos);
        // ojo devuelve true si la consulta se ejecuta correctamente
        // eso no quiere decir que hayan resultados
        if (!$resultado)
            return null;
        //como sólo va a devolver un resultado uso fetch
        // DE Paso probamos el FETCH_OBJ
        $user = $sentencia->fetch(PDO::FETCH_OBJ); //Objeto
        //fetch duevelve el objeto stardar o false si no hay persona
        return ($user == false) ? null : $user;
        } catch (Exception $e) {
            echo 'Excepción capturada: ', $e->getMessage(), "<br>";
            return null;
        
        }
        
    }



    public function readAll():array{
        try {

            $sentencia = $this->conexion->prepare("SELECT * FROM users;");
            $sentencia->execute();

            $usuarios= $sentencia->fetchAll(PDO::FETCH_OBJ); //cambiado a read all;
            return $usuarios;
            


        } catch (Exception $e) {
            echo 'Excepción capturada: ', $e->getMessage(), "<br>";
            return [];
        }

    }
    public function delete(int $id): bool
    {
        $sql = "DELETE FROM users WHERE id =:id";
        try {
            $sentencia = $this->conexion->prepare($sql);
            //devuelve true si se borra correctamente
            //false si falla el borrado
            $resultado = $sentencia->execute([":id" => $id]);
            return ($sentencia->rowCount() <= 0) ? false : true;
        } catch (Exception $e) {
            echo 'Excepción capturada: ', $e->getMessage(), "<br>";
            return false;
        }
    }


    public function edit(int $idAntiguo, array $arrayUsuario): bool
    {
        try {
            $sql = "UPDATE users SET name = :name, email=:email, ";
            $sql .= "usuario = :usuario, password= :password ";
            $sql .= " WHERE id = :id;";
            $arrayDatos = [
                ":id" => $idAntiguo,
                ":usuario" => $arrayUsuario["usuario"],
                ":password" => $arrayUsuario["password"],
                ":name" => $arrayUsuario["name"],
                ":email" => $arrayUsuario["email"],
            ];
            $sentencia = $this->conexion->prepare($sql);
            return $sentencia->execute($arrayDatos);
        } catch (Exception $e) {
            echo 'Excepción capturada: ', $e->getMessage(), "<br>";
            return false;
        }
    }

    public function search(string $usuario, string $tipoBusqueda, string $busquedaPor): array
    {
         /*-----------------------------------------------------*/
         /*HE CAMBIADO TODO CON LOS SWITCH Y UN POCO EL CODIGO EN CUANTO A LAS CONSULTAS*/
         /*-----------------------------------------------------*/
        try {

            switch ($tipoBusqueda) {
                case "empiezaPor":
                    $sentencia = $this->conexion->prepare("SELECT * FROM users WHERE $busquedaPor LIKE :usuario");
                    //ojo el si ponemos % siempre en comillas dobles "
                    $arrayDatos = [":usuario" => "$usuario%"];
                    $resultado = $sentencia->execute($arrayDatos);
                    if (!$resultado)
                        return [];
                    $users = $sentencia->fetchAll(PDO::FETCH_OBJ);
                    return $users;
                    
                case "acabaEn":
                    $sentencia = $this->conexion->prepare("SELECT * FROM users WHERE $busquedaPor LIKE :usuario");
                    //ojo el si ponemos % siempre en comillas dobles "
                    $arrayDatos = [":usuario" => "%$usuario"];
                    $resultado = $sentencia->execute($arrayDatos);
                    if (!$resultado)
                        return [];
                    $users = $sentencia->fetchAll(PDO::FETCH_OBJ);
                    return $users;
                    
                case "contiene":
                    $sentencia = $this->conexion->prepare("SELECT * FROM users WHERE $busquedaPor LIKE :usuario");
                    //ojo el si ponemos % siempre en comillas dobles "
                    $arrayDatos = [":usuario" => "%$usuario%"];
                    $resultado = $sentencia->execute($arrayDatos);
                    if (!$resultado)
                        return [];
                    $users = $sentencia->fetchAll(PDO::FETCH_OBJ);
                    return $users;
                    
                case "igualA":
                    $sentencia = $this->conexion->prepare("SELECT * FROM users WHERE $busquedaPor = :usuario");
                    //ojo el si ponemos % siempre en comillas dobles "
                    $arrayDatos = [":usuario" => $usuario];
                    $resultado = $sentencia->execute($arrayDatos);
                    if (!$resultado)
                        return [];
                    $users = $sentencia->fetchAll(PDO::FETCH_OBJ);
                    return $users;
                    
            }

        } catch (Exception $e) {
            echo 'Excepción capturada: ', $e->getMessage(), "<br>";
        }

    }

    public function login(string $usuario,string $password): ?stdClass
{
    $sentencia = $this->conexion->prepare("SELECT * FROM users WHERE usuario=:usuario and password=:contra");
    $arrayDatos = [
        ":usuario" => $usuario,
        ":contra"=>$password
    ];
    $resultado = $sentencia->execute($arrayDatos);
    if (!$resultado) return null;
    $user = $sentencia->fetch(PDO::FETCH_OBJ);
    //fetch devuelve el objeto stardar o false si no hay persona
    return ($user == false) ? null : $user;
}


    public function exists(string $campo, string $valor):bool{
   $sentencia = $this->conexion->prepare("SELECT * FROM users WHERE $campo=:valor");
   $arrayDatos = [":valor" => $valor];
   $resultado = $sentencia->execute($arrayDatos);
   return (!$resultado || $sentencia->rowCount()<=0)?false:true;
   }

}
