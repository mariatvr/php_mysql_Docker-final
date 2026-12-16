<?php
require_once "models/clientModel.php";

class ClientsController
{
    private $model;

    public function __construct()
    {
        $this->model = new ClientModel();
    }

    public function crear(array $arrayClient): void
    {
        $id = $this->model->insert($arrayClient); //crea nuevo modelo eutiliza el insert de usemodel
        ($id == null) ? header("location:index.php?tabla=client&accion=crear&error=true&id={$id}") : header("location:index.php?tabla=client&accion=ver&id=" . $id);
        exit();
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
        $cliente=$this->ver($id);
        $borrado = $this->model->delete($id);

        /**
         *+++++++++++++++++++++++COMPORBAR EL REDIRECCIONAMIENTO POR LOS EVENTOS QUE SE PASAN AL REQUEST+++++++++++++++++++++++++++++++
         */
        $redireccion = "location:index.php?accion=listar&tabla=client&evento=borrar&id={$id}&nombre={$cliente->contact_name}";

        if ($borrado == false)
            $redireccion .= "&error=true";
        header($redireccion);
        exit();
    }

    public function editar (int $id, array $arrayClient):void {
        $editadoCorrectamente=$this->model->edit ($id, $arrayClient);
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
    public function buscar (string $cliente, string $tipoBusqueda, string $busquedaPor):array {
        return $this->model->search ($cliente, $tipoBusqueda, $busquedaPor);
    }



}