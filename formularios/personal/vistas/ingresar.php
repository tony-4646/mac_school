<form action="../php/controlador_insertar.php" method="post">
    <div>
        <h2 class="text-primary text-center">Nuevo Personal</h2>
    </div>
    <div class="container">
        
        <div class="mb-3 row">
            <label for="txt_apenom" class="col-sm-4 col-form-label text-end"><b>Apellidos y Nombres:</b></label>
            <div class="col-sm-8">
                <input type="text" class="form-control" name="txt_apenom" id="txt_apenom" 
                       maxlength="80" required placeholder="Ej: Perez Juan">
            </div>
        </div>

        <div class="mb-3 row">
            <label for="txt_cedula" class="col-sm-4 col-form-label text-end"><b>Cédula:</b></label>
            <div class="col-sm-8">
                <input type="number" class="form-control" name="txt_cedula" id="txt_cedula" 
                       maxlength="10" required placeholder="Ej: 1712345678">
            </div>
        </div>
  
        <div class="mb-3 row mt-4">
            <div class="col-12 text-center">
                <button type="submit" class="btn btn-success">Guardar</button>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
            </div>
        </div>

    </div>
</form>