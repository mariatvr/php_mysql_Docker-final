<?php
require_once "controllers/projectsController.php";
require_once "models/userModel.php";
require_once "assets/php/funciones.php";

class UsersController
{
    private $model;

    public function __construct()
    {
        $this->model = new UserModel();
    }

    public function crear(array $arrayUser): void
    {
       $error = false;
        $errores = [];
//vaciamos los posibles errores
        $_SESSION["errores"] = [];
        $_SESSION["datos"] = [];


        // ERRORES DE TIPO
        if (!is_valid_email($arrayUser["email"])) {
            $error = true;
           $errores["email"][] = "El email tiene un formato incorrecto";
        }
        
        //campos NO VACIOS
        $arrayNoNulos = ["email", "password", "usuario"];
        $nulos = HayNulos($arrayNoNulos, $arrayUser);
        if (count($nulos) > 0) {
            $error = true;
            for ($i = 0; $i < count($nulos); $i++) {
                $errores[$nulos[$i]][] = "El campo {$nulos[$i]} es nulo";
            }
        }

        //ERROR DE PATRÓN
        $arrayUser["usuario"]= trim($arrayUser["usuario"]);
        if (preg_match("[A-Za-z0-9]+$", $arrayUser["usuario"])==false) {
            $error = true;
            $errores["usuario"][] = "El usuario solo puede contener letras y números";
        }

        //CAMPOS UNICOS
        $arrayUnicos = ["email", "usuario"];


        foreach ($arrayUnicos as $CampoUnico) {
            if ($this->model->exists($CampoUnico, $arrayUser[$CampoUnico])) {
                $errores[$CampoUnico][] = "El {$arrayUser[$CampoUnico]} de {$CampoUnico} ya existe";
                $error = true;
            }
        }
        $id = null;
        if (!$error) $id = $this->model->insert($arrayUser);


        if ($id == null) {
            $_SESSION["errores"] = $errores;
            $_SESSION["datos"] = $arrayUser;
            header("location:index.php?accion=crear&tabla=user&error=true&id={$id}");
                exit ();
        } else {
            unset($_SESSION["errores"]);
            unset($_SESSION["datos"]);
            header("location:index.php?accion=ver&tabla=user&id=" . $id);
            exit ();
        }
    }


    public function ver(int $id): ?stdClass
    {
        return $this->model->read($id);
    }

    public function listar()
    {
        return $this->model->readAll();
    }

    public function borrar(int $id): void
    {
        $usuario=$this->ver($id);
        $borrado = $this->model->delete($id);

        $redireccion = "location:index.php?accion=listar&tabla=user&evento=borrar&id={$id}&nombre={$usuario->name}&usuario={$usuario->usuario}";

        if ($borrado == false)
            $redireccion .= "&error=true";
        header($redireccion);
        exit();
    }

    public function editar (int $id, array $arrayUser):void {
        $editadoCorrectamente=$this->model->edit ($id, $arrayUser);
        //lo separo para que se lea mejor en el word
        $redireccion="location:index.php?tabla=client&accion=editar";
        $redireccion.="&evento=modificar&id={$id}";
        $redireccion.=($editadoCorrectamente==false)?"&error=true":"";
        //vuelvo a la pagina donde estaba
        header ($redireccion);
        exit();
    }

    /*-----------------------------------------------------*/
    /*HE AÑADIDO LOS PARAMETRO TIPOBUSQUEDA Y BUSQUEDAPOR A LA FUNCION CONTROLADOR->BUSCAR Y AL MODELO->SEARCH*/
    /*-----------------------------------------------------*/
        public function buscar(string $campo = "usuario", string $metodo = "contiene", string $texto = "", bool  $comprobarSiEsBorrable = false): array
    {
        $users = $this->model->search($campo, $metodo, $texto);


        if ($comprobarSiEsBorrable) {
            foreach ($users as $user) {
                $user->esBorrable = $this->esBorrable($user);
            }
        }
        return $users;
    }


    private function esBorrable(stdClass $user): bool
    {
        $projectController = new ProjectsController();
        $borrable = true;
        // si ese usuario está en algún proyecto, No se puede borrar.
        if (count($projectController->buscar("user_id", "igual", $user->id)) > 0)
            $borrable = false;


        return $borrable;
    }




}