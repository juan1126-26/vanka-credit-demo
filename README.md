# VANKA - Demo de Solicitud de Créditos

Aplicación web desarrollada como prueba técnica para VANKA, enfocada en la gestión del proceso de solicitud de créditos.

El proyecto implementa el flujo de solicitud de crédito para personas naturales y jurídicas, incluyendo validaciones de negocio, persistencia en MySQL, cálculo de cuota mensual, autoguardado de borradores, consulta de solicitudes y una base funcional para la gestión interna mediante autenticación y roles.

## Tecnologías

* PHP 8.3+
* Laravel 13
* MySQL 8+
* Blade
* Tailwind CSS
* Vite
* JavaScript
* PHPUnit
se uso la ultima version de laravel y no la 10 porque al momento de hacer la debida instalación y descarga fue imposible bajarlo de version por temas de compatibilidad y vulnerabilidades.
### Versiones utilizadas durante el desarrollo

```text
PHP:       8.3.32
Composer:  2.10.1
Node.js:   24.18.0
npm:       11.16.0
MySQL:     8.4.10
Laravel:   13.23.0
```

## Requisitos

Para ejecutar el proyecto localmente se requiere:

* PHP 8.3 o superior
* Composer
* Node.js y npm
* MySQL 8 o superior

## Instalación

Clonar el repositorio:

```bash
git clone https://github.com/juan1126-26/vanka-credit-demo.git
cd vanka-credit-demo
```

Instalar dependencias de PHP:

```bash
composer install
```

Instalar dependencias de frontend:

```bash
npm install
```

Crear el archivo `.env` a partir del ejemplo:

```bash
cp .env.example .env
```

En Windows también se puede copiar manualmente `.env.example` como `.env`.

Generar la clave de aplicación:

```bash
php artisan key:generate
```

## Configuración de base de datos

Crear una base de datos MySQL. Por ejemplo:

```sql
CREATE DATABASE hola_laravel;
```

Configurar las variables de base de datos en `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=hola_laravel
DB_USERNAME=root
DB_PASSWORD=TU_PASSWORD
```

Ejecutar las migraciones:

```bash
php artisan migrate
```

## Frontend

Instalar las dependencias:

```bash
npm install
```

Compilar los recursos:

```bash
npm run build
```

## Ejecutar la aplicación

Iniciar el servidor:

```bash
php artisan serve
```

La aplicación estará disponible en:

```text
http://127.0.0.1:8000
```

El formulario de inicio de sesión se encuentra en:

```text
http://127.0.0.1:8000/login
```

## Funcionalidades implementadas

### Solicitud de crédito

El sistema permite registrar solicitudes para:

* Persona natural
* Persona jurídica

La solicitud contempla:

* Tipo de persona
* Datos básicos del solicitante
* Documento de identidad o NIT
* Correo electrónico
* Monto solicitado
* Plazo en meses
* Destino del crédito
* Cuota mensual estimada

### Reglas de negocio

Se implementan las siguientes reglas:

* Monto mínimo: $1.000.000 COP.
* Persona natural: máximo $20.000.000 COP.
* Persona jurídica: máximo $80.000.000 COP.
* Plazo permitido: entre 6 y 48 meses.
* Persona natural: edad mínima de 18 años.
* Destino del crédito obligatorio.
* La cuota mensual se calcula utilizando una tasa fija del 2% mensual.

Las reglas críticas se validan en backend antes de registrar una solicitud.

### Cálculo de cuota

La cuota mensual utiliza la fórmula de cuota fija:

```text
P × [i(1+i)^n] / [(1+i)^n - 1]
```

Donde:

* `P` = monto solicitado
* `i` = tasa mensual (2%)
* `n` = número de meses

El frontend muestra la estimación en tiempo real y el backend vuelve a calcular el valor antes de persistirlo.

### Autoguardado

El formulario permite guardar automáticamente el progreso como borrador en la base de datos.

