<?php
// CRÍTICO: Corregir la ruta. Usar ruta relativa desde el directorio actual
require_once __DIR__ . "/../coneccion/conexion.php";

class Usuario {

    // --- CREATE Operation ---

    /**
     * Agrega un nuevo usuario a la base de datos.
     * * @param string $nombre Nombre del usuario.
     * @param string $apellido Apellido del usuario.
     * @param string $numId Número de identificación.
     * @param string $correo Correo electrónico.
     * @param string $telefono Teléfono.
     * @param string $direccion Dirección.
     * @param string $fechaNacimiento Fecha de nacimiento (YYYY-MM-DD).
     * @param int $rolCodigo Código del rol (FK).
     * @param string $contrasena Contraseña (debe ser hasheada antes de llamar a esta función).
     * @param int $tipoId Código del tipo de identificación (FK).
     * @param int $estadoCodigo Código del estado (FK).
     * @return bool True si se agregó, false si hubo error.
     */
    public static function agregar(
        string $nombre, 
        string $apellido, 
        string $numId, 
        string $correo, 
        string $telefono, 
        string $direccion, 
        string $fechaNacimiento, 
        int $rolCodigo, 
        string $contrasena, 
        int $tipoId, 
        int $estadoCodigo
    ): bool {
        $conexion = conectarBD();
        
        // Asumiendo que cod_rol, cod_tiid y cod_est son INT (i) y lo demás son STRING (s).
        $sql = "INSERT INTO usuario (nom_usu, ape_usu, numId_usu, cor_usu, tel_usu, dir_usu, fechaNa_usu, cod_rol, con_usu, cod_tiid, cod_est)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conexion->prepare($sql);
        
        if ($stmt === false) {
             error_log("Error de preparación en agregar usuario: " . $conexion->error);
             $conexion->close();
             return false;
        }

        // Tipo de bind: s (x7), i (rol), s (contrasena), i (tipoId), i (estadoCodigo) => sssssssisii
        $stmt->bind_param("sssssssiisi", 
            $nombre, $apellido, $numId, $correo, $telefono, $direccion, $fechaNacimiento, 
            $rolCodigo, $contrasena, $tipoId, $estadoCodigo
        );

        $resultado = $stmt->execute();
        $stmt->close();
        $conexion->close();
        return $resultado;
    }

    /**
     * Verifica si un usuario ya existe por número de identificación o correo.
     * @param string $numId Número de identificación.
     * @param string $correo Correo electrónico.
     * @return bool True si existe, false si no.
     */
    public static function verificarExistencia(string $numId, string $correo): bool {
        $conexion = conectarBD();
        $stmt = $conexion->prepare("SELECT cod_usu FROM usuario WHERE numId_usu = ? OR cor_usu = ?");

        if ($stmt === false) {
             error_log("Error de preparación en verificar existencia: " . $conexion->error);
             $conexion->close();
             return false;
        }

        $stmt->bind_param("ss", $numId, $correo);
        $stmt->execute();
        $resultado = $stmt->get_result();
        $existe = $resultado->num_rows > 0;
        $stmt->close();
        $conexion->close();
        return $existe;
    }

    // --- READ Operations (MODIFICADO para seguridad) ---

