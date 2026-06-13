# Challenge PHP - API REST de Productos

API REST desarrollada en PHP nativo para gestionar un catálogo de productos.
Permite realizar operaciones CRUD y calcular el precio en dólares utilizando una variable de entorno.

---

## Tecnologías utilizadas

* PHP 8.2
* MySQL 8
* PDO
* Apache
* Docker
* Docker Compose
* Arquitectura MVC

---

## Estructura principal

```text
challenge-api/
|
├── database/
|   └── init.sql              # Script Inicialización de la Base de datos
|
├── public/
|   ├── index.php             # Controlador
|   ├── index.html            # Interfaz de usuario
|   ├── app.js                # Lógica Frontend
|   ├── styles.css            # Estilos
|   └── .htaccess             # URL amigable
|
├── src/
|   ├── Config/
|   |   └── Database.php      # Conexión Base de datos PDO
|   |
|   ├── Controllers/
|   |   └── ProductController.php
|   |
|   └── Models/
|       └── Product.php
|
├── Dockerfile
├── docker-compose.yml
├── .env
└── README.md
```

---

## Configuración del entorno

Crear un archivo `.env` en la raíz del proyecto:

```env
DB_HOST=db
DB_PORT=3306
DB_NAME=challenge_php
DB_USER=root
DB_PASS=root
PRECIO_USD=1200
```

La variable `PRECIO_USD` se utiliza para calcular el precio de los productos en dólares.

---

## Ejecutar con Docker

Desde la raíz del proyecto:

```bash
docker compose up --build
```

Si requiere permisos:

```bash
sudo docker compose up --build
```

La aplicación quedará disponible en:

```text
http://localhost:8080
```

La API quedará disponible en:

```text
http://localhost:8080/productos
```

---

## Base de datos

El contenedor MySQL crea automáticamente la base de datos:

```text
challenge_php
```

El archivo:

```text
database/init.sql
```

crea la tabla `productos` con la siguiente estructura:

```sql
CREATE TABLE IF NOT EXISTS productos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(255),
    descripcion TEXT,
    precio DECIMAL(10,2),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
```

---

## Endpoints de la API

### Obtener todos los productos

```http
GET /productos
```

Respuesta:

```json
[
  {
    "id": 1,
    "nombre": "Notebook HP",
    "descripcion": "Notebook de 15 pulgadas",
    "precio": "250000.00",
    "created_at": "2026-06-12 18:34:04",
    "updated_at": "2026-06-12 18:34:04",
    "precio_usd": 208.33
  }
]
```

---

### Obtener un producto por ID

```http
GET /productos/{id}
```

Ejemplo:

```http
GET /productos/1
```

---

### Crear producto

```http
POST /productos
```

Body:

```json
{
  "nombre": "Notebook HP",
  "descripcion": "Notebook de 15 pulgadas",
  "precio": 250000
}
```

---

### Actualizar producto

```http
PUT /productos/{id}
```

Body:

```json
{
  "nombre": "Notebook HP",
  "descripcion": "Notebook actualizada",
  "precio": 260000
}
```

---

### Eliminar producto

```http
DELETE /productos/{id}
```

---

## Validaciones

La API valida:

* Nombre obligatorio.
* Precio obligatorio.
* Precio mayor a 0.
* Precio máximo compatible con `DECIMAL(10,2)`.

En caso de error, la API responde en formato JSON.

Ejemplo:

```json
{
  "error": "El precio debe ser mayor a 0 y no superar 99999999.99"
}
```

---

## Detener contenedores

```bash
docker compose down
```

Si se desea eliminar también el volumen de MySQL:

```bash
docker compose down -v
```

---

## Decisiones técnicas

* Se utilizó PHP nativo sin frameworks.
* Se implementó arquitectura MVC para separar responsabilidades.
* Se utilizó PDO con prepared statements para prevenir inyección SQL.
* La conversión de ARS a USD se realiza en la capa lógica de la aplicación.
* La cotización del dólar se obtiene desde la variable de entorno `PRECIO_USD`.
* Se utilizó Docker Compose para orquestar PHP/Apache y MySQL.
