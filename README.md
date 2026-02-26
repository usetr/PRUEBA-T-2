# Sistema de Gestión de Documentos

## Descripción
CRUD sencillo para el registro de documentos con generación automática de códigos únicos.

## Credenciales de Acceso

- **Usuario:** admin
- **Contraseña:** admin123

## Requisitos

- PHP 7.0 o superior
- MySQL 5.6 o superior
- Servidor web (Apache/Nginx)

## Instalación

### 1. Configurar la base de datos

1. Inicie MySQL
2. Ejecute el script de base de datos:

```bash
mysql -u root -p < database/schema.sql
```

O importe el archivo `database/schema.sql` desde phpMyAdmin.

### 2. Configurar la conexión a la base de datos

Edite el archivo `config/database.php` y ajuste las credenciales si es necesario:

```php
private static $host = 'localhost';
private static $dbname = 'documentos_db';
private static $username = 'root';
private static $password = ''; // Su contraseña de MySQL
```

### 3. Configurar el servidor web

#### Opción A: XAMPP/WAMP
1. Copie los archivos a `htdocs/pruebaa` o `www/pruebaa`
2. Configure el archivo `config/config.php` si el BASE_PATH necesita ajuste

#### Opción B: Servidor personalizado
Configure su servidor para que el directorio raíz apunte a la carpeta `public/`.

### 4. Acceder a la aplicación

Abra su navegador y visite:
```
http://localhost/pruebaa/public/
```

## Estructura del Proyecto

```
pruebaa/
├── config/
│   ├── config.php      # Configuración de la aplicación
│   └── database.php    # Conexión a la base de datos
├── controllers/
│   ├── AuthController.php       # Controlador de autenticación
│   └── DocumentoController.php  # Controlador de documentos
├── models/
│   ├── Documento.php    # Modelo de documento
│   ├── Proceso.php      # Modelo de proceso
│   └── TipoDocumento.php # Modelo de tipo de documento
├── views/
│   ├── auth/
│   │   └── login.php    # Vista de login
│   ├── documentos/
│   │   ├── create.php   # Vista crear documento
│   │   ├── edit.php    # Vista editar documento
│   │   └── index.php   # Vista lista de documentos
│   └── layout/
│       ├── header.php   # Encabezado HTML
│       └── footer.php   # Pie de página HTML
├── database/
│   └── schema.sql       # Esquema de base de datos
├── public/
│   └── index.php        # Punto de entrada
└── README.md            # Este archivo
```

## Características

- **Login/Logout:** Autenticación de usuarios
- **Listar documentos:** Tabla con todos los registros
- **Buscar:** Búsqueda por nombre, código, tipo o proceso
- **Crear:** Agregar nuevos documentos
- **Editar:** Modificar documentos existentes
- **Eliminar:** Borrar documentos
- **Código automático:** Generación de códigos únicos en formato `TIP_PREFIJO-PRO_PREFIJO-#`

## Generación de Códigos

El código se genera automáticamente con el formato:
```
[TIP_PREFIJO]-[PRO_PREFIJO]-[CONSECUTIVO]
```

Ejemplo: `INS-ING-1` (Instructivo de Ingeniería #1)

El consecutivo es único para cada combinación de Tipo de Documento y Proceso.

## Tecnologías Utilizadas

- PHP 7.0+ (POO)
- MySQL
- PDO para acceso a datos
- MVC Architecture
- Principios SOLID
- UTF-8

## Notas

- Los datos de procesos y tipos de documento vienen precargados
- La sesión expira después de 1 hora de inactividad
- Los datos se almacenan con codificación UTF-8
