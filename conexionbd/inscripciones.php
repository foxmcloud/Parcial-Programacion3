<?php
class Inscripciones {
    private $base;
    private $documentos;
    private $comprobantes;


    function __construct($basedatos, $documentos, $comprobantes) {
        $this->base = $basedatos;
        $this->documentos = $documentos;
        $this->comprobantes = $comprobantes;
    }

    public function obtenerInscripcionPorUsuario($idUsuario, $bloquear = false){
        $sql = "SELECT * FROM inscripciones
                WHERE ID_USUARIO_FK = ?";

        if ($bloquear) {
            $sql .= ' FOR UPDATE';
        }

        return $this->base->obtenerRegistro($sql, [$idUsuario]);
    }

    public function obtenerInscripcionPorId($idInscripcion){

        $sql = "SELECT i.*, u.USUARIO FROM inscripciones i
                INNER JOIN usuario u
                ON u.ID_USUARIO = i.ID_USUARIO_FK
                WHERE i.ESTADO = 1
                AND i.ID_INSCRIPCION = ?";

        $inscripcion = $this->base->obtenerRegistro(
            $sql,
            [$idInscripcion]
        );

        if (!$inscripcion) {
            throw new Problema( "Inscripcion no encontrada", 404);
        }

        return $inscripcion;
    }

    private function validarDatosInscripcion($datos) {
        $nombres = texto($datos['nombres'] ?? '', 80);
        $apellidos = texto($datos['apellidos'] ?? '', 80);
        $domicilio = texto($datos['domicilio'] ?? '', 80);
        $dni = texto($datos['dni'] ?? '', 8);
        $fechaNacimiento = texto($datos['fecha_nac'] ?? '',10);
        $carrera = texto($datos['carrera'] ?? '', 80);

        if(!preg_match('/^[0-9]{7,8}$/D', $dni)){
            throw new Problema("El DNI debe tener entre 7 y 8 numeros", 422);
        }

        if (!fechaValida($fechaNacimiento)){
            throw new Problema(("La fecha de nacimiento es incorrecta"), 422);
        }

        if ($fechaNacimiento > date('Y-m-d')) {
            throw new Problema("La fecha de nacimiento no puede ser futura", 422);
        }

        if (!in_array($carrera, CARRERAS, true)) {
            throw new Problema("La carrera seleccionada no es valida", 422);
        }

        return [$nombres, $apellidos, $domicilio, $dni, $fechaNacimiento, $carrera];

    }


    private function procesarArchivosInscripcion(callable $accion){

        $archivosNuevos = [];

        $archivosAnteriores = [];

        try {
            $this->base->ejecutarTransaccion(function () use ($accion,&$archivosNuevos,&$archivosAnteriores)
                                    {
                                        $accion($archivosNuevos,$archivosAnteriores);
                                    });
        } catch (Throwable $error) {
            Documentos::limpiar($archivosAnteriores);
        }

    }

    public function registrarInscripcion($idUsuario, $datos, $archivos){
        $datosValidados = $this->validarDatosInscripcion($datos);

        $this->procesarArchivosInscripcion(function (&$archivosNuevos, &$archivosAnteriores) use
                                                    ($idUsuario, $datosValidados, $archivos) {
            
            $inscripcion = $this->obtenerInscripcionPorUsuario($idUsuario);
            if($inscripcion){
                throw new Problema("El usuario ya posee obtenerRegistro inscripcion", 409);
            }

            $sql = "INSERT INTO inscripciones (NOMBRES,APELLIDOS,DOMICILIO,DNI,FECHA_NAC,CARRERA,ID_USUARIO_FK,CREATED_AT)
                        VALUES (?,?,?,?,?,?,?, NOW())";

            $parametros = array_merge(
                $datosValidados,
                [$idUsuario]
            );

            $this->base->escribir($sql, $parametros);

            $idInscripcion = $this->base->id();

            $this->documentos->guardar($idInscripcion, $archivos, $archivosNuevos, $archivosAnteriores);

        });
    }

