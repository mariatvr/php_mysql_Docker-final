<?php
require_once('config/db.php');

class ClientsModel
{
    private $conexion;

    public function __construct()
    {
        $this->conexion = db::conexion();
    }

    //la ? significa qeu devuelve entero o null
    public function insert(array $client): ?int //devuelve entero o null
    {
        try{
        $sql = "INSERT INTO clients(idFiscal, contact_name, contact_email, contact_phone_number, company_name, company_address, company_phone_number)  VALUES (:idFiscal, :contact_name, :contact_email, :contact_phone_number, :company_name, :company_address, :company_phone_number);";
        //el prepare prepara la plantilla
        //el query es como el prepare pero no es tan seguro como el prepare, y query ejecuta y le da igual todo
        $sentencia = $this->conexion->prepare($sql);
        //mete los datos en la plantilla
        $arrayDatos = [
            ":idFiscal" => $client["idFiscal"],
            ":contact_name" => $client["contact_name"],
            ":contact_email" => $client["contact_email"],
            ":contact_phone_number" => $client["contact_phone_number"],
            ":company_name" => $client["company_name"],
            ":company_address" => $client["company_address"],
            ":company_phone_number" => $client["company_phone_number"]
        ];
        //junta los datos en una sentencia
        $resultado = $sentencia->execute($arrayDatos);

        /*Pasar en el mismo orden de los ? execute devuelve un booleano. 
        True en caso de que todo vaya bien, falso en caso contrario.*/
        //Así podriamos evaluar
        return ($resultado == true) ? $this->conexion->lastInsertId() : null;
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "<br>";
            return false;
        }
    }
    public function read(int $id): ?stdClass
    {
        $sentencia = $this->conexion->prepare("SELECT * FROM clients WHERE id=:id");
        $arrayDatos = [":id" => $id];
        $resultado = $sentencia->execute($arrayDatos);
        // ojo devuelve true si la consulta se ejecuta correctamente
        // eso no quiere decir que hayan resultados
        if (!$resultado) return null;
        //como sólo va a devolver un resultado uso fetch
        // DE Paso probamos el FETCH_OBJ
        //el fetch devuelve la consulta
        $client = $sentencia->fetch(PDO::FETCH_OBJ);
        //fetch duevelve el objeto stardar o false si no hay persona
        return ($client == false) ? null : $client;
    }

    public function readAll():array 
{
    $sentencia = $this->conexion->query("SELECT * FROM clients;");
//usamos método query
    $clients = $sentencia->fetchAll(PDO::FETCH_OBJ); 
    return $clients;
 }

public function delete (int $id):bool
{
    $sql="DELETE FROM clients WHERE id =:id";
    try {
        $sentencia = $this->conexion->prepare($sql);
        //devuelve true si se borra correctamente
        //false si falla el borrado
        $datos=[":id"=>$id];
        //es lo mismo
       // $resultado= $sentencia->execute([":id" => $id]);
        $resultado= $sentencia->execute($datos);
        return ($sentencia->rowCount ()<=0)?false:true;
    }  catch (Exception $e) {
        echo 'Excepción capturada: ',  $e->getMessage(), "<bR>";
        return false;
    }
}

public function edit (int $idAntiguo, array $arrayClient):bool{
    try {
            $sql="UPDATE clients SET idFiscal = :idFiscal, contact_name = :contact_name, contact_email = :contact_email, contact_phone_number = :contact_phone_number, company_name = :company_name, company_address = :company_address, company_phone_number = :company_phone_number ";
            $sql.= " WHERE id = :id;";
            $arrayDatos=[
                    ":id"=>$idAntiguo,
                    ":idFiscal"=>$arrayClient["idFiscal"],
                    ":contact_name"=>$arrayClient["contact_name"],
                    ":contact_email"=>$arrayClient["contact_email"],
                    ":contact_phone_number"=>$arrayClient["contact_phone_number"],
                    ":company_name"=>$arrayClient["company_name"],
                    ":company_address"=>$arrayClient["company_address"],
                    ":company_phone_number"=>$arrayClient["company_phone_number"],
                    ];
            $sentencia = $this->conexion->prepare($sql);
            return $sentencia->execute($arrayDatos); 
    } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "<bR>";
            return false;
            }
}

public function search (string $texto, string $campo, string $modo):array{
    $sentencia = $this->conexion->prepare("SELECT * FROM clients WHERE $campo LIKE :busqueda");
    //ojo el si ponemos % siempre en comillas dobles "
    
    switch ($modo) {
        case "empieza":
            $arrayDatos = "$texto%";
            break;
        case "acaba":
            $arrayDatos = "%$texto";
            break;
        case "contiene":
            $arrayDatos = "%$texto%";
            break;
        case "igual":
            $arrayDatos = $texto;
            break;
        default:
            $arrayDatos = "%$texto%";
            break;
    }

    $resultado = $sentencia->execute([":busqueda" => $arrayDatos]);
    if (!$resultado) return [];
    $clients = $sentencia->fetchAll(PDO::FETCH_OBJ);
    return $clients; 
    }
}