<!doctype html>
<html lang="es">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Nueva Asignatura</title>
        <link href="../../../Libs/bootstrap-5.3.0/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
        <script src="../../../bootstrap-5.3.0/js/bootstrap.min.js" crossorigin="anonymous"></script>
        <script src="../../../Libs/jquery.min.js"></script>
        <script src="../../../Libs/ajax.js"></script>
    </head>
<body>
    <form action="../php/controlador_insertar.php" method="post">
        <div>
            <h2 class="text-primary">Nueva Asignatura</h2>
        </div>
        <div class="container">
            <div class="form-group row mb-3">
                <label class="col-2 col-form-label">Nombre</label>
                <div class="col-10">
                    <input type="text" class="form-control" name="txt_nombre" id="txt_nombre" maxlength="200" required placeholder="Nombre de la asignatura">
                </div>
            </div>
            <div class="form-group row mb-3">
                <label class="col-2 col-form-label">Observación</label>
                <div class="col-10">
                    <input type="text" class="form-control" name="txt_observacion" id="txt_observacion" maxlength="100" placeholder="Observación opcional">
                </div>
            </div>
      
            <div class="form-group row">
                <label class="col-12 text-center">
                    <button type="submit" class="btn btn-success">Guardar</button>
                    <button type="button" class="btn btn-secondary" onclick="location.href='crud.php'">Cerrar</button>
                </label>
            </div>

        </div>
    </form>
</body>
</html>