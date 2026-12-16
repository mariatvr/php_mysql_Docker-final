<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
  <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h3">Añadir Cliente</h1>
  </div>
  <div id="contenido">
  <?php
  $cadena=(isset($_REQUEST["error"]))?"Error, ha fallado la inserción":"";
  $visibilidad=(isset($_REQUEST["error"]))?"visible":"invisible";
  ?>
<div class="alert alert-danger <?=$visibilidad?>" ><?=$cadena?></div>
    <form action="index.php?tabla=client&accion=guardar&evento=crear" method="POST">
      <div class="form-group">
        <label for="contact_name">Cliente</label>
        <input type="text" required class="form-control" id="contact_name" name="contact_name" aria-describedby="contact_name" placeholder="Introduce cliente">
        <small id="contact_name" class="form-text text-muted">Compartir tu cliente lo hace menos seguro.</small>
      </div>
      <div class="form-group">
        <label for="idFiscal">ID Fiscal</label>
        <input type="idFiscal" required class="form-control" id="idFiscal" name="idFiscal" placeholder="idFiscal">
      </div>
      <div class="form-group">
        <label for="idFiscal">Email</label>
        <input type="contact_email" required class="form-control" id="contact_email" name="contact_email" placeholder="Email de Cantacto">
      </div>
      <div class="form-group">
        <label for="contact_phone_number">Teléfono</label>
        <input type="text" class="form-control" id="contact_phone_number" name="contact_phone_number" placeholder="Introduce el teléfono">
      </div>
      <div class="form-group">
        <label for="company_name">Nombre Compañía</label>
        <input type="text" class="form-control" id="company_name" name="company_name" placeholder="Introduce el nombre de tu compañía">
      </div>
      <div class="form-group">
        <label for="company_address">Dirección Compañía</label>
        <input type="text" class="form-control" id="company_address" name="company_address" placeholder="Introduce la dirección de tu compañía">
      </div>
      <div class="form-group">
        <label for="company_phone_number">Teléfono Compañía</label>
        <input type="text" class="form-control" id="company_phone_number" name="company_phone_number" placeholder="Introduce el teléfono de tu compañía">
      </div>
      <button type="submit" class="btn btn-primary">Guardar</button>
      <a class="btn btn-danger" href="index.php">Cancelar</a>
    </form>
  </div>
</main>
