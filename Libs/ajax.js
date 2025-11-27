function ajax_buscar_ciclos(vldato)
{
    var fd= new FormData();
    fd.append('valor', vldato);
    $.ajax({
        type: 'POST',
        url: '../php/buscar_ciclos.php',
        data:fd,
        cache:false,
        contentType:false,
        processData:false
    })
    .done(function(data){
        $("#tabla").html(data);
    })
    .fail(function ()
    {
        alert("Error al procesar la informacion");
    });
    return false;
}

function ajax_eli_ciclo(vldato) {
    $("#txt_codigo").val(vldato);
    
    var fd = new FormData();
    fd.append('codigo', vldato);
    $.ajax({
        type: 'POST',
        url: '../php/cargardatos.php',
        data: fd,
        cache: false,
        contentType: false,
        processData: false
    })
        .done(function (data) {
            var datos = JSON.parse(data);
            
            $("#txt_nombre_eli").text(datos.v_nombre); 
            $("#txt_observ_eli").text(datos.v_observ);

            })
        .fail(function () {
            alert("error al procesar la informacion");
        });
    return false;
}

/* ASIGNATURAS*/ 

function ajax_buscar_asignaturas(vldato) {
    var fd = new FormData();
    fd.append('valor', vldato); 

    $.ajax({
        type: 'POST',
        url: '../php/buscar_asignaturas.php', 
        data: fd,
        cache: false,
        contentType: false,
        processData: false
    })
    .done(function (data) {
        $("#tabla").html(data); 
    })
    .fail(function () {
        alert("Error al procesar la información de asignaturas");
    });
    return false;
}

function ajax_eli_asignatura(vldato) {
    $("#txt_codigo").val(vldato);

    var fd = new FormData();
    fd.append('codigo', vldato); 

    $.ajax({
        type: 'POST',
        url: '../php/cargardatos.php', 
        data: fd,
        cache: false,
        contentType: false,
        processData: false
    })
    .done(function (data) {
    var datos = JSON.parse(data);
    
    $("#txt_codigo").val(vldato); 

    $("#nombre_mostrar").text(datos.v_nombre);
    $("#observ_mostrar").text(datos.v_observ);

})
.fail(function () {
    alert("Error al procesar la información para eliminar");
});
}


/* PERSONAL --- */ 

function ajax_buscar_personal(vldato) {
    var fd = new FormData();
    fd.append('valor', vldato); 

    $.ajax({
        type: 'POST',
        url: '../php/buscar_personal.php', 
        data: fd,
        cache: false,
        contentType: false,
        processData: false
    })
    .done(function (data) {
        $("#tabla").html(data); 
    })
    .fail(function () {
        alert("Error al procesar la información de personal");
    });
    return false;
}

function ajax_eli_personal(vldato) {
    $("#txt_codigo").val(vldato); 

    var fd = new FormData();
    fd.append('codigo', vldato); 

    $.ajax({
        type: 'POST',
        url: '../php/cargardatos.php', 
        data: fd,
        cache: false,
        contentType: false,
        processData: false
    })
    .done(function (data) {
        var datos = JSON.parse(data);
        
        $("#txt_codigo").val(vldato); 

        $("#txt_apenom_eli").text(datos.v_apenom);
        $("#txt_cedula_eli").text(datos.v_cedula);
    })
    .fail(function () {
        alert("Error al procesar la información para eliminar personal");
    });
    return false;
}


/* --- ALUMNOS --- */ 

function ajax_buscar_alumnos(vldato) {
    var fd = new FormData();
    fd.append('valor', vldato); 

    $.ajax({
        type: 'POST',
        url: '../php/buscar_alumnos.php', 
        data: fd,
        cache: false,
        contentType: false,
        processData: false
    })
    .done(function (data) {
        $("#tabla").html(data); 
    })
    .fail(function () {
        alert("Error al procesar la información de alumnos");
    });
    return false;
}

function ajax_eli_alumno(vldato) {
    $("#txt_codigo").val(vldato); 

    var fd = new FormData();
    fd.append('codigo', vldato); 

    $.ajax({
        type: 'POST',
        url: '../php/cargardatos.php', 
        data: fd,
        cache: false,
        contentType: false,
        processData: false
    })
    .done(function (data) {
        var datos = JSON.parse(data);
        
        $("#txt_codigo").val(vldato); 

        $("#txt_nombres_eli").text(datos.v_nombres);
        $("#txt_codcur_eli").text(datos.v_codcur); 
    })
    .fail(function () {
        alert("Error al procesar la información para eliminar alumno");
    });
    return false;
}