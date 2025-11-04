# Clínica Salus - Sistema de Gestión

## 📋 **Estructura del Proyecto Organizada**

### 🗂️ **Estructura de Directorios**

```
ClinicaSalus/
├── coneccion/              # Conexión centralizada a BD
│   └── conexion.php       # Función conectarBD() y clase Conexion
├── controller/            # Controladores (lógica de negocio)
│   ├── login.controller.php
│   ├── gestion_*.controller.php
│   └── paciente_controller_turnos.php
├── model/                 # Modelos de datos
│   ├── usuario.php        # Modelo principal de usuarios
│   ├── autenticacion.php  # Sistema de autenticación
│   ├── gestion.*.php      # Modelos de gestión CRUD
│   └── *.php              # Otros modelos específicos
├── view/                  # Vistas (interfaz de usuario)
│   ├── menus/             # Menús de navegación
│   ├── gestion/           # Páginas de administración
│   └── *.php              # Otras vistas
├── ClinicaSalus.sql       # Base de datos completa
└── README.md              # Esta documentación
```

## 🗃️ **Base de Datos - Clínica Salus**

### **Tablas Principales:**

#### **1. usuario** - Usuarios del sistema
- **cod_usu**: ID único (AUTO_INCREMENT)
- **nom_usu, ape_usu**: Nombre y apellido
- **numId_usu**: Número de identificación (único)
- **cod_tiid**: Tipo de identificación (FK)
- **cor_usu**: Correo electrónico (único)
- **cod_rol**: Rol del usuario (FK)
- **cod_est**: Estado del usuario (FK)
- **con_usu**: Contraseña (encriptada con bcrypt)

#### **2. turnos** - Turnos médicos
- **cod_tur**: ID único (AUTO_INCREMENT)
- **cod_ser**: Servicio médico (FK)
- **cod_usu**: Paciente (FK)
- **cod_med**: Médico asignado (FK, puede ser NULL)
- **fecha_tur, hora_tur**: Fecha y hora del turno
- **estado_tur**: Estado del turno (ENUM)
- **fecha_creacion**: Timestamp automático

#### **3. servicios** - Servicios médicos
- **cod_ser**: ID único (AUTO_INCREMENT)
- **nom_ser**: Nombre del servicio
- **des_ser**: Descripción
- **mod_ser**: Modalidad (Presencial/Virtual)

#### **4. rol** - Roles de usuario
- **cod_rol**: ID único (AUTO_INCREMENT)
- **nom_rol**: Nombre del rol
- **des_rol**: Descripción del rol

#### **5. tipoidentificacion** - Tipos de ID
- **cod_tiid**: ID único (AUTO_INCREMENT)
- **sigla_tiid**: Sigla (TI, CC, CE, PA)
- **nom_tiid**: Nombre completo

#### **6. estado** - Estados del sistema
- **cod_est**: ID único (AUTO_INCREMENT)
- **nom_est**: Nombre del estado
- **des_est**: Descripción

## 🔐 **Credenciales de Prueba**

| Usuario | Correo | Contraseña | Rol |
|---------|--------|------------|-----|
| Miguel Hernandez | miguel.h@clinicavitalis.com | `123Admin` | Administrador |
| Laura Gomez | laura.gomez@clinicavitalis.com | `docLaura` | Médico |
| Juan Pérez | juan@paciente.com | `contrasena` | Paciente |

## 🚀 **Características Implementadas**

### **✅ Seguridad:**
- Contraseñas encriptadas con bcrypt
- Validación de entradas en todos los formularios
- Protección contra inyección SQL
- Sistema de autenticación seguro

### **✅ Integridad de Datos:**
- Claves foráneas con acciones CASCADE/SET NULL
- Índices optimizados para consultas frecuentes
- Validaciones de unicidad
- Borrado lógico (soft delete) para usuarios

### **✅ Funcionalidades:**
- Sistema CRUD completo para todas las entidades
- Gestión de turnos con verificación de disponibilidad
- Procedimientos almacenados seguros
- Manejo de errores robusto

## 📝 **Notas de Instalación**

1. **Crear la base de datos:**
   ```sql
   SOURCE ClinicaSalus.sql;
   ```

2. **Configurar conexión:**
   - El archivo `coneccion/conexion.php` ya está configurado
   - Usuario: root
   - Base de datos: Clinica_Salus

3. **Probar el sistema:**
   - Acceder con las credenciales de prueba
   - Verificar que todas las funciones CRUD operen correctamente

## 🔧 **Mantenimiento**

### **Archivos de Conexión:**
- **ÚNICO archivo de conexión:** `coneccion/conexion.php`
- **Función principal:** `conectarBD()`
- **Clase alternativa:** `Conexion` (para uso avanzado)

### **Convenciones de Nombres:**
- Modelos: `gestion.nombre_tabla.php`
- Controladores: `gestion_nombre.controller.php`
- Vistas: Ubicadas en `view/` con estructura lógica

## 📞 **Soporte**

Para problemas o mejoras, revisar:
1. Archivo de conexión en `coneccion/conexion.php`
2. Procedimientos almacenados en `ClinicaSalus.sql`
3. Modelos específicos según la funcionalidad requerida

---
**Última actualización:** Organización completa y corrección de errores