    /**
     * Lista usuarios con filtros de búsqueda y rol. Refactorizado para usar Prepared Statements.
     * @param string|null $busqueda Texto a buscar.
     * @param array $roles Array de códigos de rol (enteros) para filtrar.
     * @return array Lista de usuarios.
     */
    public static function listar(string $busqueda = null, array $roles = []): array {
        $conexion = conectarBD();
        $usuarios = [];
        $sql = "SELECT
                     usu.cod_usu, usu.nom_usu, usu.ape_usu, usu.numId_usu, usu.cor_usu, usu.tel_usu, usu.dir_usu, usu.fechaNa_usu,
                     tiid.nom_tiid AS nom_tipo_identificacion,
                     rol.nom_rol,
                     est.nom_est
                 FROM
                     usuario usu
                 INNER JOIN rol ON usu.cod_rol = rol.cod_rol
                 INNER JOIN estado est ON usu.cod_est = est.cod_est
                 LEFT JOIN tipoidentificacion tiid ON usu.cod_tiid = tiid.cod_tiid
                 WHERE 1 = 1"; 

        $condiciones = [];
        $parametros = [];
        $tipos = "";

        // 1. Filtro de búsqueda (usando prepared statements)
        if ($busqueda) {
            $condiciones[] = "(usu.nom_usu LIKE ? OR usu.ape_usu LIKE ? OR usu.numId_usu LIKE ? OR usu.cor_usu LIKE ?)";
            $like_busqueda = "%" . $busqueda . "%";
            // Repetimos el parámetro 4 veces
            $parametros[] = $like_busqueda;
            $parametros[] = $like_busqueda;
            $parametros[] = $like_busqueda;
            $parametros[] = $like_busqueda;
            $tipos .= "ssss";
        }

        // 2. Filtro por roles (usando prepared statements dinámicos)
        if (!empty($roles)) {
            // Crear una cadena de placeholders: ?, ?, ?
            $placeholders = implode(',', array_fill(0, count($roles), '?'));
            $condiciones[] = "usu.cod_rol IN ($placeholders)";
            
            foreach ($roles as $rol_id) {
                // Forzar a entero para seguridad
                $parametros[] = (int) $rol_id;
                $tipos .= "i";
            }
        }

        if (!empty($condiciones)) {
            $sql .= " AND " . implode(" AND ", $condiciones);
        }

        $sql .= " ORDER BY usu.nom_usu ASC";

        $stmt = $conexion->prepare($sql);
        
        if ($stmt === false) {
             error_log("Error de preparación en listar usuarios: " . $conexion->error);
             $conexion->close();
             return [];
        }

        if (!empty($parametros)) {
            // Usamos '...' (spread operator) para pasar los parámetros y sus tipos
            $stmt->bind_param($tipos, ...$parametros);
        }

        $stmt->execute();
        $resultado = $stmt->get_result();

        while ($fila = $resultado->fetch_assoc()) {
            $usuarios[] = $fila;
        }

        $stmt->close();
        $conexion->close();
        return $usuarios;
    }

    /**
     * Obtiene un usuario por su código ID.
     * @param int $id Código del usuario.
     * @return array|null Datos del usuario o null si no se encuentra.
     */
    public static function obtenerPorId(int $id): ?array {
        $conexion = conectarBD();
        $sql = "SELECT
                    u.cod_usu, u.nom_usu, u.ape_usu, u.numId_usu, u.cor_usu, u.tel_usu, u.dir_usu, u.fechaNa_usu, 
                    u.cod_tiid, ti.nom_tiid AS nom_tipo_identificacion,
                    u.cod_rol, r.nom_rol,
                    u.cod_est, es.nom_est AS nom_estado,
                    u.con_usu
                FROM usuario u
                LEFT JOIN tipoidentificacion ti ON u.cod_tiid = ti.cod_tiid
                LEFT JOIN rol r ON u.cod_rol = r.cod_rol
                LEFT JOIN estado es ON u.cod_est = es.cod_est
                WHERE u.cod_usu = ?";
        
        $stmt = $conexion->prepare($sql);
        
        if ($stmt === false) {
             error_log("Error de preparación en obtenerPorId usuario: " . $conexion->error);
             $conexion->close();
             return null;
        }
        
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $resultado = $stmt->get_result();
        $usuario = $resultado->fetch_assoc();
        $stmt->close();
        $conexion->close();
        return $usuario;
    }

    // --- UPDATE Operation ---

