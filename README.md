# Agenda Telefónica — CRUD de práctica (versión SQLite)

## 🎯 Objetivo del proyecto

Practicar el flujo completo de una aplicación web moderna:

```
Vue (formulario/tabla) → Axios (petición AJAX) → Laravel (API REST) → SQLite (persistencia)
```

## 🛠️ Tecnologías utilizadas

- **Laravel 13** — Framework de PHP para el backend (modelos, migraciones, validación, controladores, rutas API)
- **SQLite** — Base de datos relacional en un solo archivo, sin servidor
- **Vue.js 3** (Composition API con `<script setup>`) — Interfaz reactiva del frontend
- **Axios** — Cliente HTTP para las peticiones AJAX entre Vue y la API de Laravel
- **Bootstrap 5** — Estilos del formulario y la tabla
- **Vite** — Compilador de assets (JS/CSS) con hot-reload

## 📋 Funcionalidad

CRUD completo sobre contactos:

- **Crear** un contacto (nombre, teléfono, fecha de nacimiento)
- **Leer** — listado de todos los contactos ordenados por nombre
- **Actualizar** un contacto existente
- **Eliminar** un contacto (con confirmación)

Todo sin recargar la página — cada operación se hace mediante peticiones asíncronas (AJAX vía Axios) a una API REST construida en Laravel.

## 🗂️ Estructura relevante del proyecto

```
app/
├── Models/Contacto.php                    # Modelo Eloquent
├── Http/
│   ├── Controllers/ContactoController.php # Lógica del CRUD (API)
│   └── Requests/ContactoRequest.php       # Validación de formulario

database/
├── database.sqlite                         # Archivo de base de datos (no se sube a git)
└── migrations/xxxx_create_contactos_table.php  # Esquema de la tabla contactos

routes/
├── api.php                                 # Rutas de la API (/api/contactos)
└── web.php                                 # Ruta que sirve la vista principal

resources/
├── views/contactos.blade.php               # Vista HTML base (monta Vue)
├── js/
│   ├── app.js                              # Punto de entrada de Vue
│   ├── App.vue                             # Componente raíz
│   └── components/ContactosCrud.vue        # Componente del CRUD (formulario + tabla)
└── css/app.css                             # Estilos (importa Bootstrap)
```

## 🔌 Endpoints de la API

| Método | URL | Acción |
|---|---|---|
| GET | `/api/contactos` | Listar todos los contactos |
| POST | `/api/contactos` | Crear un contacto |
| GET | `/api/contactos/{id}` | Ver un contacto |
| PUT | `/api/contactos/{id}` | Actualizar un contacto |
| DELETE | `/api/contactos/{id}` | Eliminar un contacto |

## ⚙️ Instalación y uso local

### Requisitos previos

- PHP 8.2+ y Composer
- Node.js y npm
- La extensión `pdo_sqlite` de PHP habilitada (viene activada por defecto en Laravel Herd)

A diferencia de MySQL, **no necesitas instalar ni levantar ningún servidor de base de datos** — SQLite es solo un archivo.

### Pasos

1. Clona el repositorio:
   ```
   git clone https://github.com/HumbertoJPA/crud-agenda-telefonica.git
   cd crud-agenda-telefonica
   ```

2. Instala las dependencias de PHP:
   ```
   composer install
   ```

3. Instala las dependencias de JavaScript:
   ```
   npm install
   ```

4. Copia el archivo de entorno y genera la clave de la aplicación:
   ```
   cp .env.example .env
   php artisan key:generate
   ```

5. Configura tu base de datos en `.env` — solo una línea, sin host, puerto, usuario ni contraseña:
   ```
   DB_CONNECTION=sqlite
   ```
   (Borra o comenta las demás líneas `DB_*` si existen, para que no interfieran).

6. Crea el archivo de base de datos vacío:

   En Windows (CMD):
   ```
   type nul > database\database.sqlite
   ```

   En Mac/Linux:
   ```
   touch database/database.sqlite
   ```

7. Corre las migraciones:
   ```
   php artisan migrate
   ```

8. Compila los assets del frontend (en una terminal aparte, déjala corriendo):
   ```
   npm run dev
   ```

9. Levanta el proyecto:
   - Si usas Herd: abre `http://crud-agenda-telefonica.test` directamente.
   - Si no usas Herd: corre `php artisan serve` y abre `http://localhost:8000`.

