'use strict';
// Esta validación da una respuesta rápida. PHP vuelve a controlar el archivo real.
function validarArchivos(datos) {
  for (const valor of datos.values()) {
    if (
      valor instanceof File &&
      valor.name &&
      (valor.size > 5242880 || !valor.size || !/\.(png|jpe?g|pdf)$/i.test(valor.name))
    )
      throw Error('Seleccioná un PDF, JPG o PNG de hasta 5 MB.');
  }
}
