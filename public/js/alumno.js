'use strict';
async function panelAlumno() {
  const { ficha: i, documentos, comprobante, avisos } = await pedir('home_alumno.php');
  const editable = !i || !+i.ESTADO || i.REVISION === 'Observada';
  const motivo = i?.REVISION === 'Observada' ? avisos.find((a) => a.estado === 'Observada') : null;
  const novedades = avisos.filter((a) => !+a.leida).length;
  const titulo = i ? h(i.NOMBRES) + ' ' + h(i.APELLIDOS) : 'Empezá tu inscripción';
  $('#vista').innerHTML = `
 <div class="cab"><div><div class="ceja">PORTAL DEL ESTUDIANTE</div><h1>Mi inscripción</h1></div>
 <button class="suave" id="refrescar">${icono('correo')} Avisos (${novedades})</button></div>
 <div class="dos"><section class="tarjeta">
 <div class="franja"><div>${i ? estado(i.REVISION || 'Borrador') : ''}<h2>${titulo}</h2></div></div>
 <div class="relleno">
 ${motivo ? `<div class="nota"><strong>${+i.CORREGIDA ? 'Corrección enviada' : 'Hay una corrección pendiente'}</strong><p>${h(motivo.mensaje)}</p>${+i.CORREGIDA ? 'Administración ya puede revisar los cambios.' : 'Modificá lo solicitado y guardá la corrección.'}</div>` : ''}
 ${i ? ficha(i, documentos, comprobante) : '<p>Completá tus datos y adjuntá una copia del DNI y del título. Podés guardar el borrador antes de enviarlo.</p>'}
 <div class="acciones">
 ${editable ? `<button id="editar" class="${i && !+i.ESTADO ? 'suave' : ''}">${icono('editar')}${!i ? 'Nueva inscripción' : +i.ESTADO ? 'Corregir inscripción' : 'Editar borrador'}</button>` : ''}
 ${i && !+i.ESTADO ? '<button id="enviar">Confirmar inscripción</button>' : ''}
 ${i && +i.ESTADO && !editable ? `<p>${{ Pendiente: 'Tu inscripción está en revisión.', Aprobada: 'Tu inscripción fue aprobada.', Rechazada: 'Revisá el motivo en tus avisos.' }[i.REVISION]}</p>` : ''}
 </div></div></section>
 <aside id="avisos" class="tarjeta relleno"><div class="fila"><h2>Avisos</h2><button id="recargar" class="texto">Actualizar</button></div>
 ${
   avisos
     .map(
       (
         a,
       ) => `<article class="aviso"><div class="fila">${estado(a.estado)}<small>${fecha(a.fecha, true)}</small></div><p>${h(a.mensaje)}</p>
 ${+a.leida ? '<small>Leído</small>' : `<button class="texto" data-leer="${+a.id}">Marcar como leído</button>`}</article>`,
     )
     .join('') || '<p>Cuando administración revise tu inscripción, vas a recibir un aviso acá.</p>'
 }</aside></div>`;
  if (editable) $('#editar').onclick = () => formularioAlumno(i, documentos);
  if ($('#enviar'))
    $('#enviar').onclick = () =>
      ejecutar(async () => {
        const falta =
          documentos.length < 2 ? 'Falta documentación. Podrán pedirte que la completes. ' : '';
        if (
          !confirm(
            falta + '¿Confirmás el envío? Después solo podrás editar si recibís una observación.',
          )
        )
          return;
        await pedir('confirmar_inscripcion.php', { version: i.VERSION_FILA });
        await panelAlumno();
        anunciar('Inscripción presentada. Ya podés descargar el comprobante.');
      });
  $('#recargar').onclick = () => ejecutar(panelAlumno);
  $('#refrescar').onclick = () =>
    ejecutar(async () => {
      await panelAlumno();
      $('#avisos').scrollIntoView({ behavior: 'smooth' });
    });
  document.querySelectorAll('[data-leer]').forEach(
    (b) =>
      (b.onclick = () =>
        ejecutar(async () => {
          await pedir('leida.php', { id: b.dataset.leer });
          await panelAlumno();
        })),
  );
}
function formularioAlumno(i, docs) {
  const campo = (nombre, label, extra = '') =>
    `<label>${label}<input required name="${nombre}" value="${h(i?.[nombre.toUpperCase()])}" ${extra || 'maxlength="80"'}></label>`;
  modal.innerHTML = `<div class="fila"><h2 id="titulo">${i ? 'Editar inscripción' : 'Nueva inscripción'}</h2><button class="icon" aria-label="Cerrar">${icono('cerrar')}</button></div>
 <form id="datos">
 <div class="gridform">${campo('nombres', 'Nombres')}${campo('apellidos', 'Apellidos')}
 ${campo('dni', 'DNI sin puntos', 'maxlength="8" inputmode="numeric" pattern="[0-9]{7,8}" title="7 u 8 números"')}
 <label>Fecha de nacimiento<input type="date" name="fecha_nac" required value="${h(i?.FECHA_NAC.slice(0, 10))}"></label>
 ${campo('domicilio', 'Domicilio')}
 <label>Carrera<select required name="carrera"><option value="">Elegí una carrera</option>${opciones(sesion.carreras, i?.CARRERA)}</select></label></div>
 <h3>Documentación</h3><p>PDF, JPG o PNG de hasta 5 MB por archivo. ${docs.length ? 'Si dejás un campo vacío, conservás ese documento.' : ''}</p>
 ${['dni', 'titulo'].map((t) => `<label>${docs.some((d) => d.TIPO === t) ? 'Reemplazar ' : ''}${t === 'dni' ? 'DNI' : 'Título'}<input type="file" name="${t}_archivo" accept=".jpg,.jpeg,.png,.pdf"></label>`).join('')}
 <p hidden class="error" role="alert"></p>
 <div class="acciones"><button>${i && +i.ESTADO ? 'Enviar corrección' : 'Guardar borrador'}</button><button type="button" class="suave">Cancelar</button></div></form>`;
  $('button.icon', modal).onclick = $('button.suave', modal).onclick = () => modal.close();
  $('#datos').onsubmit = (e) => {
    e.preventDefault();
    const datos = new FormData(e.currentTarget);
    ejecutar(async () => {
      for (const valor of datos.values()) {
        if (
          valor instanceof File &&
          valor.name &&
          (valor.size > 5242880 || !valor.size || !/\.(png|jpe?g|pdf)$/i.test(valor.name))
        )
          throw Error('Seleccioná un PDF, JPG o PNG de hasta 5 MB.');
      }
      if (i) datos.set('version', i.VERSION_FILA);
      await pedir(i ? 'mod_inscripcion.php' : 'alta_inscripcion.php', datos);
      modal.close();
      await panelAlumno();
      anunciar(
        i && +i.ESTADO
          ? 'Corrección enviada a administración.'
          : 'Borrador guardado. Revisalo antes de confirmar.',
      );
    });
  };
  modal.showModal();
}
