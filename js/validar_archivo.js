const inputArchivos = document.getElementById('formFileMultiple');
const archivosError = document.getElementById('archivosError');
const btnEnviar = document.getElementById('btn-submit');

const extensionesPermitidas = ['pdf', 'jpg', 'jpeg', 'png'];
const maxSizeBytes = 5 * 1024 * 1024; // 5 MB

inputArchivos.addEventListener('change', function () {

  inputArchivos.classList.remove('is-invalid', 'is-valid');
  archivosError.innerHTML = '';
  btnEnviar.disabled = false; // botón habilitado por defecto

  const archivos = inputArchivos.files;

  // Si no selecciona nada → no tocar botón
  if (archivos.length === 0) return;

  let errores = [];

  // Recorrer cada archivo seleccionado
  for (let i = 0; i < archivos.length; i++) {
    let archivo = archivos[i];
    let nombre = archivo.name;
    let size = archivo.size;
    let extension = nombre.split('.').pop().toLowerCase();

    // Validar extensión
    if (!extensionesPermitidas.includes(extension)) {
      errores.push(`"${nombre}" → extensión no permitida (.${extension}).`);
    }

    // Validar tamaño
    if (size > maxSizeBytes) {
      const sizeMB = (size / (1024 * 1024)).toFixed(2);
      errores.push(`"${nombre}" → pesa ${sizeMB} MB, máximo permitido 5 MB.`);
    }
  }

  // Si hubo errores → marcar rojo y bloquear botón
  if (errores.length > 0) {
    inputArchivos.classList.add('is-invalid');
    archivosError.innerHTML = errores.join("<br>");
    btnEnviar.disabled = true;
    return;
  }

  // Todo válido → habilitar y marcar verde
  inputArchivos.classList.add('is-valid');
  btnEnviar.disabled = false;
});

