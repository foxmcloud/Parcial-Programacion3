'use strict';
const app = document.querySelector('#app'),
  modal = document.querySelector('#dialogo');
let sesion,
  aviso,
  ocupado = false;
const $ = (selector, base = document) => base.querySelector(selector);
// Todo texto que venga de un usuario o de MySQL se escapa antes de armar el HTML.
const h = (valor) =>
  String(valor ?? '').replace(
    /[&<>"']/g,
    (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' })[c],
  );
const fecha = (f, hora = false) =>
  f ? f.slice(0, 10).split('-').reverse().join('/') + (hora ? ' · ' + f.slice(11, 16) : '') : '—';
const opciones = (lista, valor) =>
  lista.map((x) => `<option ${x === valor ? 'selected' : ''}>${h(x)}</option>`).join('');
const marca =
  '<span class="marca"><img width="38" height="38" src="img/marca.svg" alt="">CENT 35</span>';
const trazos = {
  salir: 'M10 3H4v18h6 M9 12h12m-5-5 5 5-5 5',
  flecha: 'M4 12h16m-6-6 6 6-6 6',
  buscar: 'M18 10a7.5 7.5 0 1 1-15 0 7.5 7.5 0 0 1 15 0M16 16l5 5',
  bajar: 'M12 3v12m-5-5 5 5 5-5M4 16v5h16v-5',
  cerrar: 'M5 5l14 14M19 5 5 19',
  lista: 'M8 4h13M8 12h13M8 20h13M3 4h.5M3 12h.5M3 20h.5',
  grafico: 'M4 20V10m8 10V4m8 16v-7',
  correo: 'M2 5h20v15H2zM2 6l10 8L22 6',
  llave: 'M5 10h14v11H5zM8 10V7a4 4 0 0 1 8 0v3m-4 5v2',
  ok: 'M21 12a9 9 0 1 1-18 0 9 9 0 1 1 18 0M8 12l3 3 5-6',
  reloj: 'M21 12a9 9 0 1 1-18 0 9 9 0 1 1 18 0M12 7v5l3 2',
  ficha: 'M5 2h10l5 5v15H5zM14 2v6h6m-11 5h7m-7 4h5',
  ojo: 'M2 12Q12-3 22 12Q12 27 2 12M15 12a3 3 0 1 1-6 0 3 3 0 1 1 6 0',
  editar: 'M4 16 17 3l4 4L8 20l-5 1zM14 6l4 4',
  siguiente: 'M9 6l6 6-6 6',
  alerta: 'M21 12a9 9 0 1 1-18 0 9 9 0 1 1 18 0M12 7v6m0 3v.3',
  filtro: 'M3 7h4m4 0h10M7 5h4v4H7zM3 17h10m4 0h4m-8-2h4v4h-4z',
};
function icono(k) {
  return `<svg viewBox="0 0 24 24" aria-hidden="true"><path d="${trazos[k]}"/></svg>`;
}
function estado(e) {
  return `<span class="estado ${h(e)}">${h(e)}</span>`;
}
function anunciar(texto, error = false) {
  const m = $('#mensaje');
  clearTimeout(aviso);
  m.hidden = false;
  m.textContent = texto;
  m.className = error ? 'error' : '';
  aviso = setTimeout(() => (m.hidden = true), 5500);
}
function fallo(e) {
  const lugar = modal.open ? $('.error', modal) : $('#error');
  if (lugar) {
    lugar.hidden = false;
    lugar.textContent = e.message;
    lugar.scrollIntoView({ block: 'nearest' });
  } else anunciar(e.message, true);
}
async function pedir(url, datos = null, archivo = false) {
  const config = { cache: 'no-store' };
  if (datos) {
    const fd = datos instanceof FormData ? datos : new URLSearchParams(datos);
    fd.set('csrf', sesion.csrf);
    Object.assign(config, { method: 'POST', body: fd });
  }
  let r;
  try {
    r = await fetch(url, config);
  } catch {
    throw Error('Se cortó la conexión. Volvé a intentar.');
  }
  if (r.status === 204) return;
  if (archivo && r.ok) return r.blob();
  const info = await r.json().catch(() => null);
  if (!r.ok || !info) {
    if (r.status === 401 && url !== 'usuarios/logincheck.php') {
      modal.close();
      if (url === 'sesion.php') return pedir('sesion.php');
      else await iniciar();
    }
    throw Error(
      (info?.error || 'No se pudo completar la solicitud.') +
        (info?.referencia ? ' Ref. ' + info.referencia : ''),
    );
  }
  return info;
}
async function descargar(ruta, nombre) {
  const archivo = await pedir(ruta, null, true);
  const enlace = document.createElement('a');
  enlace.href = URL.createObjectURL(archivo);
  enlace.download = nombre;
  enlace.click();
  setTimeout(() => URL.revokeObjectURL(enlace.href), 30000);
}
async function ejecutar(fn) {
  if (ocupado) return;
  ocupado = true;
  const zona = modal.open ? modal : app;
  zona.setAttribute('aria-busy', 'true');
  const error = $('.error', zona);
  if (error) error.hidden = true;
  try {
    await fn();
  } catch (e) {
    fallo(e);
  } finally {
    ocupado = false;
    zona.removeAttribute('aria-busy');
  }
}
function acceso(registro = false, correo = '') {
  app.innerHTML = `<main class="acceso">
 <div class="acceso-caja">
 <div class="institucion">${marca}<span>Portal de inscripciones</span></div>
 <section class="entrada"><form id="acceso">
 <h1>${registro ? 'Crear cuenta' : 'Iniciar sesión'}</h1>
 <p>${registro ? 'Registrate como estudiante para iniciar tu inscripción.' : 'Ingresá con tu correo y contraseña para continuar.'}</p>
 <label>Correo electrónico<span class="campo">${icono('correo')}<input required type="email" maxlength="50" autocomplete="email" name="email" value="${h(correo)}" placeholder="nombre@ejemplo.com"></span></label>
 <label>Contraseña<span class="campo">${icono('llave')}<input required type="password" autocomplete="${registro ? 'new' : 'current'}-password" name="password" placeholder="${registro ? 'Mínimo 8 caracteres' : 'Tu contraseña'}" ${registro ? 'minlength="8" maxlength="72"' : ''}><button class="icon" type="button" id="ver" aria-label="Mostrar contraseña">${icono('ojo')}</button></span></label>
 ${registro ? '<label>Repetí la contraseña<input type="password" required name="passwordr" autocomplete="new-password"></label>' : ''}
 <p id="error" class="error" role="alert" hidden></p>
 <button class="ancho">${registro ? 'Registrarme' : 'Ingresar'} ${icono('flecha')}</button>
 <div class="alternar">${registro ? '¿Ya tenés cuenta?' : '¿Primera vez acá?'} <button class="texto" id="alternar" type="button">${registro ? 'Iniciar sesión' : 'Crear cuenta'}</button></div>
 </form></section></div></main>`;
  const form = $('#acceso');
  $('#ver').onclick = () => {
    const ver = form.password.type === 'password';
    form.password.type = ver ? 'text' : 'password';
    $('#ver').setAttribute('aria-label', ver ? 'Ocultar contraseña' : 'Mostrar contraseña');
  };
  $('#alternar').onclick = () => acceso(!registro, form.email.value);
  form.onsubmit = (e) => {
    e.preventDefault();
    ejecutar(async () => {
      if (registro && form.password.value !== form.passwordr.value)
        throw Error('Las contraseñas no coinciden.');
      await pedir(
        registro ? 'usuarios/Registroinsert.php' : 'usuarios/logincheck.php',
        new FormData(form),
      );
      if (registro) {
        acceso(false, form.email.value);
        anunciar('Cuenta creada. Ya podés iniciar sesión.');
      } else await iniciar();
    });
  };
}
function cabecera(admin) {
  app.innerHTML = `<header><div class="contenedor barra">${marca}
 <span class="separador"></span><strong>${admin ? 'Administración' : 'Estudiantes'}</strong>
 <div class="cuenta"><span class="avatar">${h(sesion.email[0].toUpperCase())}</span><span>${h(sesion.email)}</span></div>
 <button id="salir" class="suave">${icono('salir')} Salir</button></div></header>
 <main class="contenedor"><p id="error" class="error" role="alert" hidden></p><div id="vista"></div></main>
 <footer class="contenedor">CENT 35 &nbsp; / &nbsp; Portal de inscripciones</footer>`;
  $('#salir').onclick = () =>
    ejecutar(async () => {
      await pedir('salir.php', {});
      location.replace('index.php');
    });
}
function ficha(i, docs, comprobante) {
  const items = {
    DNI: i.DNI,
    'Fecha de nacimiento': fecha(i.FECHA_NAC),
    Domicilio: i.DOMICILIO,
    Carrera: i.CARRERA,
    Presentación: fecha(i.PRESENTADA_AT, true),
  };
  if (i.USUARIO) items.Correo = i.USUARIO;
  return `<dl>${Object.entries(items)
    .map(([k, v]) => `<div><dt>${k}</dt><dd>${h(v)}</dd></div>`)
    .join('')}</dl>
 <h3>Documentación</h3><div class="archivos">${['dni', 'titulo']
   .map((tipo) => {
     const doc = docs.find((d) => d.TIPO === tipo),
       nombre = tipo === 'dni' ? 'DNI' : 'Título';
     return doc
       ? `<button class="suave" data-url="archivo.php?tipo=doc&amp;id=${+doc.ID_DOCUMENTO}" data-nombre="${h(doc.NOMBRE)}">${icono('bajar')}${nombre}</button>`
       : `<span class="falta">Falta ${nombre.toLowerCase() === 'dni' ? 'el DNI' : 'el título'}</span>`;
   })
   .join(
     '',
   )}${comprobante ? `<button class="suave" data-url="archivo.php?tipo=pdf&amp;id=${+comprobante.ID_COMPROBANTE}" data-nombre="comprobante.pdf">${icono('bajar')} Comprobante</button>` : ''}</div>`;
}
document.addEventListener('click', (e) => {
  const btn = e.target.closest('[data-url]');
  if (btn) ejecutar(() => descargar(btn.dataset.url, btn.dataset.nombre));
});
async function iniciar() {
  sesion = await pedir('sesion.php');
  if (!sesion.rol) {
    const registro = new URLSearchParams(location.search).has('registro');
    history.replaceState(null, '', 'index.php');
    return acceso(registro);
  }
  const formulario = new URLSearchParams(location.search).get('formulario');
  history.replaceState(null, '', sesion.rol === 3 ? 'home_docadmin.php' : 'home_alumno.php');
  cabecera(sesion.rol === 3);
  if (sesion.rol === 3) await panelAdministrador();
  else await panelAlumno(formulario);
}
window.addEventListener('DOMContentLoaded', () =>
  ejecutar(async () => {
    try {
      await iniciar();
    } catch (e) {
      app.innerHTML =
        '<main class="carga"><p id="error" class="error"></p><button>Reintentar</button></main>';
      $('button', app).onclick = () => location.reload();
      throw e;
    }
  }),
);
