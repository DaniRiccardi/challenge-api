# Frontend - Gestión de Productos

Interfaz web desarrollada utilizando HTML, CSS y JavaScript puro para consumir la API REST de gestión de productos.

Permite realizar operaciones CRUD sobre productos y visualizar los precios tanto en Pesos Argentinos como en Dólares Estadounidenses.

---

## Tecnologías utilizadas

* HTML5
* CSS3
* JavaScript
* Fetch API

---

## Funcionalidades

### Listado de productos

Visualización de todos los productos registrados mostrando:

* Nombre
* Descripción
* Precio en ARS
* Precio en USD

---

### Alta de productos

Permite crear nuevos productos mediante un formulario.

Campos:

* Nombre
* Descripción
* Precio

---

### Edición de productos

Permite cargar un producto existente en el formulario y actualizar sus datos.

---

### Eliminación de productos

Permite eliminar productos desde la lista mediante una acción de confirmación.

---

### Validaciones

Se implementaron validaciones básicas en el frontend:

* Nombre obligatorio.
* Precio obligatorio.
* Precio mayor a 0.
* Precio dentro del rango permitido por la base de datos (`DECIMAL(10,2)`).

El botón de guardar permanece deshabilitado mientras existan errores de validación.

---

### Manejo de estados

La interfaz incluye:

* Indicador de carga.
* Mensajes de éxito.
* Mensajes de error.
* Estado vacío cuando no existen productos registrados.

---

## Ejecución

El frontend se sirve desde el mismo contenedor que la API.

Levantar el proyecto:

```bash
docker compose up --build
```

o

```bash
sudo docker compose up --build
```

Acceder desde el navegador:

```text
http://localhost:8080
```

---

## Consumo de la API

La comunicación con la API se realiza mediante `fetch`.

Operaciones utilizadas:

```http
GET /productos
POST /productos
PUT /productos/{id}
DELETE /productos/{id}
```

---

## Conversión de moneda

El frontend no realiza cálculos de conversión.

El precio en dólares es calculado por la API utilizando la variable de entorno:

```env
PRECIO_USD
```

y se recibe mediante el campo:

```json
{
  "precio": 250000,
  "precio_usd": 208.33
}
```

---

## Diseño Responsive

La interfaz se adapta a distintos tamaños de pantalla.

* En escritorio se visualizan formulario y listado simultáneamente.
* En dispositivos móviles se reorganiza el contenido para mejorar la lectura y navegación.

---

## Consideraciones

El frontend fue desarrollado utilizando únicamente HTML, CSS y JavaScript puro, cumpliendo con los requisitos establecidos en el challenge.
