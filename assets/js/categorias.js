/**
 * Archivo:     assets/js/categorias.js
 * Descripción: CRUD de categorías con AJAX (jQuery). Se enlaza desde footer.php.
 * Requiere:    jQuery y Bootstrap cargados antes (los pone footer.php).
 */
$(function () {
    var $app = $('#categoriasApp');
    var urls = {
        listar:   $app.data('urlListar'),
        guardar:  $app.data('urlGuardar'),
        eliminar: $app.data('urlEliminar'),
        login:    $app.data('urlLogin')
    };
    var token = $app.data('token');
    var categorias = [];

    var modalCategoria = new bootstrap.Modal($('#modalCategoria')[0]);
    var modalEliminar  = new bootstrap.Modal($('#modalEliminar')[0]);

    /** Muestra un mensaje arriba de la tabla y lo oculta a los 4 segundos. */
    function mostrarMensaje(tipo, texto) {
        var permitidos = ['success', 'danger', 'warning', 'info'];
        if (permitidos.indexOf(tipo) === -1) { tipo = 'info'; }
        var $a = $('<div class="alert" role="alert"></div>').addClass('alert-' + tipo).text(texto);
        $('#mensajes').empty().append($a);
        setTimeout(function () { $a.fadeOut(400, function () { $a.remove(); }); }, 4000);
    }

    /** Lee el mensaje de error de una respuesta AJAX fallida. Si la sesión expiró, va al login. */
    function errorDe(xhr) {
        if (xhr.status === 401) { window.location = urls.login; return ''; }
        return (xhr.responseJSON && xhr.responseJSON.mensaje) || 'No se pudo completar la operación';
    }

    /** Dibuja la tabla con la lista recibida del servidor. */
    function render(lista) {
        categorias = lista;
        var $tb = $('#tablaCategorias tbody').empty();
        if (!lista.length) {
            $tb.append('<tr><td colspan="4" class="text-center text-muted py-4">No hay categorías registradas</td></tr>');
            return;
        }
        $.each(lista, function (_, c) {
            var $tr = $('<tr></tr>');
            $('<td class="fw-semibold"></td>').text(c.nombre).appendTo($tr);
            $('<td class="text-muted"></td>').text(c.descripcion || '').appendTo($tr);
            $('<td class="text-center"></td>').text(c.total_tareas).appendTo($tr);
            var $acc = $('<td class="text-end"></td>').appendTo($tr);
            $('<button type="button" class="btn btn-light btn-sm btn-editar me-1">Editar</button>')
                .attr('data-id', c.id_categoria).appendTo($acc);
            if (c.nombre !== 'General') {
                $('<button type="button" class="btn btn-outline-danger btn-sm btn-eliminar">Eliminar</button>')
                    .attr('data-id', c.id_categoria).appendTo($acc);
            }
            $tb.append($tr);
        });
    }

    function buscar(id) {
        return categorias.filter(function (c) { return String(c.id_categoria) === String(id); })[0];
    }

    /** Carga la lista inicial (GET, AJAX). */
    function cargar() {
        $.getJSON(urls.listar)
            .done(function (r) { render(r.categorias); })
            .fail(function (xhr) {
                $('#tablaCategorias tbody').html('<tr><td colspan="4" class="text-center text-danger py-4">No se pudieron cargar las categorías</td></tr>');
                var m = errorDe(xhr); if (m) { mostrarMensaje('danger', m); }
            });
    }

    // ---------- Crear ----------
    $('#btnNueva').on('click', function () {
        $('#tituloCategoria').text('Nueva categoría');
        $('#catId').val(0);
        $('#catNombre').val('').removeClass('is-invalid');
        $('#catDescripcion').val('');
        $('#errorCategoria').addClass('d-none');
        modalCategoria.show();
    });

    // ---------- Editar ----------
    $('#tablaCategorias').on('click', '.btn-editar', function () {
        var c = buscar($(this).data('id'));
        if (!c) { return; }
        $('#tituloCategoria').text('Editar categoría');
        $('#catId').val(c.id_categoria);
        $('#catNombre').val(c.nombre).removeClass('is-invalid');
        $('#catDescripcion').val(c.descripcion || '');
        $('#errorCategoria').addClass('d-none');
        modalCategoria.show();
    });

    // ---------- Guardar (crear o editar) ----------
    $('#formCategoria').on('submit', function (e) {
        e.preventDefault();
        var nombre = $.trim($('#catNombre').val());
        if (nombre === '' || nombre.length > 60) {
            $('#catNombre').addClass('is-invalid');
            return;
        }
        $('#catNombre').removeClass('is-invalid');
        $('#btnGuardar').prop('disabled', true);

        $.ajax({
            url: urls.guardar,
            method: 'POST',
            dataType: 'json',
            data: {
                token: token,
                id: $('#catId').val(),
                nombre: nombre,
                descripcion: $.trim($('#catDescripcion').val())
            }
        })
        .done(function (r) {
            modalCategoria.hide();
            render(r.categorias);
            mostrarMensaje(r.tipo, r.mensaje);
        })
        .fail(function (xhr) {
            var m = errorDe(xhr);
            if (m) { $('#errorCategoria').text(m).removeClass('d-none'); }
        })
        .always(function () { $('#btnGuardar').prop('disabled', false); });
    });

    // ---------- Eliminar ----------
    $('#tablaCategorias').on('click', '.btn-eliminar', function () {
        var c = buscar($(this).data('id'));
        if (!c) { return; }
        $('#eliminarId').val(c.id_categoria);
        $('#eliminarNombre').text(c.nombre);

        var $sel = $('#eliminarDestino').empty();
        $.each(categorias, function (_, otra) {
            if (otra.id_categoria !== c.id_categoria) {
                $('<option></option>').val(otra.id_categoria).text(otra.nombre).appendTo($sel);
            }
        });
        var tieneTareas = parseInt(c.total_tareas, 10) > 0;
        $('#bloqueReasignar').toggleClass('d-none', !tieneTareas);
        modalEliminar.show();
    });

    $('#formEliminar').on('submit', function (e) {
        e.preventDefault();
        var datos = { token: token, id: $('#eliminarId').val() };
        if (!$('#bloqueReasignar').hasClass('d-none')) {
            datos.destino = $('#eliminarDestino').val();   // solo si hay tareas por reasignar
        }
        $('#btnConfirmarEliminar').prop('disabled', true);

        $.ajax({ url: urls.eliminar, method: 'POST', dataType: 'json', data: datos })
            .done(function (r) {
                modalEliminar.hide();
                render(r.categorias);
                mostrarMensaje(r.tipo, r.mensaje);
            })
            .fail(function (xhr) {
                modalEliminar.hide();
                var m = errorDe(xhr); if (m) { mostrarMensaje('danger', m); }
            })
            .always(function () { $('#btnConfirmarEliminar').prop('disabled', false); });
    });

    cargar();
});
