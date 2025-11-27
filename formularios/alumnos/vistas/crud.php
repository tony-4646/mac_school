<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>GESTIÓN DE ALUMNOS</title>

    <link href="../../../Libs/bootstrap-5.3.0/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
    <script src="../../../Libs/bootstrap-5.3.0/js/bootstrap.min.js" crossorigin="anonymous"></script>
    <script src="../../../Libs/jquery.min.js"></script>
    <script src="../../../Libs/ajax.js"></script>
</head>

<body onload="ajax_buscar_alumnos('');">
    <div class="alert alert-light">
        <h2 class="text-primary">Gestión de Alumnos</h2>
        <button type="button" class="btn btn-success" onclick="abrirModalFormulario()">Nuevo Alumno</button>
        <button type="button" class="btn btn-secondary" onclick="location.href='../../admin.php'">←
            Volver al Panel Principal</button>
    </div>

    <div class="container alert alert-info col-5">
        <h3>Buscar</h3>
        <div class="row">
            <input type="text" class="form-control col-4" id="txt_buscar" name="txt_buscar"
                placeholder="Buscar por Nombre..." onkeyup="ajax_buscar_alumnos(this.value);">
        </div>
    </div>

    <table name="tabla" class="table table-bordered table-striped">
        <thead class='bg-primary text-light text-center'>
            <tr>
                <th>#</th>
                <th>MATRÍCULA</th>
                <th>NOMBRES</th>
                <th>CURSO (CÓD)</th>
                <th>Editar</th>
                <th>Eliminar</th>
            </tr>
        </thead>
        <tbody id="tabla">
        </tbody>
    </table>

    <div class="modal fade" id="modalFormulario" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
        aria-labelledby="modalFormularioLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header alert alert-info text-primary">
                    <h5 class="modal-title" id="modalFormularioLabel">Nuevo Alumno</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="contenidoModal">
                    <div class="text-center">Cargando formulario...</div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function abrirModalFormulario() {
            $("#contenidoModal").load("ingresar.php", function () {
                var myModal = new bootstrap.Modal(document.getElementById('modalFormulario'));
                myModal.show();
            });
        }
    </script>

    <div class="modal fade" id="eliminar" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
        aria-labelledby="eliminarLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form action="../php/eliminar.php" method="post">
                    <div class="modal-header bg-danger text-light">
                        <h5 class="modal-title" id="eliminarLabel">Confirmar Eliminación</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" name="txt_codigo" id="txt_codigo">

                        <p>¿Está seguro de que desea eliminar al siguiente alumno?</p>
                        <div class="alert alert-warning">
                            <p>Alumno: <strong id="txt_nombres_eli"></strong></p>
                            <p>Cod. Curso: <strong id="txt_codcur_eli"></strong></p>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-danger">Sí, Eliminar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>

</html>