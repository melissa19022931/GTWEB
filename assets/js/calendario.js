/**
 * Archivo:     assets/js/calendario.js
 * Descripción: Calendario mensual (RF-17) con jQuery, sin librerías externas.
 *              Pide por AJAX las tareas y recordatorios del rango visible.
 * Requiere:    jQuery cargado antes (lo pone footer.php).
 */
$(function () {
    var $app = $('#calendarioApp');
    var urls = {
        eventos: $app.data('urlEventos'),
        tareas:  $app.data('urlTareas'),
        login:   $app.data('urlLogin')
    };

    var MESES = ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio',
                 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'];

    var hoy = new Date();
    var cursor = new Date(hoy.getFullYear(), hoy.getMonth(), 1);   // primer día del mes mostrado
    var peticion = null;

    function pad(n) { return n < 10 ? '0' + n : '' + n; }

    /** Date -> 'YYYY-MM-DD' (en hora local, sin pasar por UTC). */
    function iso(d) { return d.getFullYear() + '-' + pad(d.getMonth() + 1) + '-' + pad(d.getDate()); }

    function mostrarMensaje(tipo, texto) {
        var $a = $('<div class="alert" role="alert"></div>').addClass('alert-' + tipo).text(texto);
        $('#mensajes').empty().append($a);
        setTimeout(function () { $a.fadeOut(400, function () { $a.remove(); }); }, 4000);
    }

    /** Color de la etiqueta según el tipo y estado del evento. */
    function claseEvento(e) {
        if (e.tipo === 'recordatorio') { return 'text-bg-info'; }
        if (e.estado === 'Completada') { return 'text-bg-success'; }
        if (Number(e.vencida) === 1)   { return 'text-bg-danger'; }
        return 'text-bg-primary';
    }

    /** Pide los eventos del mes visible (incluye los días de relleno de semanas vecinas). */
    function cargar() {
        var primero = new Date(cursor.getFullYear(), cursor.getMonth(), 1);
        var ultimo  = new Date(cursor.getFullYear(), cursor.getMonth() + 1, 0);
        var desfase = (primero.getDay() + 6) % 7;                       // la semana empieza en lunes
        var inicio  = new Date(primero.getFullYear(), primero.getMonth(), 1 - desfase);
        var celdas  = Math.ceil((desfase + ultimo.getDate()) / 7) * 7;
        var fin     = new Date(inicio.getFullYear(), inicio.getMonth(), inicio.getDate() + celdas - 1);

        $('#calTitulo').text(MESES[cursor.getMonth()] + ' ' + cursor.getFullYear());

        if (peticion) { peticion.abort(); }
        peticion = $.getJSON(urls.eventos, { desde: iso(inicio), hasta: iso(fin) })
            .done(function (r) { dibujar(inicio, celdas, r.eventos); })
            .fail(function (xhr, estado) {
                if (estado === 'abort') { return; }
                if (xhr.status === 401) { window.location = urls.login; return; }
                dibujar(inicio, celdas, []);
                mostrarMensaje('danger', (xhr.responseJSON && xhr.responseJSON.mensaje) || 'No se pudieron cargar los eventos');
            });
    }

    /** Dibuja la cuadrícula: una fila por semana y una celda por día. */
    function dibujar(inicio, celdas, eventos) {
        var porDia = {};
        $.each(eventos, function (_, e) {
            var fecha = e.fecha || e.inicio;
            if (typeof fecha !== 'string' || fecha.length < 10) { return; }
            var dia = fecha.substr(0, 10);
            (porDia[dia] = porDia[dia] || []).push(e);
        });

        var claveHoy = iso(hoy);
        var $tb = $('#calGrid tbody').empty();
        var $fila = null;

        for (var i = 0; i < celdas; i++) {
            if (i % 7 === 0) { $fila = $('<tr></tr>').appendTo($tb); }

            var d = new Date(inicio.getFullYear(), inicio.getMonth(), inicio.getDate() + i);
            var clave = iso(d);
            var $td = $('<td></td>').appendTo($fila);
            if (d.getMonth() !== cursor.getMonth()) { $td.addClass('cal-fuera'); }
            if (clave === claveHoy) { $td.addClass('cal-hoy'); }

            $('<div class="cal-dia"></div>').text(d.getDate()).appendTo($td);

            var lista = porDia[clave] || [];
            if (lista.length) {
                var $caja = $('<div class="cal-eventos"></div>').appendTo($td);
                $.each(lista, function (_, e) {
                    var fecha = e.fecha || e.inicio;
                    var hora = fecha.length > 10 ? fecha.substr(11, 5) : '';
                    var texto = (hora && hora !== '00:00' ? hora + ' ' : '') + e.titulo;
                    $('<a class="badge cal-evento text-decoration-none"></a>')
                        .addClass(claseEvento(e))
                        .attr('href', urls.tareas + '&id=' + encodeURIComponent(e.id_tarea))
                        .attr('title', (e.tipo === 'recordatorio' ? 'Recordatorio: ' : 'Tarea, vence el ' + fecha.substr(0, 10) + ': ') + e.titulo)
                        .text(texto)
                        .appendTo($caja);
                });
            }
        }
    }

    $('#calAnterior').on('click', function () {
        cursor = new Date(cursor.getFullYear(), cursor.getMonth() - 1, 1);
        cargar();
    });
    $('#calSiguiente').on('click', function () {
        cursor = new Date(cursor.getFullYear(), cursor.getMonth() + 1, 1);
        cargar();
    });
    $('#calHoy').on('click', function () {
        hoy = new Date();
        cursor = new Date(hoy.getFullYear(), hoy.getMonth(), 1);
        cargar();
    });

    cargar();
});