El autoguardado utiliza una estrategia de debounce para evitar crear registros innecesarios durante la escritura.

El borrador puede recuperarse posteriormente utilizando el documento/NIT y correo electrónico del solicitante.

### Mis solicitudes

El solicitante puede consultar sus solicitudes y visualizar su estado.

Los estados de negocio contemplados incluyen:

* Recibida
* Analizado
* Aprobado
* Rechazado

También existe el estado interno `draft` para representar una solicitud que todavía no ha sido enviada.

## Autenticación y roles

El proyecto incorpora autenticación para el acceso a las funcionalidades internas.

Se contemplan los siguientes roles:

* `analyst` — Analista
* `admin` — Administrador

El acceso a las funcionalidades internas se controla mediante middleware basado en el rol del usuario autenticado.

## Usuarios de prueba

Para crear usuarios locales de prueba, ejecutar:

```bash
php artisan tinker
```

### Usuario analista

```php
\App\Models\User::create([
    'name' => 'Analista VANKA',
    'email' => 'analista@vanka.test',
    'password' => \Illuminate\Support\Facades\Hash::make('Analista123!'),
    'role' => 'analyst',
]);
```

### Usuario administrador

```php
\App\Models\User::create([
    'name' => 'Administrador VANKA',
    'email' => 'admin@vanka.test',
    'password' => \Illuminate\Support\Facades\Hash::make('Admin123!'),
    'role' => 'admin',
]);
```

Salir de Tinker:

```php
exit
```

Credenciales locales de prueba:

| Rol           | Usuario               | Contraseña     |
| ------------- | --------------------- | -------------- |
| Analista      | `analista@vanka.test` | `Analista123!` |
| Administrador | `admin@vanka.test`    | `Admin123!`    |

> Estas credenciales son únicamente para pruebas locales y no deben utilizarse en producción.

## Pruebas automatizadas

Ejecutar todas las pruebas:

```bash
php artisan test
```

Las pruebas cubren, entre otros aspectos:

* Límites de monto para persona natural.
* Límites de monto para persona jurídica.
* Límites de plazo.
* Edad mínima.
* Cálculo de cuota mensual.
* Registro de solicitudes válidas.
* Rechazo de solicitudes inválidas.
* Guardado de borradores.
* Actualización de borradores.
* Recuperación de borradores.
* Envío de borradores como solicitudes recibidas.

Resultado validado durante el desarrollo:

```text
Tests:    11 passed
Assertions: 39
```

## Estructura principal

La aplicación utiliza una separación de responsabilidades basada en:

* `Models` — entidades y relaciones Eloquent.
* `Controllers` — manejo de las solicitudes HTTP.
* `Form Requests` — validación de datos de entrada.
* `Services` — lógica de negocio.
* `Enums` — tipos de persona, estados y roles.
* `Middleware` — control de acceso.
* `Blade Views` — interfaz web.
* `Migrations` — estructura y evolución de la base de datos.
* `Tests` — pruebas automatizadas.

## Base de datos

Las principales entidades utilizadas son:

* `users`
* `applicants`
* `natural_person_profiles`
* `legal_person_profiles`
* `credit_applications`
* `credit_application_status_histories`

Las migraciones se encuentran en:

```text
database/migrations
```

## Estado del proyecto

El proyecto corresponde a una demo técnica desarrollada para demostrar el flujo de solicitud de crédito y una base funcional para la gestión interna.

Se priorizaron:

1. Persistencia de información.
2. Reglas de negocio.
3. Cálculo de cuota.
4. Autoguardado de borradores.
5. Consulta de solicitudes.
6. Autenticación y roles.
7. Validaciones backend.
8. Pruebas automatizadas.

La arquitectura está preparada para continuar ampliando la consola interna y las funcionalidades administrativas.

## Seguridad

No se incluye el archivo `.env` en el repositorio.

Cada entorno debe configurar sus propias credenciales de base de datos y variables de entorno a partir de `.env.example`.