    private function verificarVersionInscripcion($inscripcion, $version){
        if(!$inscripcion) {
            throw new Problema("No existe la inscripcion", 404);
        }

        if ((int)$inscripcion['VERSION_FILA'] !== $version){
            throw new Problema( "La inscripcion fue modificada, actualice la pagina", 409);
        }
    }

    public function modificarInscripcion($idUsuario, $datos, $archivos){
        $datosValidados = $this->validarDatosInscripcion($datos);
        $version = entero($datos['version'] ?? null);

        $this->procesarArchivosInscripcion(function (&$archivosNuevos, &$archivosAnteriores) use ($idUsuario, $datosValidados, $version, $archivos){
            //Obtiene y bloquea temporalmente la inscripcion.
            $inscripcion = $this->obtenerInscripcionPorId($idUsuario, true);
            //comprueba que se este utilizando la ultima version
            $this->verificarVersionInscripcion($inscripcion,$version);

            $observada = $inscripcion['Revision'] === 'Observada';

            if ((int)$inscripcion['ESTADO' === 1 && !$observada]){
                throw new Problema("No se permite modificar esta inscripcion", 403);
            }

            $idInscripcion = $inscripcion['ID_INSCRIPCION'];

            $corregida = 0;

            if ($observada) {
                $corregida = 1;
            }

            $sql = "UPDATE inscripciones SET NOMBRES = ?, APELLIDOS = ?, DOMICILIO = ?
                    DNI = ?, FECHA_NAC = ?, CARRERA = ?, CORREGIDA = ?, UPDATE_AT = NOW(),
                     VERSION_FILA = VERSION_FILA + 1 WHERE ID_INSCRIPCION = ? AND ID_USUARIO_FK = ? ";
                     
            $parametros = array_merge($datosValidados, [$corregida, $idInscripcion, $idUsuario]);

            $this->base->escribir($sql,$parametros);

            $this->documentos->guardar($idInscripcion, $archivos, $archivosNuevos, $archivosAnteriores);

        });
    }

    public function confirmarInscripcion($idUsuario, $version){
        $this->procesarArchivosInscripcion(function(&$archivosNuevos, &$archivosAnteriores) use ($idUsuario, $version){
            $inscripcion = $this->obtenerInscripcionPorUsuario($idUsuario, true);
            $this->verificarVersionInscripcion($inscripcion, $version);
        
            if ( (int)$inscripcion['ESTADO'] !== 0){
                throw new Problema("La inscripcion ya fue confirmada", 409);
            }

            $idInscripcion = $inscripcion['ID_INSCRIPCION'];

            $sql = "UPDATE inscripciones SET ESTADO = 1, REVISION = 'Pendiente', UPDATED_AT = NOW(),
                    VERSION_FILA = VERSION_FILA + 1 WHERE ID_INSCRIPCION = ? AND ID_USUARIO_FK = ?";

            $this->base->escribir($sql, [$idInscripcion, $idUsuario]);

            $inscripcionActualizada = $this->obtenerInscripcionPorUsuario($idUsuario);

            $this->comprobantes->generar($inscripcionActualizada, $archivosNuevos);
        });
    }

    public function obtenerHistorialInscripcion($idInscripcion){

        $sql = "SELECT h.*, u.USUARIO FROM historial h INNER JOIN usuarios u ON u.ID_USUARIO = h.admin
                WHERE h.inscripcion = ? ORDER BY h.fecha ASC, h.id ASC";

        return $this->base->obtenerRegistros($sql, [$idInscripcion]);
    }

    public function obtenerComprobanteInscripcion($idInscripcion){
        $sql = "SELECT ID_COMRPOBANTE FROM comprobantes WHERE ID_INSCRIPCION_FK = ? 
                ORDER BY ID_COMPROBANTE DESC LIMIT 1";

        return $this->base->obtenerRegistro($sql, [$idInscripcion]);
    }

