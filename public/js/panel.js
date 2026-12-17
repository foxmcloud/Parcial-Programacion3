'use strict';
let pagina = 1,
  filtro = '',
  graficos = [],
  estadisticas = false;
async function panelAdministrador() {
  pagina = 1;
  filtro = '';
  estadisticas = false;
  $('#vista').innerHTML = `
 <div class="cab"><div><div class="ceja">GESTIÓN ACADÉMICA</div><h1>Inscripciones</h1></div>
 <button id="pdf" title="Incluye los filtros aplicados">${icono('bajar')} Descargar reporte</button></div>
 <nav><button id="lista" aria-pressed="true">${icono('lista')} Solicitudes</button>
 <button id="stats" aria-pressed="false">${icono('grafico')} Estadísticas</button></nav>
 <section id="contadores"></section>
 <form class="filtros tarjeta">
 <label>Buscar<span class="campo">${icono('buscar')}<input type="search" name="q" maxlength="80" placeholder="Nombre, apellido o DNI"></span></label>
 <label>Carrera<select name="carrera"><option value="">Todas las carreras</option>${opciones(sesion.carreras)}</select></label>
 <label>Estado<select name="estado"><option value="">Todos</option>${opciones(sesion.estados)}</select></label>
 <label>Desde<input name="desde" type="date"></label><label>Hasta<input name="hasta" type="date"></label>
 <button>${icono('filtro')} Aplicar</button><button type="reset" class="texto">Limpiar</button></form>
 <div id="contenido"></div>`;
  $('.filtros').onsubmit = (e) => {
    e.preventDefault();
    const fd = new FormData(e.currentTarget);
    ejecutar(async () => {
      if (fd.get('desde') && fd.get('hasta') && fd.get('desde') > fd.get('hasta'))
        throw Error('Revisá el orden de las fechas.');
      await actualizar(1, new URLSearchParams(fd).toString());
    });
  };
  $('.filtros').onreset = () => ejecutar(() => actualizar(1, ''));
  $('#pdf').onclick = () =>
    ejecutar(async () => {
      const actual = new URLSearchParams(new FormData($('.filtros'))).toString();
      if (actual !== filtro) await actualizar(1, actual, estadisticas);
      await descargar('reporte.php?' + actual, 'inscripciones.pdf');
    });
  $('#stats').onclick = () => ejecutar(() => actualizar(pagina, filtro, true));
  $('#lista').onclick = () => ejecutar(() => actualizar(pagina, filtro, false));
  await actualizar();
}
async function actualizar(p = pagina, f = filtro, stats = estadisticas) {
  const r = await pedir('estadisticas.php?' + f);
  const l = stats ? null : await pedir('home_docadmin.php?pagina=' + p + '&' + f);
  filtro = f;
  pagina = l?.pagina ?? p;
  estadisticas = stats;
  $('#lista').setAttribute('aria-pressed', !stats);
  $('#stats').setAttribute('aria-pressed', stats);
  $('h1').textContent = stats ? 'Estadísticas' : 'Inscripciones';
  const indicadores = [
    ['Presentadas', r.total, 'ficha'],
    ['Pendientes', r.estados.Pendiente, 'reloj'],
    ['Observadas', r.estados.Observada, 'alerta'],
    ['Aprobadas', r.estados.Aprobada, 'ok'],
    ['Rechazadas', r.estados.Rechazada, 'cerrar'],
  ];
  $('#contadores').innerHTML = indicadores
    .map(
      ([k, n, icon]) =>
        `<article class="tarjeta"><span>${icono(icon)}</span><div><small>${k}</small><strong>${n}</strong></div></article>`,
    )
    .join('');
  graficos.forEach((g) => g.destroy());
  graficos = [];
  if (stats) dibujarGraficos(r);
  else mostrarListado(l);
}
function mostrarListado(l) {
  $('#contenido').innerHTML = `<section class="tarjeta listado">
 <div class="fila"><h2>Solicitudes <small>${l.total}</small></h2><small>Por fecha de presentación</small></div>
 ${
   l.total
     ? `<table><thead><tr><th>Postulante</th><th>DNI</th><th>Carrera</th><th>Presentación</th><th>Estado</th><th>Detalle</th></tr></thead>
 <tbody>${l.filas
   .map(
     (i) => `<tr>
 <td><div class="persona"><span class="avatar">${h(i.NOMBRES[0] + i.APELLIDOS[0])}</span><strong>${h(i.NOMBRES + ' ' + i.APELLIDOS)}</strong></div></td>
 <td data-label="DNI">${h(i.DNI)}</td><td data-label="Carrera">${h(i.CARRERA)}</td>
 <td data-label="Presentación">${fecha(i.PRESENTADA_AT)}</td>
 <td>${estado(i.REVISION)}${+i.CORREGIDA ? '<small class="corregido">Corrección recibida</small>' : ''}</td>
 <td><button class="texto" data-id="${+i.ID_INSCRIPCION}" aria-label="Ver ${h(i.NOMBRES + ' ' + i.APELLIDOS)}">Ver ${icono('siguiente')}</button></td>
 </tr>`,
   )
   .join('')}</tbody></table>
 <div class="fila paginar"><small>Página ${l.pagina} de ${l.paginas}</small><div>
 <button class="suave" id="ant" ${l.pagina === 1 ? 'disabled' : ''}>Anterior</button>
 <button class="suave" id="sig" ${l.pagina === l.paginas ? 'disabled' : ''}>Siguiente</button></div></div>`
     : '<p class="vacio">No hay solicitudes con estos filtros. Probá limpiar la búsqueda.</p>'
 }</section>`;
  if (!l.total) return;
  $('#ant').onclick = () => ejecutar(() => actualizar(pagina - 1));
  $('#sig').onclick = () => ejecutar(() => actualizar(pagina + 1));
  document
    .querySelectorAll('[data-id]')
    .forEach((b) => (b.onclick = () => ejecutar(() => detalle(b.dataset.id))));
}
async function detalle(id) {
  const {
    ficha: i,
    documentos,
    comprobante,
    historial,
    opciones: destinos,
  } = await pedir('detalle.php?id=' + id);
  modal.innerHTML = `<div class="fila"><div class="ceja">SOLICITUD #${+id} · VERSIÓN ${+i.VERSION_FILA}</div><button class="icon" aria-label="Cerrar">${icono('cerrar')}</button></div>
 <div class="fila"><h2 id="titulo">${h(i.NOMBRES + ' ' + i.APELLIDOS)}</h2>${estado(i.REVISION)}</div>
 ${+i.CORREGIDA ? '<p class="nota">Corrección recibida. Pasá la ficha a Pendiente para volver a evaluarla.</p>' : ''}
 ${ficha(i, documentos, comprobante)}
 ${
   destinos.length
     ? `<form id="decision"><h3>Revisión administrativa</h3>
 <label>Nuevo estado<select required name="nuevo"><option value="">Elegí un estado</option>${opciones(destinos)}</select></label>
 <label>Motivo <small id="obliga">(opcional)</small><textarea name="motivo" rows="2" maxlength="500" placeholder="El estudiante recibirá este mensaje"></textarea></label>
 <button>Guardar cambio</button></form>`
     : '<p>La revisión finalizó.</p>'
 }
 <p hidden class="error" role="alert"></p><button class="texto" id="actualizar">Actualizar detalle</button>
 <h3>Historial de cambios</h3>
 ${historial.map((a) => `<article class="cambio"><strong>${h(a.anterior)} → ${h(a.nuevo)}</strong><small>${fecha(a.fecha, true)} · ${h(a.USUARIO)}</small>${a.motivo ? `<p>${h(a.motivo)}</p>` : ''}</article>`).join('') || '<p>Todavía no se registraron cambios.</p>'}`;
  if (!modal.open) modal.showModal();
  modal.scrollTop = 0;
  $('button.icon', modal).onclick = () => modal.close();
  $('#actualizar').onclick = () =>
    ejecutar(async () => {
      await detalle(id);
      await actualizar();
    });
  const form = $('#decision');
  if (!form) return;
  form.nuevo.onchange = () => {
    form.motivo.required = ['Rechazada', 'Observada'].includes(form.nuevo.value);
    $('#obliga').textContent = form.motivo.required ? '(obligatorio)' : '(opcional)';
  };
  form.onsubmit = (e) => {
    e.preventDefault();
    ejecutar(async () => {
      if (!confirm('¿Cambiar la inscripción a ' + form.nuevo.value + ' y avisarle al estudiante?'))
        return;
      const datos = new FormData(form);
      datos.set('id', id);
      datos.set('version', i.VERSION_FILA);
      await pedir('cambiar_estado.php', datos);
      await detalle(id);
      await actualizar();
      $('#actualizar').insertAdjacentHTML(
        'beforebegin',
        '<p class="exito" role="status">Se actualizó el estado y se envió el aviso.</p>',
      );
    });
  };
}
function dibujarGraficos(r) {
  const colores = ['#4674bc', '#e7a342', '#238367', '#c76166'];
  const meses = Object.keys(r.meses).map((k) => k.slice(5) + '/' + k.slice(0, 4));
  const series = [
    ['Carreras', 'bar', r.carreras],
    ['Estados', 'pie', r.estados],
    ['Presentaciones por mes', 'line', r.meses],
  ];
  $('#contenido').innerHTML = r.total
    ? `<section class="graficos">${series
        .map(
          ([
            nombre,
            tipo,
            datos,
          ]) => `<article class="tarjeta relleno"><div class="fila"><h2>${nombre}</h2>${tipo === 'pie' ? `<strong class="tasa">Aprobación · ${r.porcentaje.toLocaleString('es-AR')} %</strong>` : ''}</div><div class="plot"><canvas id="${tipo}" aria-label="${nombre}" role="img"></canvas></div>
 <details><summary>Ver cantidades</summary>${Object.entries(datos)
   .map(([k, n]) => `<div class="fila">${h(k)}<b>${n}</b></div>`)
   .join('')}</details></article>`,
        )
        .join('')}</section>`
    : '<p class="tarjeta vacio">No hay inscripciones en el período seleccionado.</p>';
  if (!r.total) return;
  for (const [, tipo, datos] of series) {
    const pie = tipo === 'pie',
      linea = tipo === 'line',
      etiquetas = Object.keys(datos);
    graficos.push(
      new Chart($('#' + tipo), {
        type: tipo,
        data: {
          labels: linea ? meses : etiquetas,
          datasets: [
            {
              label: 'Inscripciones',
              data: Object.values(datos),
              backgroundColor: pie ? colores : linea ? '#deefe9' : '#318775',
              borderColor: pie ? '#fff' : '#227266',
              borderRadius: pie ? 0 : 5,
              fill: linea,
              pointRadius: 4,
              pointBackgroundColor: '#196559',
              maxBarThickness: 28,
            },
          ],
        },
        options: {
          animation: false,
          maintainAspectRatio: false,
          indexAxis: tipo === 'bar' ? 'y' : 'x',
          plugins: {
            legend: {
              display: pie,
              position: innerWidth < 590 ? 'bottom' : 'right',
              labels: {
                usePointStyle: true,
                boxHeight: 8,
                generateLabels: (g) =>
                  Chart.overrides.pie.plugins.legend.labels
                    .generateLabels(g)
                    .map((a, k) => ({ ...a, text: a.text + '  ·  ' + Object.values(datos)[k] })),
              },
            },
          },
          scales: pie
            ? {}
            : { [linea ? 'y' : 'x']: { beginAtZero: true, ticks: { precision: 0 } } },
        },
      }),
    );
  }
}
