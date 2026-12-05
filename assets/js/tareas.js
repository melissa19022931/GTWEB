/**
 * Archivo:     assets/js/tareas.js
 * Descripción: CRUD de tareas, filtros AJAX (RF-08/15), colaboradores (RF-09/16) y
 *              recordatorios (RF-06) con jQuery. Se enlaza desde footer.php.
 * Requiere:    jQuery y Bootstrap cargados antes (los pone footer.php).
 */
$(function () {
    var $app = $('#tareasApp');
    var urls = {
        listar:        $app.data('urlListar'),
        guardar:       $app.data('urlGuardar'),
        estado:        $app.data('urlEstado'),
        eliminar:      $app.data('urlEliminar'),
        colaboradores: $app.data('urlColaboradores'),
        asignar:       $app.data('urlAsignar'),
        quitar:        $app.data('urlQuitar'),
        recListar:     $app.data('urlRecListar'),
        recCrear:      $app.data('urlRecCrear'),
        recEliminar:   $app.data('urlRecEliminar'),
        login:         $app.data('urlLogin')
    };
    var token     = $app.data('token');
    var idUsuario = String($app.data('userId'));
    var idInicial = String($app.data('idInicial') || '');
    if (!/^[1-9][0-9]*$/.test(idInicial)) { idInicial = ''; }

    var ESTADOS = ['Pendiente', 'En progreso', 'Completada'];
    var CLASE_PRIORIDAD = { 'Alta': 'text-bg-danger', 'Media': 'text-bg-warning', 'Baja': 'text-bg-secondary' };

    var tareas = [];          // última lista recibida
    var tareaActual = null;   // tarea abierta en los modales de colaboradores / recordatorios
    var usuarios = [];        // usuarios asignables (se piden al abrir colaboradores)
    var peticion = null;
    var temporizador = null;

    var modalTarea    = new bootstrap.Modal($('#modalTarea')[0]);
    var modalEliminar = new bootstrap.Modal($('#modalEliminar')[0]);
    var modalColab    = new bootstrap.Modal($('#modalColab')[0]);
    var modalRec      = new bootstrap.Modal($('#modalRec')[0]);

    // ---------- Utilidades ----------

    function esUno(v) { return Number(v) === 1; }

    /** Muestra un mensaje arriba de la tabla y lo oculta a los 4 segundos. */
    function mostrarMensaje(tipo, texto) {
        var permitidos = ['success', 'danger', 'warning', 'info'];
        if (permitidos.indexOf(tipo) === -1) { tipo = 'info'; }
        var $a = $('<div class="alert" role="alert"></div>').addClass('alert-' + tipo).text(texto);
        $('#mensajes').empty().append($a);
        setTimeout(function () { $a.fadeOut(400, function () { $a.remove(); }); }, 4000);
    }

    /** Muestra un aviso dentro de un modal (colaboradores o recordatorios). */
    function avisoModal(selector, tipo, texto) {
        var permitidos = ['success', 'danger', 'warning', 'info'];
        if (permitidos.indexOf(tipo) === -1) { tipo = 'info'; }
        $(selector).removeClass('d-none alert-success alert-danger alert-warning alert-info')
                   .addClass('alert-' + tipo).text(texto);
    }

    function ocultarAviso(selector) { $(selector).addClass('d-none').text(''); }

    /** Lee el mensaje de error de una respuesta AJAX fallida. Si la sesión expiró, va al login. */
    function errorDe(xhr) {
        if (xhr.status === 401) { window.location = urls.login; return ''; }
        return (xhr.responseJSON && xhr.responseJSON.mensaje) || 'No se pudo completar la operación';
    }

    /** 'YYYY-MM-DD HH:MM:SS' -> 'dd/mm/yyyy HH:MM' */
    function fmtFecha(s) {
        if (!s) { return ''; }
        return s.substr(8, 2) + '/' + s.substr(5, 2) + '/' + s.substr(0, 4) + ' ' + s.substr(11, 5);
    }

    /** 'YYYY-MM-DD HH:MM:SS' -> 'YYYY-MM-DDTHH:MM' (valor de datetime-local) */
    function aDatetimeLocal(s) {
        return s ? s.substr(0, 10) + 'T' + s.substr(11, 5) : '';
    }

    function resumir(texto, max) {
        return texto.length > max ? texto.substr(0, max) + '…' : texto;
    }

    function buscar(id) {
        return tareas.filter(function (t) { return String(t.id_tarea) === String(id); })[0];
    }

    // ---------- Lista y filtros (AJAX) ----------

    function filtros() {
        return {
            q:         $.trim($('#fQ').val()),
            categoria: $('#fCategoria').val(),
            estado:    $('#fEstado').val(),
            prioridad: $('#fPrioridad').val(),
            alcance:   $('#fAlcance').val(),
            desde:     $('#fDesde').val(),
            hasta:     $('#fHasta').val()
        };
    }

    /** Pide la lista al servidor con los filtros actuales. */
    function cargar() {
        if (peticion) { peticion.abort(); }
        peticion = $.getJSON(urls.listar, filtros())
            .done(function (r) { render(r.tareas); })
            .fail(function (xhr, estado) {
                if (estado === 'abort') { return; }
                $('#tablaTareas tbody').html('<tr><td colspan="7" class="text-center text-danger py-4">No se pudieron cargar las tareas</td></tr>');
                var m = errorDe(xhr); if (m) { mostrarMensaje('danger', m); }
            });
    }

    /** Dibuja la tabla con la lista recibida del servidor. */
    function render(lista) {
        tareas = lista;
        $('#contador').text(lista.length + (lista.length === 1 ? ' tarea' : ' tareas'));
        var $tb = $('#tablaTareas tbody').empty();

        if (!lista.length) {
            $tb.append('<tr><td colspan="7" class="text-center text-muted py-4">No hay tareas que coincidan</td></tr>');
            return;
        }

        $.each(lista, function (_, t) {
            var $tr = $('<tr></tr>').attr('data-id', t.id_tarea);
            var puedeEditar = esUno(t.puede_editar);

            // Título, descripción y propietario
            var $c1 = $('<td></td>').appendTo($tr);
            $('<div class="fw-semibold"></div>').text(t.titulo).appendTo($c1);
            if (t.descripcion) {
                $('<div class="text-muted small"></div>').text(resumir(t.descripcion, 80)).appendTo($c1);
            }
            if (!esUno(t.es_propia)) {
                $('<div class="text-muted small"></div>').text('De: ' + t.propietario).appendTo($c1);
            }

            $('<td></td>').text(t.categoria).appendTo($tr);

            $('<td></td>').append(
                $('<span class="badge"></span>').addClass(CLASE_PRIORIDAD[t.prioridad] || 'text-bg-secondary').text(t.prioridad)
            ).appendTo($tr);

            // Estado editable
            var $sel = $('<select class="form-select form-select-sm estado-select" aria-label="Estado"></select>')
                .attr('data-id', t.id_tarea).css('min-width', '130px');
            $.each(ESTADOS, function (_, e) {
                $('<option></option>').val(e).text(e).prop('selected', e === t.estado).appendTo($sel);
            });
            $('<td></td>').append($sel).appendTo($tr);

            // Fecha límite
            var $f = $('<td></td>').appendTo($tr);
            if (t.fecha_limite) {
                var $txt = $('<span></span>').text(fmtFecha(t.fecha_limite)).appendTo($f);
                if (esUno(t.vencida)) {
                    $txt.addClass('text-danger fw-semibold');
                    $('<span class="badge text-bg-danger ms-1">Vencida</span>').appendTo($f);
                }
            } else {
                $('<span class="text-muted">Sin fecha</span>').appendTo($f);
            }

            $('<td class="text-center"></td>').text(t.total_colaboradores).appendTo($tr);

            // Acciones
            var $acc = $('<td class="text-end text-nowrap"></td>').appendTo($tr);
            if (puedeEditar) {
                $('<button type="button" class="btn btn-light btn-sm btn-editar me-1" title="Editar" aria-label="Editar"><i class="bi bi-pencil" aria-hidden="true"></i></button>')
                    .attr('data-id', t.id_tarea).appendTo($acc);
            }
            $('<button type="button" class="btn btn-light btn-sm btn-colab me-1" title="Colaboradores" aria-label="Colaboradores"><i class="bi bi-people" aria-hidden="true"></i></button>')
                .attr('data-id', t.id_tarea).appendTo($acc);
            $('<button type="button" class="btn btn-light btn-sm btn-rec me-1" title="Recordatorios" aria-label="Recordatorios"><i class="bi bi-bell" aria-hidden="true"></i></button>')
                .attr('data-id', t.id_tarea).appendTo($acc);
            if (puedeEditar) {
                $('<button type="button" class="btn btn-outline-danger btn-sm btn-eliminar" title="Eliminar" aria-label="Eliminar"><i class="bi bi-trash" aria-hidden="true"></i></button>')
                    .attr('data-id', t.id_tarea).appendTo($acc);
            }

            $tb.append($tr);
        });

        // Si se llegó desde la campana, el historial o el panel con ?id=, se resalta esa fila
        if (idInicial) {
            var $fila = $tb.find('tr[data-id="' + idInicial + '"]');
            if ($fila.length) {
                $fila.addClass('table-active');
                $fila[0].scrollIntoView({ block: 'center' });
            }
            idInicial = '';
        }
    }

    // Filtros: el texto con pequeña espera; el resto al cambiar
    $('#fQ').on('input', function () {
        clearTimeout(temporizador);
        temporizador = setTimeout(cargar, 300);
    });
    $('#fCategoria, #fEstado, #fPrioridad, #fAlcance, #fDesde, #fHasta').on('change', cargar);
    $('#btnLimpiar').on('click', function () {
        $('#filtros')[0].reset();
        cargar();
    });

    // ---------- Cambiar estado ----------

    $('#tablaTareas').on('change', '.estado-select', function () {
        var $s = $(this);
        $.ajax({
            url: urls.estado, method: 'POST', dataType: 'json',
            data: { token: token, id: $s.data('id'), estado: $s.val() }
        })
        .done(function (r) { mostrarMensaje(r.tipo, r.mensaje); cargar(); })
        .fail(function (xhr) {
            var m = errorDe(xhr); if (m) { mostrarMensaje('danger', m); }
            cargar();   // vuelve a mostrar el estado real
        });
    });

    // ---------- Crear ----------

    $('#btnNueva').on('click', function () {
        $('#tituloTarea').text('Nueva tarea');
        $('#tId').val(0);
        $('#tTitulo').val('').removeClass('is-invalid');
        $('#tDescripcion').val('');
        $('#tCategoria').prop('selectedIndex', 0);
        $('#tPrioridad').val('Media');
        $('#tFecha').val('');
        $('#errorTarea').addClass('d-none');
        modalTarea.show();
    });

    // ---------- Editar ----------

    $('#tablaTareas').on('click', '.btn-editar', function () {
        var t = buscar($(this).data('id'));
        if (!t) { return; }
        $('#tituloTarea').text('Editar tarea');
        $('#tId').val(t.id_tarea);
        $('#tTitulo').val(t.titulo).removeClass('is-invalid');
        $('#tDescripcion').val(t.descripcion || '');
        $('#tCategoria').val(t.id_categoria);
        $('#tPrioridad').val(t.prioridad);
        $('#tFecha').val(aDatetimeLocal(t.fecha_limite));
        $('#errorTarea').addClass('d-none');
        modalTarea.show();
    });

    // ---------- Guardar (crear o editar) ----------

    $('#formTarea').on('submit', function (e) {
        e.preventDefault();
        var titulo = $.trim($('#tTitulo').val());
        if (titulo === '' || titulo.length > 150) {
            $('#tTitulo').addClass('is-invalid');
            return;
        }
        $('#tTitulo').removeClass('is-invalid');
        $('#btnGuardar').prop('disabled', true);

        $.ajax({
            url: urls.guardar, method: 'POST', dataType: 'json',
            data: {
                token: token,
                id: $('#tId').val(),
                titulo: titulo,
                descripcion: $.trim($('#tDescripcion').val()),
                categoria: $('#tCategoria').val(),
                prioridad: $('#tPrioridad').val(),
                fecha_limite: $('#tFecha').val()
            }
        })
        .done(function (r) {
            modalTarea.hide();
            mostrarMensaje(r.tipo, r.mensaje);
            cargar();
        })
        .fail(function (xhr) {
            var m = errorDe(xhr);
            if (m) { $('#errorTarea').text(m).removeClass('d-none'); }
        })
        .always(function () { $('#btnGuardar').prop('disabled', false); });
    });

    // ---------- Eliminar ----------

    $('#tablaTareas').on('click', '.btn-eliminar', function () {
        var t = buscar($(this).data('id'));
        if (!t) { return; }
        $('#eliminarId').val(t.id_tarea);
        $('#eliminarNombre').text(t.titulo);
        modalEliminar.show();
    });

    $('#formEliminar').on('submit', function (e) {
        e.preventDefault();
        $('#btnConfirmarEliminar').prop('disabled', true);

        $.ajax({
            url: urls.eliminar, method: 'POST', dataType: 'json',
            data: { token: token, id: $('#eliminarId').val() }
        })
        .done(function (r) { modalEliminar.hide(); mostrarMensaje(r.tipo, r.mensaje); cargar(); })
        .fail(function (xhr) {
            modalEliminar.hide();
            var m = errorDe(xhr); if (m) { mostrarMensaje('danger', m); }
            cargar();
        })
        .always(function () { $('#btnConfirmarEliminar').prop('disabled', false); });
    });

    // ---------- Colaboradores ----------

    /** Dibuja la lista de colaboradores y el selector para agregar más. */
    function renderColab(lista) {
        var puede = esUno(tareaActual.puede_editar);
        var $ul = $('#listaColab').empty();

        if (!lista.length) {
            $ul.append('<li class="list-group-item text-muted">Aún no hay colaboradores en esta tarea.</li>');
        }
        $.each(lista, function (_, c) {
            var $li = $('<li class="list-group-item d-flex justify-content-between align-items-center"></li>');
            var $info = $('<div></div>').appendTo($li);
            $('<div class="fw-semibold"></div>').text(c.nombre).appendTo($info);
            $('<div class="text-muted small"></div>').text(c.correo).appendTo($info);
            // El propietario/administrador quita a cualquiera; cada persona puede salir por sí misma
            if (puede || String(c.id_usuario) === idUsuario) {
                $('<button type="button" class="btn btn-outline-danger btn-sm btn-quitar"></button>')
                    .text(puede ? 'Quitar' : 'Salir').attr('data-id', c.id_usuario).appendTo($li);
            }
            $ul.append($li);
        });

        $('#bloqueAsignar').toggleClass('d-none', !puede);
        if (puede) {
            var ocupados = {};
            ocupados[String(tareaActual.id_propietario)] = true;
            $.each(lista, function (_, c) { ocupados[String(c.id_usuario)] = true; });

            var $sel = $('#colabUsuario').empty();
            $.each(usuarios, function (_, u) {
                if (!ocupados[String(u.id_usuario)]) {
                    $('<option></option>').val(u.id_usuario).text(u.nombre + ' (' + u.correo + ')').appendTo($sel);
                }
            });
            $('#btnAsignar').prop('disabled', !$sel.children().length);
        }
    }

    $('#tablaTareas').on('click', '.btn-colab', function () {
        tareaActual = buscar($(this).data('id'));
        if (!tareaActual) { return; }
        $('#tituloColab').text('Colaboradores: ' + tareaActual.titulo);
        ocultarAviso('#msgColab');
        $('#listaColab').html('<li class="list-group-item text-muted">Cargando…</li>');
        $('#bloqueAsignar').addClass('d-none');
        modalColab.show();

        $.getJSON(urls.colaboradores, { id: tareaActual.id_tarea })
            .done(function (r) { usuarios = r.usuarios; renderColab(r.colaboradores); })
            .fail(function (xhr) {
                var m = errorDe(xhr); if (m) { avisoModal('#msgColab', 'danger', m); }
            });
    });

    $('#btnAsignar').on('click', function () {
        var idAsignado = $('#colabUsuario').val();
        if (!idAsignado) { return; }
        $('#btnAsignar').prop('disabled', true);
        ocultarAviso('#msgColab');

        $.ajax({
            url: urls.asignar, method: 'POST', dataType: 'json',
            data: { token: token, id: tareaActual.id_tarea, id_usuario: idAsignado }
        })
        .done(function (r) {
            renderColab(r.colaboradores);
            avisoModal('#msgColab', r.tipo, r.mensaje);
            cargar();
        })
        .fail(function (xhr) {
            var m = errorDe(xhr); if (m) { avisoModal('#msgColab', 'danger', m); }
            $('#btnAsignar').prop('disabled', false);
        });
    });

    $('#listaColab').on('click', '.btn-quitar', function () {
        var idQuitar = String($(this).data('id'));
        var salgo = idQuitar === idUsuario;
        ocultarAviso('#msgColab');

        $.ajax({
            url: urls.quitar, method: 'POST', dataType: 'json',
            data: { token: token, id: tareaActual.id_tarea, id_usuario: idQuitar }
        })
        .done(function (r) {
            if (salgo && !esUno(tareaActual.puede_editar)) {
                // Ya no tiene acceso a la tarea: se cierra y se refresca la lista
                modalColab.hide();
                mostrarMensaje('success', 'Saliste de la tarea');
            } else {
                renderColab(r.colaboradores);
                avisoModal('#msgColab', r.tipo, r.mensaje);
            }
            cargar();
        })
        .fail(function (xhr) {
            var m = errorDe(xhr); if (m) { avisoModal('#msgColab', 'danger', m); }
        });
    });

    // ---------- Recordatorios ----------

    /** Dibuja los recordatorios propios de la tarea abierta. */
    function renderRec(lista) {
        var $ul = $('#listaRec').empty();
        if (!lista.length) {
            $ul.append('<li class="list-group-item text-muted">No tienes recordatorios para esta tarea.</li>');
            return;
        }
        $.each(lista, function (_, r) {
            var $li = $('<li class="list-group-item d-flex justify-content-between align-items-center"></li>');
            var $info = $('<div></div>').appendTo($li);
            var $linea = $('<div class="fw-semibold"></div>').text(fmtFecha(r.fecha_hora)).appendTo($info);
            if (esUno(r.leido)) {
                $('<span class="badge text-bg-secondary ms-2">Leído</span>').appendTo($linea);
            }
            if (r.mensaje) {
                $('<div class="text-muted small"></div>').text(r.mensaje).appendTo($info);
            }
            $('<button type="button" class="btn btn-outline-danger btn-sm btn-rec-eliminar" aria-label="Eliminar recordatorio"><i class="bi bi-trash" aria-hidden="true"></i></button>')
                .attr('data-id', r.id_recordatorio).appendTo($li);
            $ul.append($li);
        });
    }

    $('#tablaTareas').on('click', '.btn-rec', function () {
        tareaActual = buscar($(this).data('id'));
        if (!tareaActual) { return; }
        $('#tituloRec').text('Recordatorios: ' + tareaActual.titulo);
        ocultarAviso('#msgRec');
        $('#recFecha').val('').removeClass('is-invalid');
        $('#recMensaje').val('');
        $('#listaRec').html('<li class="list-group-item text-muted">Cargando…</li>');
        modalRec.show();

        $.getJSON(urls.recListar, { id: tareaActual.id_tarea })
            .done(function (r) { renderRec(r.recordatorios); })
            .fail(function (xhr) {
                var m = errorDe(xhr); if (m) { avisoModal('#msgRec', 'danger', m); }
            });
    });

    $('#formRec').on('submit', function (e) {
        e.preventDefault();
        if ($('#recFecha').val() === '') {
            $('#recFecha').addClass('is-invalid');
            return;
        }
        $('#recFecha').removeClass('is-invalid');
        $('#btnAgregarRec').prop('disabled', true);
        ocultarAviso('#msgRec');

        $.ajax({
            url: urls.recCrear, method: 'POST', dataType: 'json',
            data: {
                token: token,
                id: tareaActual.id_tarea,
                fecha_hora: $('#recFecha').val(),
                mensaje: $.trim($('#recMensaje').val())
            }
        })
        .done(function (r) {
            renderRec(r.recordatorios);
            avisoModal('#msgRec', r.tipo, r.mensaje);
            $('#recFecha').val('');
            $('#recMensaje').val('');
            if (window.campanaRecargar) { window.campanaRecargar(); }
        })
        .fail(function (xhr) {
            var m = errorDe(xhr); if (m) { avisoModal('#msgRec', 'danger', m); }
        })
        .always(function () { $('#btnAgregarRec').prop('disabled', false); });
    });

    $('#listaRec').on('click', '.btn-rec-eliminar', function () {
        ocultarAviso('#msgRec');
        $.ajax({
            url: urls.recEliminar, method: 'POST', dataType: 'json',
            data: { token: token, id: $(this).data('id') }
        })
        .done(function (r) {
            renderRec(r.recordatorios);
            avisoModal('#msgRec', r.tipo, r.mensaje);
            if (window.campanaRecargar) { window.campanaRecargar(); }
        })
        .fail(function (xhr) {
            var m = errorDe(xhr); if (m) { avisoModal('#msgRec', 'danger', m); }
        });
    });

    cargar();
});
