<?php
require_once "controllers/usersController.php";

$mensaje = "";
$clase = "alert alert-success";
$visibilidad = "hidden";
$mostrarDatos = false;
$controlador = new UsersController();
$usuario = "";

if (isset($_REQUEST["evento"])) {
    $mostrarDatos = true;
    switch ($_REQUEST["evento"]) {
        case "todos":
            $users = $controlador->listar();
            $mostrarDatos = true;
            break;
            /*-------------------------------------------------------------------------------*/
        /*HE AÑADIDO LOS $_REQUEST DE TIPOBUSQUEDA Y BUSQUEDAPOR Y LOS HE AÑADIDO AL CONTROLADOR->BUSCAR*/ 
            /*-------------------------------------------------------------------------------*/
        case "filtrar":
            $usuario = ($_REQUEST["busqueda"]) ?? "";
            $tipoBusqueda = ($_REQUEST["tipoBusqueda"]);
            $busquedaPor = ($_REQUEST["busquedaPor"]);
            //es borrable Parametro con nombre
            $users = $controlador->buscar($usuario, $tipoBusqueda, $busquedaPor, comprobarSiEsBorrable: true);
            break;


/*
            //este borrar no hace nada
        case "borrar":
            $visibilidad = "visible";
            $mostrarDatos = true;
            $clase = "alert alert-success";
            //Mejorar y poner el nombre/usuario
            $mensaje = "El usuario con id: {$_REQUEST['id']} Borrado correctamente";
            if (isset($_REQUEST["error"])) {
                $clase = "alert alert-danger ";
                $mensaje = "ERROR!!! No se ha podido borrar el usuario con id: {$_REQUEST['id']}";
            }
            break;

            */
    }
} ?>




<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h3">Buscar Usuario</h1>
    </div>
    <div id="contenido">
        <div class="<?= $clase ?>" <?= $visibilidad ?> role="alert">
            <?= $mensaje ?>
        </div>
        <div>
        <form action="index.php?tabla=user&accion=buscar&evento=filtrar" method="POST">
            <div class="form-group">
                <!------------------------------------------------>
                <!--HE QUITADO EL LABEL Y HE AÑADIDO LOS SELECTS-->
                <!------------------------------------------------>
                <select name="busquedaPor" id="busquedaPor" class="form-control">
                    <option value="id">ID</option>
                    <option value="name">Nombre</option>
                    <option value="usuario">Usuario</option>
                    <option value="email">email</option>
                </select>
                <select name="tipoBusqueda" id="tipoBusqueda" class="form-control">
                    <option value="empiezaPor">Empieza Por</option>
                    <option value="acabaEn">Acaba en</option>
                    <option value="contiene">Contiene</option>
                    <option value="igualA">Igual a</option>
                </select>
                <input type="text" required class="form-control" id="busqueda" name="busqueda" value="<?= $usuario ?>" placeholder="Buscar por Usuario">
            </div>
            <button type="submit" class="btn btn-success" name="Filtrar"><i class="fas fa-search"></i> Buscar</button>
        </form>
        <!-- Este formulario es para ver todos los datos    -->
        <form action="index.php?tabla=user&accion=buscar&evento=todos" method="POST">
            <button type="submit" class="btn btn-info" name="Todos"><i class="fas fa-list"></i> Listar</button>
        </form>
        </div>
        <?php
        if ($mostrarDatos) { //tabla listar
        ?>
            <table class="table table-light table-hover">
                <thead class="table-dark">
                    <tr>
                        <th scope="col">ID</th>
                        <th scope="col">Usuario</th>
                        <th scope="col">Nombre</th>
                        <th scope="col">Email</th>
                        <th scope="col"></th>
                        <th scope="col"></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $user) :
                        $id = $user->id;
                    ?>
                        <tr>
                            <th scope="row"><?= $user->id ?></th>
                            <td><?= $user->usuario ?></td>
                            <td><?= $user->name ?></td>
                            <td><?= $user->email ?></td>
                            <td>
                            <?php
                            $disable="";$ruta="index.php?tabla=user&accion=borrar&id={$id}";
                            if (isset($user->esBorrable) && $user->esBorrable==false){
                            $disable="disabled"; $ruta="#";
                            }
                            ?>
                            <a class="btn btn-danger <?= $disable?>" href="<?=$ruta?>"><i class="fa fa-trash"></i> Borrar</a></td>
                        <td><a class="btn btn-success" href="index.php?tabla=user&accion=editar&id=<?=$id?>"><i class="fa fa-pencil"></i>Editar</a></td>
                        </tr>


                    <?php
                    endforeach;

                    ?>
                </tbody>
            </table>
        <?php
        }
        ?>
    </div>
</main>