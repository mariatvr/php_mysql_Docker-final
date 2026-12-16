<?php
require_once "controllers/clientsController.php";

$mensaje = "";
$clase = "alert alert-success";
$visibilidad = "hidden";
$mostrarDatos = false;
$controlador = new ClientsController();
$client = "";

if (isset($_REQUEST["evento"])) {
    $mostrarDatos = true;
    switch ($_REQUEST["evento"]) {
        case "todos":
            $clients = $controlador->listar();
            $mostrarDatos = true;
            break;
            /*-------------------------------------------------------------------------------*/
        /*HE AÑADIDO LOS $_REQUEST DE TIPOBUSQUEDA Y BUSQUEDAPOR Y LOS HE AÑADIDO AL CONTROLADOR->BUSCAR*/ 
            /*-------------------------------------------------------------------------------*/
        case "filtrar":
            $client = ($_REQUEST["busqueda"]) ?? "";
            $tipoBusqueda = ($_REQUEST["tipoBusqueda"]);
            $busquedaPor = ($_REQUEST["busquedaPor"]);
            $clients = $controlador->buscar($client, $tipoBusqueda, $busquedaPor);
            break;


    }
} ?>




<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h3">Buscar Cliente</h1>
    </div>
    <div id="contenido">
        <div class="<?= $clase ?>" <?= $visibilidad ?> role="alert">
            <?= $mensaje ?>
        </div>
        <div>
        <form action="index.php?tabla=client&accion=buscar&evento=filtrar" method="POST">
            <div class="form-group">
                <!------------------------------------------------>
                <!--HE QUITADO EL LABEL Y HE AÑADIDO LOS SELECTS-->
                <!------------------------------------------------>
                <select name="busquedaPor" id="busquedaPor" class="form-control">
                    <option value="id">ID</option>
                    <option value="contact_name">Nombre</option>
                    <option value="idFiscal">IdFiscal</option>
                    <option value="contact_email">Email</option>
                </select>

                <select name="tipoBusqueda" id="tipoBusqueda" class="form-control">
                    <option value="empiezaPor">Empieza Por</option>
                    <option value="acabaEn">Acaba en</option>
                    <option value="contiene">Contiene</option>
                    <option value="igualA">Igual a</option>
                </select>
                <input type="text" required class="form-control" id="busqueda" name="busqueda"  value="<?= $client ?>" placeholder="Buscar por cliente">
            </div>
            <button type="submit" class="btn btn-success" name="Filtrar"><i class="fas fa-search"></i> Buscar</button>
        </form>
        <!-- Este formulario es para ver todos los datos    -->
        <form action="index.php?tabla=client&accion=buscar&evento=todos" method="POST">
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
                        <th scope="col">Cliente</th>
                        <th scope="col">IdFiscal</th>
                        <th scope="col">Email</th>
                        <th scope="col"></th>
                        <th scope="col"></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($clients as $client) :
                        $id = $client->id;
                    ?>
                        <tr>
                            <th scope="row"><?= $client->id ?></th>
                            <td><?= $client->contact_name ?></td>
                            <td><?= $client->idFiscal?></td>
                            <td><?= $client->contact_email ?></td>
                            <td><a class="btn btn-danger" href="index.php?tabla=client&accion=borrar&id=<?= $id ?>"><i class="fa fa-trash"></i> Borrar</a></td>
                            <td><a class="btn btn-success" href="index.php?tabla=client&accion=editar&id=<?= $id ?>"><i class="fas fa-pencil-alt"></i> Editar</a></td>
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