    /**
     * Edita los datos de un usuario existente.
     * @param int $id Código del usuario a editar.
     * @param string $nombre Nuevo nombre.
     * @param string $apellido Nuevo apellido.
     * @param string $numId Nuevo número de identificación.
     * @param string $correo Nuevo correo electrónico.
     * @param string|null $telefono Nuevo teléfono.
     * @param string|null $direccion Nueva dirección.
     * @param string|null $fechaNacimiento Nueva fecha de nacimiento (YYYY-MM-DD).
     * @param int $rolCodigo Nuevo código de rol (FK).
     * @param string|null $contrasena Nueva contraseña (debe ser hasheada antes, null para mantener la actual).
     * @param int $tipoId Nuevo código del tipo de identificación (FK).
     * @param int $estadoCodigo Nuevo código del estado (FK).
     * @return bool True si se editó, false si hubo error.
     */
    public static function editar(
        int $id,
        string $nombre,
        string $apellido,
        string $numId,
        string $correo,
        ?string $telefono,
        ?string $direccion,
        ?string $fechaNacimiento,
        int $rolCodigo,
        ?string $contrasena,
        int $tipoId,
        int $estadoCodigo
    ): bool {
        $conexion = conectarBD();

        // Construir la consulta SQL dinámicamente basado en si se proporciona contraseña
        if ($contrasena === null) {
            // Obtener la contraseña actual
            $usuario_actual = self::obtenerPorId($id);
            $contrasena_actual = $usuario_actual ? $usuario_actual['con_usu'] : null;

            $sql = "UPDATE usuario
                    SET nom_usu = ?,
                        ape_usu = ?,
                        numId_usu = ?,
                        cor_usu = ?,
                        tel_usu = ?,
                        dir_usu = ?,
                        fechaNa_usu = ?,
                        cod_rol = ?,
                        cod_tiid = ?,
                        cod_est = ?
                    WHERE cod_usu = ?";

            $stmt = $conexion->prepare($sql);

            if ($stmt === false) {
                 error_log("Error de preparación en editar usuario (sin contraseña): " . $conexion->error);
                 $conexion->close();
                 return false;
            }

            // Tipo de bind: s (x7), i (rol), i (tipoId), i (estadoCodigo), i (id) => ssssssssiiii
            $stmt->bind_param("sssssssiiii",
                $nombre, $apellido, $numId, $correo, $telefono, $direccion, $fechaNacimiento,
                $rolCodigo, $tipoId, $estadoCodigo, $id
            );
        } else {
            // Si se proporciona nueva contraseña, actualizarla también
            $sql = "UPDATE usuario
                    SET nom_usu = ?,
                        ape_usu = ?,
                        numId_usu = ?,
                        cor_usu = ?,
                        tel_usu = ?,
                        dir_usu = ?,
                        fechaNa_usu = ?,
                        cod_rol = ?,
                        con_usu = ?,
                        cod_tiid = ?,
                        cod_est = ?
                    WHERE cod_usu = ?";

            $stmt = $conexion->prepare($sql);

            if ($stmt === false) {
                 error_log("Error de preparación en editar usuario (con contraseña): " . $conexion->error);
                 $conexion->close();
                 return false;
            }

            // Tipo de bind: s (x7), i (rol), s (contrasena), i (tipoId), i (estadoCodigo), i (id) => sssssssisiii
            $stmt->bind_param("sssssssisiii",
                $nombre, $apellido, $numId, $correo, $telefono, $direccion, $fechaNacimiento,
                $rolCodigo, $contrasena, $tipoId, $estadoCodigo, $id
            );
        }

        $resultado = $stmt->execute();
        $stmt->close();
        $conexion->close();
        return $resultado;
    }

    // --- DELETE Operation ---

    /**
     * Elimina un usuario por su código ID.
     * @param int $id Código del usuario a eliminar.
     * @return bool True si se eliminó, false si hubo error (ej. FK constraint).
     */
    public static function eliminar(int $id): bool {
        $conexion = conectarBD();
        $stmt = $conexion->prepare("DELETE FROM usuario WHERE cod_usu = ?");
        
        if ($stmt === false) {
             error_log("Error de preparación en eliminar usuario: " . $conexion->error);
             $conexion->close();
             return false;
        }

        $stmt->bind_param("i", $id);
        $resultado = $stmt->execute();
        $stmt->close();
        $conexion->close();
        return $resultado;
    }
}
?>
