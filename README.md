# HOSPEDAJE GLORY'S
## Sistema de Gestión Hotelera - Evaluación Integral

### Datos académicos

- Institución: ISIL
- Curso: Programación Web Básica
- Evaluación: Evaluación Integral - Escenario B
- Estudiante: Torres Condori Flor de Venus
- Proyecto: Sistema de Gestión Hotelera Glory's
- Año: 2026

---

## 1. Descripción del proyecto

El Sistema de Gestión Hotelera Glory's es una aplicación
web administrativa desarrollada para facilitar la gestión
de habitaciones, categorías, huéspedes, reservas, pagos
y servicios adicionales de un establecimiento hotelero.

El sistema utiliza PHP, SQL Server, una arquitectura MVC
y una API REST para realizar operaciones de consulta,
registro, actualización y eliminación de información.

El proyecto integra los conocimientos adquiridos durante
el curso de Programación Web Básica.

## 2. Objetivos

### Objetivo general

Desarrollar un sistema web administrativo conectado a
una base de datos SQL Server para gestionar la
información del hospedaje Glory's.

### Objetivos específicos

- Implementar una arquitectura MVC.
- Establecer la conexión entre PHP y SQL Server.
- Implementar operaciones CRUD.
- Desarrollar una API REST.
- Implementar autenticación administrativa.
- Validar los servicios mediante Postman.
- Verificar la información almacenada en SQL Server.

## 3. Tecnologías utilizadas

| Tecnología | Aplicación |
|---|---|
| HTML5 | Estructura de la interfaz web |
| CSS3 | Diseño y presentación visual |
| JavaScript | Interactividad y consumo de API |
| PHP 8.0.30 | Programación del servidor |
| SQL Server | Gestión de base de datos |
| PDO_SQLSRV | Conexión PHP con SQL Server |
| MVC | Organización de la aplicación |
| API REST | Comunicación cliente-servidor |
| JSON | Intercambio de información |
| Postman | Pruebas de servicios REST |
| Visual Studio Code | Desarrollo del proyecto |
| Git y GitHub | Control de versiones y publicación |

Se incorporó una adaptación de compatibilidad para la
función array_is_list(), debido a que el entorno local
utiliza PHP 8.0.30.

## 4. Arquitectura MVC

El proyecto utiliza el patrón Modelo-Vista-Controlador.

- Modelo: administra el acceso a la información.
- Vista: presenta la interfaz gráfica al usuario.
- Controlador: procesa las solicitudes y coordina
  las operaciones entre el modelo y la vista.

## 5. Estructura del proyecto

```text
Glorys_Evaluacion_Integral/
│
├── capturas/
├── config/
│   ├── Database.php
│   └── env.php
├── controllers/
├── database/
│   └── hospedaje_glorys_bd.sql
├── models/
├── public/
│   └── index.php
├── routes/
├── views/
├── .env
├── .env.example
├── .gitignore
└── README.md
```

El archivo .env es de uso local y no debe publicarse
en el repositorio.

## 6. Base de datos

- Motor: Microsoft SQL Server.
- Base de datos: hospedaje_glorys_bd.
- Herramienta: SQL Server Management Studio (SSMS).

Tablas principales:

- categorias_habitacion
- habitaciones
- clientes
- reservas
- pagos
- servicios_adicionales

## 7. Instalación y configuración

### Paso 1. Base de datos

Si la base de datos hospedaje_glorys_bd ya existe,
no es necesario ejecutar nuevamente el script de creación.

En caso contrario, ejecutar el archivo:

database/hospedaje_glorys_bd.sql

Utilizar únicamente una instancia de pruebas.

### Paso 2. Configuración del entorno

Copiar el archivo .env.example y nombrarlo .env.

Configurar las variables de conexión:

```env
DB_HOST=localhost
DB_PORT=1433
DB_NAME=hospedaje_glorys_bd
DB_USER=
DB_PASSWORD=
ADMIN_USER=admin
ADMIN_PASSWORD_HASH=
```

Completar los valores según la configuración local
de SQL Server.

Instalar el controlador PDO_SQLSRV y el controlador
ODBC de Microsoft compatibles con la versión de PHP.

### Paso 3. Configuración del acceso administrativo

Generar el hash de una contraseña segura:

```bash
php -r "echo password_hash('TuClaveLocalSegura', PASSWORD_DEFAULT);"
```

Reemplazar TuClaveLocalSegura por una contraseña propia.

Copiar el resultado completo en ADMIN_PASSWORD_HASH
dentro del archivo .env.

No publicar las credenciales reales.

### Paso 4. Ejecutar el servidor PHP

Si PHP no está reconocido en Git Bash y se utiliza XAMPP:

```bash
export PATH="/c/xampp/php:$PATH"
```

Verificar la versión instalada:

```bash
php -v
```

Desde la carpeta raíz del proyecto, ejecutar:

```bash
php -S localhost:8000 -t public
```

Abrir en el navegador:

http://localhost:8000

Iniciar sesión con las credenciales configuradas.

## 8. Módulos del sistema

| Módulo | Funcionalidad |
|---|---|
| Dashboard | Indicadores generales del hospedaje |
| Categorías | Gestión de categorías de habitaciones |
| Habitaciones | Gestión de habitaciones y estados |
| Huéspedes | Administración de datos de clientes |
| Reservas | Registro y gestión de reservas |
| Pagos | Administración de pagos |
| Servicios adicionales | Gestión de servicios asociados |
| Autenticación | Inicio y cierre de sesión |

