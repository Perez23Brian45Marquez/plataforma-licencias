# 🎓 Plataforma de Gestión de Licencias Académicas
## Backend - API REST (Laravel 11)

![Laravel](https://img.shields.io/badge/Laravel-11-red)
![PHP](https://img.shields.io/badge/PHP-8.3-blue)
![PostgreSQL](https://img.shields.io/badge/PostgreSQL-17-336791)
![Sanctum](https://img.shields.io/badge/Auth-Sanctum-success)
![License](https://img.shields.io/badge/Academic-UPDS-blue)

Backend desarrollado como proyecto final para la materia **Tecnología Web II** de la **Universidad Privada Domingo Savio (UPDS)**.

La aplicación implementa una arquitectura **Cliente-Servidor desacoplada**, donde Laravel funciona como una **API REST** y React consume sus servicios mediante peticiones HTTP.

---

# 👥 Integrantes

- **Victor Manuel Cox A**
- **Kevin Brian Márquez**

---

# 📖 Descripción

La Plataforma de Gestión de Licencias Académicas permite administrar las solicitudes de licencias realizadas por estudiantes.

Cada solicitud debe incluir un documento justificativo (PDF o imagen), el cual será evaluado por un revisor autorizado según el tipo de licencia asignado.

El sistema implementa autenticación mediante **Laravel Sanctum**, autorización basada en roles (**RBAC**) y almacenamiento seguro de archivos.

---

# ✨ Funcionalidades

## 👨‍🎓 Estudiante

- Iniciar sesión.
- Crear solicitudes.
- Adjuntar justificativos.
- Consultar únicamente sus solicitudes.
- Descargar sus documentos.

## 👨‍💼 Revisor

- Ver únicamente las solicitudes correspondientes a los tipos de licencia asignados.
- Cambiar el estado de una solicitud.
- Aprobar solicitudes.
- Rechazar solicitudes indicando un motivo.

## 👨‍💻 Administrador

- Gestión completa de usuarios.
- Gestión de Tipos de Licencia.
- Gestión de Solicitudes.
- Asignación de revisores.

---

# 🏗 Arquitectura

```
               React + Vite
                     │
             Axios + Sanctum
                     │
                     ▼
             Laravel 11 API
                     │
          Eloquent ORM + Policies
                     │
                     ▼
              PostgreSQL 17
```

---

# 🛠 Tecnologías utilizadas

- Laravel 11
- PHP 8.3
- PostgreSQL 17
- Laravel Sanctum
- PHPUnit
- Pest
- Composer

---

# 📂 Estructura del proyecto

```
app/
├── Http/
│   ├── Controllers/
│   ├── Middleware/
│   ├── Requests/
│   └── Resources/
│
├── Models/
├── Policies/
├── Providers/
└── Services/

database/
├── factories/
├── migrations/
├── seeders/

routes/
└── api.php
```

---

# ⚙ Requisitos

Antes de comenzar asegúrese de tener instalado:

- PHP 8.3 o superior
- Composer
- PostgreSQL 17
- Git

Verifique las versiones:

```bash
php -v
composer -V
psql --version
git --version
```

---

# 🚀 Instalación paso a paso

## 1. Clonar el repositorio

```bash
git clone <URL_DEL_REPOSITORIO>
```

Entrar a la carpeta:

```bash
cd plataforma-licencias-backend
```

---

## 2. Instalar dependencias

```bash
composer install
```

---

## 3. Crear el archivo .env

Copiar el archivo de ejemplo.

Windows

```bash
copy .env.example .env
```

Linux / Mac

```bash
cp .env.example .env
```

---

## 4. Configurar PostgreSQL

Crear la base de datos.

Ingresar a PostgreSQL

```bash
psql -U postgres
```

Crear la base:

```sql
CREATE DATABASE plataforma_licencias;
```

Verificar:

```sql
\l
```

Salir:

```sql
\q
```

---

## 5. Configurar el archivo .env

Modificar las siguientes variables.

```env
APP_NAME=PlataformaLicencias

APP_URL=http://127.0.0.1:8000

DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=plataforma_licencias
DB_USERNAME=postgres
DB_PASSWORD=tu_contraseña
```

---

## 6. Generar la clave de Laravel

```bash
php artisan key:generate
```

---

## 7. Ejecutar migraciones

```bash
php artisan migrate
```

Si desea comenzar desde cero:

```bash
php artisan migrate:fresh
```

---

## 8. Poblar la base de datos

```bash
php artisan db:seed
```

o

```bash
php artisan migrate:fresh --seed
```

---

## 9. Generar datos masivos (Opcional)

Para pruebas de rendimiento:

```bash
php artisan generar:solicitudes 100000
```

---

## 10. Ejecutar pruebas

```bash
php artisan test
```

---

## 11. Iniciar el servidor

```bash
php artisan serve
```

La API estará disponible en:

```
http://127.0.0.1:8000
```

---

# 🔑 Usuarios de prueba

| Rol | Usuario | Contraseña |
|------|----------|------------|
| Administrador | admin@plataforma.test | password123 |
| Revisor | revisor@plataforma.test | password123 |
| Estudiante | estudiante@plataforma.test | password123 |

---

# 📌 Endpoints principales

| Método | Endpoint | Descripción |
|---------|----------|-------------|
| POST | /api/login | Iniciar sesión |
| POST | /api/logout | Cerrar sesión |
| GET | /api/user | Usuario autenticado |
| GET | /api/solicitudes | Listar solicitudes |
| POST | /api/solicitudes | Crear solicitud |
| PUT | /api/solicitudes/{id}/estado | Cambiar estado |
| GET | /api/justificativos/{id}/descargar | Descargar archivo |
| GET | /api/tipos-licencia | Listar tipos |
| POST | /api/users/{id}/tipos-licencia | Asignar licencias |

---

# 🔐 Seguridad

El sistema utiliza:

- Laravel Sanctum
- Middleware de autenticación
- Policies
- RBAC
- Validaciones mediante Form Requests
- Protección CSRF para SPA
- Almacenamiento seguro de documentos

---

# 🧪 Pruebas

El proyecto incluye pruebas automatizadas utilizando:

- PHPUnit
- Pest

Ejecutar:

```bash
php artisan test
```

---

# 📸 Capturas

Agregar aquí imágenes del sistema.

```
docs/login.png

docs/dashboard.png

docs/solicitudes.png
```

---

# 📜 Licencia

Proyecto desarrollado exclusivamente con fines académicos para la materia **Tecnología Web II**.

---

# 👨‍💻 Autores

**Victor Manuel Cox A**

**Kevin Brian Márquez**

Universidad Privada Domingo Savio

2026