<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## Índice

- [Tres versiones de la misma aplicación](#tres-versiones-de-la-misma-aplicación)
- [Capturas de pantalla](#capturas-de-pantalla)
- [Flujo de negocio](#flujo-de-negocio)
- [Arquitectura](#arquitectura)
- [Requisitos](#requisitos)
- [Instalación](#instalación)
- [Usuarios de demostración](#usuarios-de-demostración)
- [Tests e integración continua](#tests-e-integración-continua)
- [Cómo se construyó](#cómo-se-construyó)
  - [Bloque 0. Entorno y forma de trabajo](#bloque-0-entorno-y-forma-de-trabajo)
  - [Bloque 5. Introducción a Laravel, sin base de datos](#bloque-5-introducción-a-laravel-sin-base-de-datos)
  - [Bloque 6. Acceso a datos: la aplicación completa](#bloque-6-acceso-a-datos-la-aplicación-completa)
  - [Bloque 7. Servicios web: la API REST](#bloque-7-servicios-web-la-api-rest)
- [Ramas](#ramas)

---

# Gestión de Obras

[![tests](https://github.com/iborra0306/gestion-obras-laravel/actions/workflows/tests.yml/badge.svg)](https://github.com/iborra0306/gestion-obras-laravel/actions/workflows/tests.yml)

ERP para una empresa de construcción y reformas hecho con **Laravel 13**. Gestiona clientes, presupuestos con IVA, obras, mano de obra propia, proveedores, especialistas, cobros y el seguimiento financiero de cada obra.

Nace como un proyecto de aprendizaje: **migrar a Laravel un módulo real de Odoo 18** (`gestion_bd`) que ya está en producción. El informe técnico de ese módulo sirve de especificación funcional. Se conservan sus reglas de negocio y se rediseña lo que en Laravel tiene una solución mejor, como las 21 tablas de bitácoras de Odoo, que aquí son 3.

![Ficha de una obra, pestaña Resumen](docs/img/portada.png)

---

## Tres versiones de la misma aplicación

El mismo dominio y la misma base de datos, con tres formas de usarlo. Cada una vive en su propia rama.

| Rama | Interfaz | Qué demuestra | Estado |
|---|---|---|:--:|
| [`main`](#main-interfaz-blade) | Blade + Tailwind, renderizada en el servidor | Una aplicación web completa: Eloquent, relaciones, transacciones, reglas de negocio y componentes Blade | Hecha |
| [`react-admin`](#react-admin-interfaz-spa-sobre-la-api) | React-Admin con TypeScript sobre la API REST | Separar el servidor (solo datos) de la interfaz (SPA) | Pendiente |
| [`i18n`](#i18n-internacionalización) | La de `main`, en varios idiomas | Internacionalización de textos, fechas, números y mensajes de validación | Pendiente |

<p align="center">
  <img src="docs/img/versiones.svg" width="100%" alt="Tres versiones: el dominio común y la base de datos se exponen con rutas web Blade, que usan main e i18n, y con una API REST, que usa react-admin">
</p>

### `main`: interfaz Blade

Es la versión de referencia. El servidor genera cada página con Blade y Tailwind, a partir de componentes propios (`x-layout`, `x-tarjeta`, `x-tabla`, `x-dato`, `x-kpi`…). Cubre el flujo completo de una obra en el navegador y es la base de las otras dos.

### `react-admin`: interfaz SPA sobre la API

_Pendiente._ El servidor deja de devolver HTML y solo expone la API REST del Bloque 7. La interfaz es una aplicación **React-Admin** en **TypeScript**, montada con Inertia. Hay que preparar un `dataProvider` y un `authProvider` que hablen con la API, adaptar las respuestas con un middleware y definir los recursos, incluidos los registros que cuelgan de una obra.

### `i18n`: internacionalización

_Pendiente._ La interfaz de `main` en varios idiomas. Se usan los ficheros de `lang/` con `__()` y `@lang`, un selector de idioma que se guarda en la sesión y un middleware que aplica el idioma elegido. También se traducen los mensajes de validación y se formatean las fechas y los importes según el idioma (`1.210,00 €` frente a `€1,210.00`).

---

## Capturas de pantalla

<table>
  <tr>
    <td width="50%"><img src="docs/img/listado.png" alt="Listado de obras con estado de pago y salud"></td>
    <td width="50%"><img src="docs/img/presupuesto.png" alt="Detalle de un presupuesto con líneas, base imponible, IVA y total"></td>
  </tr>
  <tr>
    <td align="center"><sub><b>Listado de obras</b> · estado de pago y salud de cada obra</sub></td>
    <td align="center"><sub><b>Presupuesto</b> · líneas, base imponible, IVA y total</sub></td>
  </tr>
  <tr>
    <td><img src="docs/img/pestanas.png" alt="Obra, pestaña de partes de trabajo"></td>
    <td><img src="docs/img/parte-trabajo.png" alt="Formulario de parte de trabajo con varias líneas de trabajador y horas"></td>
  </tr>
  <tr>
    <td align="center"><sub><b>Obra por pestañas</b> · partes de trabajo con horas y coste</sub></td>
    <td align="center"><sub><b>Nuevo parte de trabajo</b> · varias líneas en un solo formulario</sub></td>
  </tr>
  <tr>
    <td><img src="docs/img/trabajador.png" alt="Ficha de un trabajador con sus datos, horas acumuladas y faltas"></td>
    <td><img src="docs/img/faltas.png" alt="Listado de faltas de todos los trabajadores"></td>
  </tr>
  <tr>
    <td align="center"><sub><b>Trabajador</b> · horas y coste acumulados, faltas</sub></td>
    <td align="center"><sub><b>Faltas</b> · de toda la plantilla, por tipo</sub></td>
  </tr>
  <tr>
    <td><img src="docs/img/gastos.png" alt="Ficha de Gastos de una obra con su balance real"></td>
    <td><img src="docs/img/portada.png" alt="Obra, pestaña Resumen con los indicadores financieros"></td>
  </tr>
  <tr>
    <td align="center"><sub><b>Ficha de Gastos</b> · el balance real de cada obra</sub></td>
    <td align="center"><sub><b>Resumen financiero</b> · KPI, cobro, estado de pago y salud</sub></td>
  </tr>
  <tr>
    <td colspan="2"><img src="docs/img/bitacoras.png" alt="Observaciones, incidencias y archivos de una obra"></td>
  </tr>
  <tr>
    <td colspan="2" align="center"><sub><b>Bitácoras</b> · observaciones, incidencias y archivos en cualquier registro</sub></td>
  </tr>
</table>

---

## Flujo de negocio

Un cliente pide un presupuesto. Cuando lo aprueba, el presupuesto se vincula a una obra. Durante la obra se registran el trabajo, las compras y los cobros. La ficha de Gastos de cada obra calcula el balance real.

<p align="center">
  <img src="docs/img/flujo.svg" width="100%" alt="Flujo: cliente y presupuesto, obra y recursos, partes de trabajo, especialista y proveedor, gastos, ingresos y resumen financiero, y bitácoras en cualquier registro">
</p>

| Indicador | Cálculo |
|---|---|
| Total | Suma de los presupuestos **aprobados** |
| Beneficio de caja | Ingresos − gastos |
| Pendiente de cobro | Total − ingresos |
| Margen proyectado | Total − gastos |
| % cobrado | Ingresos / total, acotado entre 0 y 100, con un decimal |
| Estado de pago | Pendiente · parcial · pagado |
| Salud | Rojo · ámbar · verde |
| Estado de la obra | `finalizado` si no queda nada por cobrar y hay ingresos; si no, `proceso` |

## Arquitectura

Una petición web en `main` recorre estas capas. Las reglas de negocio no están en los controladores, sino en `app/Services/`.

<p align="center">
  <img src="docs/img/arquitectura.svg" width="100%" alt="Arquitectura: rutas, middleware y Form Request; controlador; servicios; modelos Eloquent, MariaDB y disco privado; vistas Blade con componentes">
</p>

Decisiones de diseño:

- **Rutas con `{id}`**: los controladores reciben `int $id` y usan `Model::findOrFail($id)`, que responde 404 si el registro no existe.
- **Reglas de negocio en servicios.** Cuando se viola una regla se lanza `ReglaNegocioException`. Su `render()` devuelve 409 en JSON, o vuelve atrás con el error en la sesión, que muestra el layout. Los controladores no la capturan.
- **Operaciones atómicas** con `DB::transaction`. Los códigos (`OBR0001`, `PREP0001`…) los genera `Secuencia::siguiente` con un bloqueo pesimista (`lockForUpdate()`).
- **Borrado en cascada desde Eloquent**, no desde la base de datos, para que se disparen los eventos de los modelos y se borren las bitácoras y los ficheros.
- **Valores calculados como accesores** (`$presupuesto->total`), no como columnas guardadas.

## Requisitos

- Docker con Laradock (PHP 8.4, Composer, Node 22, MariaDB y nginx).
- O, sin Docker: PHP ≥ 8.3, Composer, Node ≥ 20 y MariaDB (o SQLite).

## Instalación

Si usas Laradock, los comandos se ejecutan **dentro del contenedor** `workspace`.

```bash
git clone git@github.com:iborra0306/gestion-obras-laravel.git gestion-obras
cd gestion-obras

composer install
npm install && npm run build

cp .env.example .env
php artisan key:generate
```

En el `.env`, configura la base de datos y el correo del administrador:

```ini
DB_CONNECTION=mariadb
DB_HOST=mariadb
DB_DATABASE=gestion_obras
DB_USERNAME=gestion_obras
DB_PASSWORD=...

ADMIN_EMAIL=admin@test.com
```

Crea las tablas y los datos de demostración (20 obras completas):

```bash
php artisan migrate:fresh --seed
```

## Usuarios de demostración

Todos tienen la contraseña `1234`.

| Usuario | Correo | Rol |
|---|---|---|
| Administrador | el valor de `ADMIN_EMAIL` | — (administrador) |
| Administrativa | `administrativa@test.com` | `administrativa` |
| Jefe | `jefe@test.com` | `jefe` |

Los listados y los detalles son públicos. Para crear, modificar o borrar hay que iniciar sesión.

## Tests e integración continua

```bash
php artisan test                         # la suite completa
php artisan test --filter=RA6_15         # un apartado
php artisan test tests/Unit/Models       # las reglas de los modelos
```

- `tests/Feature`: un test por apartado, que comprueba lo que se pide en él.
- `tests/Unit/Models`: las reglas de cada modelo.
- GitHub Actions ejecuta la suite en cada push a `main` y en cada pull request, con SQLite en memoria.

---

## Cómo se construyó

La aplicación se ha construido por bloques. Cada bloque añade una capa sobre el anterior. Dentro de cada bloque, cada apartado se desarrolla en su rama, pasa sus tests y se fusiona en `main` mediante un pull request.

### Bloque 0. Entorno y forma de trabajo

Antes de escribir código se fija cómo se va a trabajar. PHP, Composer, Node y MariaDB corren en contenedores de **Laradock**, así que no se instala nada en el sistema. Cada apartado tiene su rama (`RAx_y_tema`), sus commits con prefijo (`feat:`, `fix:`, `refactor:`, `docs:`) y su pull request. Cada apartado trae además un test que dice cuándo está terminado, y GitHub Actions lo ejecuta todo en cada push.

También se decide cómo se traduce Odoo a Laravel:

| Odoo | Laravel |
|---|---|
| Modelo (`_name`) | Modelo Eloquent + migración |
| Campo `compute` | Accesor (`Attribute::get`) o servicio |
| `ir.sequence` | Tabla `secuencias` + `Secuencia::siguiente()` con bloqueo |
| `ondelete`, restricciones de borrado | Eventos de Eloquent y `ObraService` |
| Vistas XML (formulario con pestañas) | Vistas Blade con `x-pestanas` |
| Grupos de seguridad | Columna `rol` en `users` (permisos en el Bloque 7) |

### Bloque 5. Introducción a Laravel, sin base de datos

El objetivo es entender **cómo responde Laravel a una petición** antes de introducir la base de datos. Por eso los datos salen de arrays.

- **Rutas y controladores.** Se empieza con closures que devuelven texto y se termina con controladores de recurso (`index`, `show`, `create`, `edit`, `store`, `update`). Hay un fichero de rutas por módulo y todas las rutas tienen nombre: las vistas nunca escriben una URL a mano, usan `route('obras.show', $id)`.
- **Vistas.** Se crea un layout como componente anónimo (`<x-layout>`) con la cabecera de la empresa, que sale de una configuración propia (`config/gestionobras.php`).
- **Formularios.** Las altas y ediciones se validan con **Form Requests**. Si todo va bien se redirige con un mensaje; si no, se vuelve con los errores y lo que se había escrito.
- **Usuarios.** Login con **Breeze**. Las rutas que escriben datos quedan protegidas por el middleware `auth`.
- **Patrones de diseño.** Al cerrar el bloque, los clientes pasan a un **repositorio** con **inyección de dependencias** y un **Singleton**, y se compara con DAO y Active Record. Es el paso previo a Eloquent, que en el bloque siguiente sustituye a todo esto.

### Bloque 6. Acceso a datos: la aplicación completa

Los arrays se sustituyen por **MariaDB** y **Eloquent**. Al terminar, la aplicación se usa de principio a fin en el navegador: es la versión `main`.

**La base de datos.** Se crean de una vez todas las tablas, con sus claves ajenas, tablas pivote y restricciones, y un modelo por tabla. Los modelos tienen asignación masiva, conversiones y eventos que rellenan solos el código y los valores por defecto. Una _factory_ por modelo y un _seeder_ por tabla generan 20 obras completas de demostración. También se practica el **Query Builder** (`DB::table()`), con consultas documentadas junto a su SQL en [`docs/consultas.md`](docs/consultas.md).

**La interfaz.** Antes de hacer las pantallas, se construye un juego de **componentes Blade** (cabecera, tarjetas, tablas, campos, insignias, KPI, pestañas…). Cada pantalla se escribe así una sola vez y el aspecto de toda la aplicación se cambia desde los componentes. Los maestros (clientes, trabajadores, proveedores y especialistas) estrenan el CRUD sobre Eloquent.

**Las relaciones.** Los modelos se conectan entre sí: uno a uno (la obra y su ficha de Gastos), uno a muchos (el cliente y sus obras, la obra y sus partes), muchos a muchos (el presupuesto con sus proveedores y especialistas) y relaciones a través de otra tabla (la obra y las líneas de sus partes de trabajo). Con ellas se hacen las pantallas principales:

- **Presupuestos** con líneas, IVA y vinculación a la obra.
- **Obras** organizadas en **pestañas**, como el formulario de Odoo: resumen, partes de trabajo (varias líneas de trabajador × horas en un solo formulario), partes de proveedor y de especialista, e ingresos.
- **Trabajadores** con sus faltas.

**Las reglas de negocio.** Las operaciones de varios pasos son atómicas. Crear una obra crea también su ficha de Gastos. Una obra con cobros no se puede borrar. Si se puede, se borran sus partes, se liberan sus presupuestos y se borra su ficha, todo dentro de una **transacción**. Los códigos se generan con **bloqueo pesimista**, de modo que dos altas simultáneas nunca reciben el mismo número. Los indicadores financieros se calculan en un único sitio, el servicio `ResumenFinanciero`, y los totales del presupuesto son accesores.

**Bitácoras y adjuntos.** Cualquier entidad puede tener observaciones, incidencias y archivos gracias a las **relaciones polimórficas** (`morphMany`/`morphTo`), un trait (`TieneBitacoras`) y un mapa polimórfico cuyas claves coinciden con los segmentos de URL. Odoo necesitaba 21 tablas para esto; aquí bastan 3. Los ficheros se guardan en un disco privado y se descargan pasando por la aplicación.

**El flujo completo.** El bloque se cierra recorriendo una obra entera por la web: se crea el cliente, se hace el presupuesto y se aprueba, se crea la obra y se vincula el presupuesto, se registran los partes y los cobros, y se comprueba que la obra queda finalizada. Un test recorre este mismo camino.

### Bloque 7. Servicios web: la API REST

_En curso._ La misma aplicación se expone como **API REST** para que otras interfaces la usen, empezando por la rama `react-admin`.

- **Diseño y documentación:** principios REST y documentación con **OpenAPI/Swagger**.
- **Recursos:** `API Resources` para dar forma al JSON y controladores de recurso por entidad.
- **Consultas:** búsqueda, orden y paginación por parámetros de la URL.
- **Seguridad:** autenticación con **Sanctum** y autorización con **Gates**, **Policies** y los roles `administrativa` y `jefe`.
- **Ficheros:** las bitácoras y los adjuntos a través de la API, aprovechando el mapa polimórfico del Bloque 6.

---

## Ramas

Cada apartado tiene su rama, ya fusionada en `main`. Siguen el esquema `RAx_y_tema`, donde `x` es el bloque e `y` el apartado.

| Bloque | Ramas |
|---|---|
| 5 | `RA5_1` … `RA5_8` |
| 6 | `RA6_1` … `RA6_15` |
| 7 | _en curso_ |

Versiones: `main` · `react-admin` _(pendiente)_ · `i18n` _(pendiente)_.