    public function obtenerEstadosDisponiblesInscripcion($inscripcion){
        $estadoActual = $inscripcion['REVISION'];

        switch ($estadoActual){
            case 'Pendiente' : return ['Observada', 'Aprobada', 'Rechazada'];
            
            case 'Observada' : 
                //Comprueba si el alumno realizo la correccion
                if((int)$inscripcion['CORREGIDA'] === 1) {
                    return ['Pendiente', 'Rechazada'];
                }
                return ['Rechazada'];
            case 'Aprobada':
            case 'Rechazada':

                //son estados finales
                return [];
            default:
                return [];
        }
    }

    private function validarCambioEstadoInscripcion($inscripcion, $nuevoEstado, $motivo){
        $estadosDisponibles = $this->obtenerEstadosDisponiblesInscripcion($inscripcion);

        if (!in_array($nuevoEstado, $estadosDisponibles, true)){
            throw new Problema("El cambio de estado no esta permitido", 422);
        }

        if ($nuevoEstado === 'Observada' || $nuevoEstado === 'Rechazada'){
            if (trim($motivo) === '') {
                throw new Problema("Debe ingresar el motivo", 422);
            }
        }

        if ($nuevoEstado === "Aprobada") {
            $datos = array_change_key_case($inscripcion, CASE_LOWER);
            $datos['fecha_nac'] == substr($datos['fecha_nac'], 0 , 10);
            $this->validarDatosInscripcion($datos);
            $this->documentos->exigirCompletos($inscripcion['ID_INSCRIPCION']);
        }

    }

    public function cambiarEstadoInscripcion($idInscripcion, $version, $nuevoEstado, $motivo, $idAdministrador){
        $this->base->ejecutarTransaccion(function () use ($idInscripcion, $version, $nuevoEstado, $motivo, $idAdministrador){
                $inscripcion = $this->obtenerInscripcionPorId($idInscripcion);
                $this->verificarVersionInscripcion($inscripcion, $version);
                $this->validarCambioEstadoInscripcion($inscripcion,$nuevoEstado,$motivo);
                $estadoAnterior = $inscripcion['REVISION'];

                //Actualiza el estado de la inscripcion

                $sql = "UPDATE inscripciones  SET REVISION = ?, CORREGIDA = 0, VERSION_FILA = VERSION_FILA + 1,
                        UPDATED_AT = NOW(), WHERE ID_INSCRIPCION = ? AND VERSION_FILA = ? AND ESTADO = 1";

                $parametros = [$nuevoEstado,$idInscripcion, $version];

                $obtenerRegistrosAfectadas = $this->base->escribir($sql,$parametros);

                //Evita sobreescibir camio de otro administrador
                if ($obtenerRegistrosAfectadas !== 1){
                    throw new Problema("Otro administrador modifico la inscripcion", 409);
                }

                //Registra el cambio en el historial

                $sql = "INSERT INTO historial (INSCRIPCION, ANTERIOR, NUEVO, ADMIN, MOTIVO)
                        VALUES (?,?,?,?,?)";

                $parametros = [$idInscripcion, $estadoAnterior, $nuevoEstado, $idAdministrador, $motivo];

                $this->base->escribir($sql, $parametros);

                //Genera obtenerRegistro notificacion para el alumno.

                $idUsuario = $inscripcion['ID_USUARIO_FK'];

                $mensaje = "Inscripcion ".$idInscripcion. ". Estado ". $nuevoEstado . ". " . $motivo;

                $sql = "INSERT INTO notificaciones (usuario, inscripcion,mensaje,estado) VALUES (?,?,?,?)";

                $parametros = [$idUsuario, $idInscripcion, $mensaje, $nuevoEstado];

                $this->base->escribir($sql, $parametros);
            });
        }


    }


?>