## 9. API REST y operaciones CRUD

La API REST permite realizar las siguientes operaciones:

| Método HTTP | Operación CRUD | Función |
|---|---|---|
| GET | Read | Consultar registros |
| POST | Create | Registrar información |
| PUT | Update | Actualizar información |
| DELETE | Delete | Eliminar registros |

### Endpoints principales

```text
/api/categorias_habitacion
/api/habitaciones
/api/clientes
/api/reservas
/api/pagos
/api/servicios_adicionales
```

Para actualizar o eliminar un registro se debe
especificar su identificador en la URL.

## 10. Autenticación y seguridad

El sistema incorpora:

- Autenticación mediante usuario y contraseña.
- Almacenamiento del hash de la contraseña.
- Manejo de sesiones PHP.
- Protección CSRF para operaciones de escritura.
- Variables de entorno para las credenciales.
- Restricción de acceso a la API sin autenticación.

En Postman se debe iniciar sesión mediante:

POST http://localhost:8000/login

Seleccionar Body > x-www-form-urlencoded e ingresar
los campos usuario y clave.

Conservar la cookie PHPSESSID de la sesión.

Para las operaciones POST, PUT y DELETE de la API,
utilizar el encabezado X-CSRF-Token correspondiente
a la sesión autenticada.

No publicar contraseñas, cookies ni tokens de seguridad.

## 11. Pruebas realizadas mediante Postman

Se realizaron pruebas de las cuatro operaciones CRUD
sobre el módulo de categorías de habitaciones.

| Prueba | Código HTTP | Resultado |
|---|---|---|
| GET - Consultar categorías | 200 OK | Exitoso |
| POST - Registrar categoría | 201 Created | Exitoso |
| PUT - Actualizar categoría | 200 OK | Exitoso |
| DELETE - Eliminar categoría | 200 OK | Exitoso |

### 11.1. GET - Consultar categorías

Se consultaron las cuatro categorías registradas
en la base de datos mediante una solicitud GET.

Resultado: 200 OK.

![Consulta GET](capturas/01_Postman_GET_Categorias.png)

### 11.2. POST - Registrar categoría

Se registró una nueva categoría denominada Individual,
con un precio de S/ 80.00 y capacidad para una persona.

El sistema generó el identificador 7.

Resultado: 201 Created.

![Registro POST](capturas/02_Postman_POST_Registrar.png)

### 11.3. PUT - Actualizar categoría

Se actualizó el precio de la categoría Individual,
pasando de S/ 80.00 a S/ 90.00.

Resultado: 200 OK.

![Actualización PUT](capturas/03_Postman_PUT_Actualizar.png)

### 11.4. DELETE - Eliminar categoría

Se eliminó el registro de prueba correspondiente
a la categoría Individual con identificador 7.

Resultado: 200 OK.

![Eliminación DELETE](capturas/04_Postman_DELETE_Eliminar.png)

## 12. Verificación en SQL Server

Después de ejecutar las operaciones CRUD mediante
Postman, se realizó una consulta en SQL Server
para verificar el resultado final.

```sql
USE hospedaje_glorys_bd;
GO

SELECT *
FROM dbo.categorias_habitacion;
```

Se comprobó que el registro de prueba fue eliminado
y que permanecieron las cuatro categorías originales.

![Verificación SQL Server](capturas/05_SQLServer_Verificacion_Final.png)

## 13. Resultados obtenidos

- Conexión exitosa entre PHP y SQL Server.
- Inicio de sesión administrativo funcional.
- Visualización del panel administrativo.
- Consulta de habitaciones desde la interfaz web.
- Registro, actualización y eliminación de categorías.
- Ejecución exitosa de los métodos GET, POST,
  PUT y DELETE mediante Postman.
- Verificación final de los registros en SQL Server.

## 14. Alcance y limitaciones

El proyecto es un prototipo académico de ejecución
local y no está preparado para un entorno de producción.

Se conservan los módulos CRUD desarrollados en PA4.

Las reservas permiten ingresar el monto y estado
manualmente. No se automatiza la disponibilidad
ni se impiden los solapamientos de reservas.

La eliminación de reservas borra los pagos y servicios
relacionados mediante eliminación en cascada.

El script conserva el procedimiento almacenado
anterior, que no es invocado por la API.

Las pruebas documentadas corresponden principalmente
al módulo de categorías de habitaciones.

Las pruebas CRUD completas de los demás módulos
y la verificación del acceso después del cierre
de sesión quedan pendientes de documentar.


## 15. Conclusiones

El desarrollo del Sistema de Gestión Hotelera Glory's
permitió integrar tecnologías de programación web,
bases de datos y servicios REST en una aplicación
administrativa.

Las pruebas realizadas mediante Postman permitieron
comprobar el funcionamiento de las cuatro operaciones
CRUD del módulo de categorías.

Asimismo, la verificación mediante SQL Server permitió
comprobar el resultado de la eliminación del registro
de prueba en la base de datos.

El proyecto demuestra la aplicación práctica de los
conocimientos adquiridos durante el curso de
Programación Web Básica.

---

## Autor

**Torres Condori Flor de Venus**

Estudiante de ISIL - 2026

Proyecto académico - Evaluación Integral