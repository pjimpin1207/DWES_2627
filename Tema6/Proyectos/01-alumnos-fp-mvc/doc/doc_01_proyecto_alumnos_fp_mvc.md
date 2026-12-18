# Proyecto 01 - Alumnos FP (arquitectura MVC en PHP)

Documentación de la arquitectura MVC desarrollada para la asignatura **DWES**. El proyecto
tiene implementadas únicamente las funcionalidades **listar** alumnos y **añadir** un nuevo alumno.
El resto del CRUD se propone como actividad en el apartado 10.

---

## 1. ¿Qué es MVC y cómo lo aplicamos?

**MVC (Modelo - Vista - Controlador)** separa la aplicación en tres responsabilidades:

| Capa | Responsabilidad | Dónde está |
|------|-----------------|------------|
| **Modelo** | Acceso a datos (consultas SQL con PDO). No sabe nada de HTML. | `models/` |
| **Vista** | Presentación (HTML + un poco de PHP para recorrer datos). No consulta la BD. | `views/` y `template/` |
| **Controlador** | Recibe la petición, pide datos al modelo y decide qué vista mostrar. | `controllers/` |

Flujo general de una petición:

```
Navegador ──> .htaccess ──> index.php (front controller) ──> App (enrutador)
                                                               │
                                       ┌───────────────────────┘
                                       ▼
                               Controlador (acción)
                                 │            │
                       pide datos│            │ pasa datos y elige vista
                                 ▼            ▼
                              Modelo ──>   Vista ──> Layout ──> HTML al navegador
                                 │
                                 ▼
                          Base de datos (PDO)
```

---

## 2. Estructura de carpetas

```
01-alumnos-fp-mvc/
├── .htaccess            Reescritura de URL y protección de carpetas internas
├── index.php            Front controller: único punto de entrada
├── config/config.php    Constantes: URL base, BD, controlador/método por defecto
├── libs/                "Framework" propio: App, Controller, Model, View, Database, helpers...
├── controllers/         Un fichero por controlador (main, alumno, ayuda, errores)
├── models/              Un fichero por modelo (alumno.model.php)
├── class/               Entidades (alumnoentity.php)
├── views/               Vistas de cada controlador: views/{controlador}/{accion}/index.php
├── template/            Layout común y partials (cabecera, menú, mensajes, footer...)
├── public/              Recursos públicos (Bootstrap)
├── bd/                  Scripts SQL (fp.sql, usuario...)
└── doc/                 Documentación
```

---

## 3. Procesamiento de las URL

### 3.1. Formato

```
http://localhost/.../01-alumnos-fp-mvc/controlador/metodo/param1/param2...
```

| Parte | Significado | Si falta |
|-------|-------------|----------|
| `controlador` | Clase del fichero `controllers/{controlador}.php` | `DEFAULT_CONTROLLER` (`main`) |
| `metodo` | Método público de esa clase (la "acción") | `DEFAULT_METHOD` (`render`) |
| `param1...` | Argumentos que recibe el método, en orden | - |

Ejemplos:

| URL | Controlador | Método | Parámetros |
|-----|-------------|--------|------------|
| `/` | `main` | `render()` | - |
| `/alumno` | `alumno` | `render()` | - |
| `/alumno/new` | `alumno` | `new()` | - |
| `/alumno/create` (POST) | `alumno` | `create()` | - |
| `/alumno/show/3` | `alumno` | `show(3)` | `$id = 3` |
| `/alumno/order/apellidos` | `alumno` | `order('apellidos')` | `$campo = 'apellidos'` |

### 3.2. Paso 1: `.htaccess`

```apache
RewriteRule ^(config|libs|controllers|models|views|template|bd|doc)(/|$) - [F,L]
RewriteCond %{REQUEST_FILENAME} !-d
RewriteCond %{REQUEST_FILENAME} !-f
RewriteCond %{REQUEST_FILENAME} !-l
RewriteRule ^(.*)$ index.php?url=$1 [L,QSA]
```

- La primera regla **prohíbe** (403) el acceso directo a las carpetas con código.
- Las siguientes redirigen **todo lo que no sea un fichero real** (como los de `public/`) a
  `index.php?url=lo/que/se/escribió`.

### 3.3. Paso 2: `index.php` (front controller)

1. Define `ROOT` (ruta física del proyecto).
2. Carga `config/config.php` (constantes), `libs/autoload.php` y `libs/helpers.php`.
3. Inicia la sesión (`session_start()`, necesaria para los mensajes *flash*).
4. Crea `new App()` y ejecuta `run()`.

### 3.4. Paso 3: `libs/app.php` (enrutador)

`App::run()` llama a `parseUrl()` y a `dispatch()`:

1. **`parseUrl()`**: toma `$_GET['url']`, la sanea con `FILTER_SANITIZE_URL` y la separa por `/` en un array.
   `alumno/show/3` -> `['alumno', 'show', '3']`.
2. **`dispatch()`**:
   - Elige el nombre del controlador (`$url[0]`) o el de por defecto.
   - Lo valida con una expresión regular (sólo letras, números y `_`) para evitar *path traversal* (`../`).
   - Comprueba que existe `controllers/{nombre}.php`, lo incluye con `require_once` y verifica que la
     clase hereda de `Controller`.
   - Instancia el controlador y llama a `loadModel($nombre)` para cargar su modelo.
   - El método es `$url[1]` (o `render`) y los parámetros son `array_slice($url, 2)`.
3. **`invoke()`**: comprueba que el método existe, es público, no estático y no es heredado de `Controller`;
   valida el número de parámetros y los pasa con `invokeArgs()`.
4. **`castParams()`**: las partes de la URL son siempre *strings*. Si el método declara `int $id`,
   se comprueba que sea numérico y se convierte a entero. Si no, error 404.

### 3.5. Gestión de errores

- Cualquier fallo lanza una `HttpException` (con código 404, 405, 500...).
- `App::run()` la captura y llama a `handleError()`, que muestra `controllers/errores.php` con la vista `views/error/index.php`.
- Con `DEBUG = true` se muestra el detalle del error; con `false`, un mensaje genérico.

### 3.6. Helpers para generar URL

Definidos en `libs/helpers.php`. **Nunca escribir rutas a mano** en las vistas:

| Función | Uso |
|---------|-----|
| `url('alumno/show/3')` | URL absoluta de una acción |
| `asset('vendor/.../bootstrap.min.css')` | URL de un recurso de `public/` |
| `redirect('alumno')` | Cabecera `Location` y fin de ejecución |
| `flash('success', 'texto')` | Mensaje que se mostrará en la **siguiente** petición |
| `e($valor)` | Escapa HTML (`htmlspecialchars`), previene XSS |

---

## 4. Conexión a la base de datos

### 4.1. Configuración (`config/config.php`)

```php
define('HOST', 'localhost');
define('DB', 'fp');
define('USER', 'user_dwes_mvc');
define('PASSWORD', '123456');
define('CHARSET', 'utf8mb4');
```

La BD `fp` se crea con `bd/fp.sql`; tablas `cursos` y `alumnos` (con `alumnos.curso_id` como clave
foránea de `cursos.id`).

### 4.2. Clase `Database` (`libs/database.php`)

Implementa el patrón **Singleton** con conexión **perezosa**:

- `Database::getInstance()` devuelve siempre la misma instancia.
- `connect()` crea el objeto `PDO` **sólo la primera vez que se necesita** y lo reutiliza.
- Opciones PDO utilizadas:
  - `ERRMODE_EXCEPTION`: los errores lanzan `PDOException`.
  - `FETCH_ASSOC`: las filas se devuelven como arrays asociativos.
  - `EMULATE_PREPARES = false`: consultas preparadas reales del servidor.
- Si falla la conexión, se lanza una `HttpException` 500 sin revelar usuario ni host (salvo en `DEBUG`).

### 4.3. ¿Cómo la usa el modelo?

La clase base `Model` (`libs/model.php`) ofrece un único método:

```php
protected function db(): PDO
{
    return Database::getInstance()->connect();
}
```

Por tanto, en cualquier método de un modelo: `$stmt = $this->db()->prepare($sql);`

---

## 5. Cómo se generan el controlador, el modelo y las vistas

Para crear un nuevo módulo (por ejemplo `curso`) hay que respetar las **convenciones de nombres**,
ya que `App` y `Controller` cargan los ficheros automáticamente a partir de la URL:

| Elemento | Fichero | Clase |
|----------|---------|-------|
| Controlador | `controllers/curso.php` | `class Curso extends Controller` |
| Modelo | `models/curso.model.php` | `class cursoModel extends Model` |
| Vistas | `views/curso/{accion}/index.php` | - |
| Entidad (opcional) | `class/cursoentity.php` | `class CursoEntity` |

### 5.1. Generación del controlador

1. `App::dispatch()` hace `require_once controllers/alumno.php`.
2. `new Alumno()` ejecuta `Controller::__construct()`, que crea `$this->view = new View()`.
3. `$controller->loadModel('alumno')` busca `models/alumno.model.php`, lo incluye y crea
   `$this->model = new alumnoModel()`.
4. Se invoca la acción.

### 5.2. Generación del modelo

`loadModel()` construye el nombre `{nombre}Model`. Además, `libs/autoload.php` registra un *autoloader*
que busca por nombre de clase (en minúsculas) en `libs/`, `class/` y `models/`, de modo que
`Database`, `Model`, `View`, `HttpException`, `AlumnoEntity`... se cargan solas al usarlas.
Los controladores **no** pasan por el autoload: los carga `App` tras validar la URL.

### 5.3. Generación de las vistas

Se explica en detalle en el apartado 7.

---

## 6. Los métodos del controlador y del modelo

### 6.1. Métodos del controlador (`controllers/alumno.php`)

Cada método **público** es una **acción** accesible desde la URL. El comentario sobre cada método
indica la petición HTTP que atiende. Su trabajo es *orquestar*: recoger datos, llamar al modelo y elegir la vista.

| Método | Petición | Qué hace |
|--------|----------|----------|
| `render()` | `GET /alumno` | **Listar**: obtiene todos los alumnos y muestra la tabla |
| `new()` | `GET /alumno/new` | Muestra el formulario de alta (con la lista de cursos) |
| `create()` | `POST /alumno/create` | Procesa el formulario e inserta el alumno |
| `edit($id)` | `GET /alumno/edit/{id}` | *(actividad)* Muestra el formulario con los datos del alumno |
| `update($id)` | `POST /alumno/update/{id}` | *(actividad)* Guarda los cambios |
| `show($id)` | `GET /alumno/show/{id}` | *(actividad)* Muestra la ficha de un alumno |
| `delete($id)` | `POST /alumno/delete/{id}` | *(actividad)* Elimina un alumno |
| `order($campo)` | `GET /alumno/order/{campo}` | *(actividad)* Lista ordenado por un campo |
| `search($prompt)` | `GET /alumno/search/{prompt}` | *(actividad)* Lista los alumnos que coinciden con un texto |

Herramientas disponibles dentro de un controlador:

- `$this->model`: instancia del modelo (`alumnoModel`).
- `$this->view`: objeto vista. Se le asignan datos con `$this->view->clave = valor` y se muestra con `$this->view->render('alumno/main/index')`.
- `$this->requireMethod('POST')`: lanza un 405 si la petición no usa ese método HTTP. Es obligatorio en las acciones que **modifican datos** (crear, actualizar, borrar), que nunca deben ejecutarse por GET.
- `flash()` y `redirect()`: informar del resultado y volver a una ruta (patrón **Post/Redirect/Get**, evita reenviar el formulario al recargar).

### 6.2. Métodos del modelo (`models/alumno.model.php`)

El modelo contiene **todo el SQL**. Cada método realiza una operación sobre la BD y devuelve datos
al controlador. Reglas:

- Siempre **consultas preparadas** (`prepare` + `bindValue`/`execute`). Nunca concatenar datos del usuario en el SQL.
- Capturar `PDOException` y relanzar una `HttpException` 500.
- No generar HTML ni usar `$_POST`/`$_GET`: reciben parámetros y devuelven resultados.

| Método | Qué hace | Devuelve |
|--------|----------|----------|
| `getAlumnos()` | `SELECT` con `INNER JOIN` a `cursos`, calcula la edad con `timestampdiff` y concatena `apellidos, nombre` | `PDOStatement` (se recorre con `foreach`) |
| `insertar(AlumnoEntity $alumno)` | `INSERT` con parámetros con nombre (`:nombre`, `:dni`...) | `bool` |
| `getCursos()` | `SELECT id, nombreCorto FROM cursos` | `array` `[id => nombreCorto]` (`FETCH_KEY_PAIR`) para el `<select>` |

### 6.3. La entidad (`class/alumnoentity.php`)

`AlumnoEntity` es un objeto que representa una fila de `alumnos` (sin `id`, que genera `AUTO_INCREMENT`).
El controlador la rellena con los datos del formulario y se la pasa al modelo: así el modelo no
depende de `$_POST`. Se llama `AlumnoEntity` porque `Alumno` ya es el controlador.

---

## 7. Cómo se generan las vistas (apartado especial)

### 7.1. Piezas que intervienen

```
template/
├── layouts/main.layout.php      Esqueleto HTML completo de TODAS las páginas
└── partials/                    Fragmentos reutilizables del layout
    ├── head.partial.php         <head>: CSS
    ├── menu.partial.php         Barra de navegación principal
    ├── mensaje.partial.php      Mensajes flash / mensaje / error
    ├── footer.partial.php
    └── javascript.partial.php   Scripts (Bootstrap)

views/
├── alumno/main/index.php        Vista del listado
├── alumno/new/index.php         Vista del formulario de alta
└── alumno/partials/alumno.menu.php   Fragmento propio del módulo alumno
```

### 7.2. Paso a paso de `$this->view->render('alumno/main/index')`

La clase `View` (`libs/view.php`) hace lo siguiente:

1. **Almacena los datos.** Cuando el controlador escribe `$this->view->titulo = '...'` o
   `$this->view->alumnos = ...`, los métodos mágicos `__set`/`__get` los guardan en un array interno `$data`.
2. **Captura la vista.** `render()` llama a `capture()`:
   - `extract($this->data)` convierte cada clave en una variable local (`$alumnos`, `$titulo`...).
   - Con `ob_start()` se **captura en un buffer** el HTML que produce `views/alumno/main/index.php`
     en lugar de enviarlo al navegador.
   - El resultado se guarda en `$contenido`.
3. **Monta el layout.** `render()` incluye `template/layouts/main.layout.php`, que ya conoce `$contenido`.
4. **El layout compone la página:**

```php
<head>  <?php $this->partial('head') ?>  <title><?= e($this->titulo) ?> - <?= e(APP_NAME) ?></title> </head>
<body>
    <?php $this->partial('menu') ?>
    <main class="container">
        <?php $this->partial('mensaje') ?>   <!-- mensajes flash -->
        <?= $contenido ?>                    <!-- AQUÍ se inserta la vista concreta -->
    </main>
    <?php $this->partial('footer') ?>
    <?php $this->partial('javascript') ?>
</body>
```

Ventaja: la cabecera, el menú y el pie se escriben **una sola vez**; cada vista sólo contiene su contenido.

### 7.3. Acceso a los datos desde la vista

Dentro de una vista los datos pueden leerse de dos formas:

- Como variable: `$alumnos` (gracias a `extract`).
- Como propiedad: `$this->cursos` (la vista se ejecuta dentro del objeto `View`). Es lo que usa `alumno/new/index.php`.

### 7.4. Partials

| Método | Busca en | Ejemplo |
|--------|----------|---------|
| `$this->partial('menu')` | `template/partials/menu.partial.php` | Fragmentos comunes del layout |
| `$this->partialView('alumno/partials/alumno.menu')` | `views/alumno/partials/alumno.menu.php` | Fragmentos propios de un módulo (recibe también los datos de la vista) |

Si el fichero no existe se lanza una `HttpException` 500.

### 7.5. Buenas prácticas en las vistas

- **Siempre escapar** lo que viene de la BD o del usuario: `<?= e($a['nombre']) ?>`.
- Usar la sintaxis alternativa `foreach: ... endforeach;` / `if: ... endif;`.
- Generar enlaces con `url()`, nunca rutas escritas a mano.
- Las operaciones que modifican datos (borrar) se hacen con un `<form method="post">`, no con un enlace.
- La vista no contiene consultas SQL ni lógica de negocio.

---

## 8. Funcionalidad LISTAR alumnos

**URL:** `GET /alumno` -> `alumno/render` (se llama `render` por ser `DEFAULT_METHOD`).

1. **`App`** localiza `controllers/alumno.php`, crea `Alumno`, carga `alumnoModel` y llama a `render()`.
2. **Controlador** (`Alumno::render`):
   ```php
   $this->view->titulo  = 'Tabla de Alumnos - FP MVC';
   $this->view->alumnos = $this->model->getAlumnos();
   $this->view->render('alumno/main/index');
   ```
3. **Modelo** (`alumnoModel::getAlumnos`): prepara y ejecuta un `SELECT` con `INNER JOIN cursos`,
   calcula la edad y ordena por `id`. Devuelve el `PDOStatement` ya ejecutado.
4. **Vista** (`views/alumno/main/index.php`):
   - Carga el menú del módulo con `partialView('alumno/partials/alumno.menu')`.
   - Recorre `$alumnos` con `foreach` y pinta una fila por alumno, escapando con `e()`.
   - Cada fila lleva los botones **Ver**, **Editar** y **Eliminar** (este último es un formulario POST con confirmación JS).
   - El pie muestra el total con `$alumnos->rowCount()`.

---

## 9. Funcionalidad AÑADIR nuevo alumno

Intervienen **dos peticiones**: una para mostrar el formulario y otra para procesarlo.

### 9.1. Mostrar el formulario: `GET /alumno/new`

1. `Alumno::new()` pide al modelo `getCursos()` y los pasa a la vista como `$this->view->cursos`.
2. Muestra `views/alumno/new/index.php`.
3. La vista genera el formulario con `action="<?= url('alumno/create') ?>" method="POST"`, y un
   `<select name="curso_id">` dinámico:
   ```php
   <?php foreach ($this->cursos as $indice => $curso): ?>
       <option value="<?= $indice ?>"><?= $curso ?></option>
   <?php endforeach; ?>
   ```
   El `value` es el `id` del curso y el texto, su `nombreCorto`.
   Los atributos `name` de los campos deben coincidir con las claves de `$_POST` que lee el controlador.

### 9.2. Procesar el formulario: `POST /alumno/create`

1. `Alumno::create()` llama a `requireMethod('POST')` (si se entra por GET -> error 405).
2. Lee los campos de `$_POST` con el operador `??` para dar valores por defecto, y convierte `curso_id` a `int`.
3. Crea un `AlumnoEntity` con esos datos.
4. Llama a `$this->model->insertar($alumno)`.
5. El modelo ejecuta un `INSERT` preparado con `bindValue` (tipos `PDO::PARAM_STR`/`PARAM_INT`) y devuelve `true`/`false`.
6. El controlador informa con `flash('success'|'danger', ...)` y hace `redirect()`:
   - Éxito -> `alumno` (listado, donde se muestra el mensaje).
   - Error -> `alumno/new`.

**Nota:** `create()` no tiene vista propia: es una acción que procesa y redirige (patrón Post/Redirect/Get).
El mensaje *flash* se guarda en `$_SESSION`, sobrevive a la redirección y `mensaje.partial.php` lo muestra y lo borra
(`flash_pull()`).

> Mejora pendiente (comentada en el código): añadir **validaciones** de los datos en el servidor
> (campos obligatorios, formato de email/DNI, DNI duplicado, etc.).

---

## 10. ACTIVIDAD PARA 2º DAW (DWES)

### Enunciado

Partiendo del proyecto `01-alumnos-fp-mvc`, que ya implementa **listar** y **añadir** alumno, completar el CRUD
implementando las siguientes funcionalidades. **Respeta la arquitectura MVC**: el SQL va en el modelo, el HTML en las vistas
y el controlador sólo coordina.

> Los métodos vacíos del controlador (`edit`, `update`, `show`, `delete`, `order`, `search`) y los comentarios
> `TODO` del código indican dónde trabajar.

### 10.1. Mostrar alumno (`show`)

- **URL:** `GET /alumno/show/{id}`
- **Modelo:** crear `getAlumno($id)` que devuelva todos los datos del alumno (incluido el nombre del curso) o `null`/`false` si no existe.
- **Controlador:** `show(int $id)`: si no existe, lanzar `HttpException` 404; si existe, pasar los datos a la vista.
- **Vista:** crear `views/alumno/show/index.php` con la ficha completa (sólo lectura) y un botón *Volver*.

### 10.2. Actualizar alumno (`edit` + `update`)

- **URLs:** `GET /alumno/edit/{id}` y `POST /alumno/update/{id}`
- **Modelo:** reutilizar `getAlumno($id)` y `getCursos()`; crear `update(AlumnoEntity $alumno, int $id)` con `UPDATE ... WHERE id = :id`.
- **Controlador:**
  - `edit`: recuperar alumno y cursos, y mostrar la vista (404 si no existe).
  - `update`: `requireMethod('POST')`, recoger datos, crear `AlumnoEntity`, llamar al modelo, `flash()` y `redirect()`.
- **Vista:** crear `views/alumno/edit/index.php` (parecida a `new`) con los campos **rellenos** (`value="<?= e(...) ?>"`)
  y el curso actual seleccionado (`selected`). El formulario debe enviarse por POST a `alumno/update/{id}`.

### 10.3. Eliminar alumno (`delete`)

- **URL:** `POST /alumno/delete/{id}` (ya está el formulario con confirmación en la vista del listado).
- **Modelo:** `delete(int $id)` con `DELETE FROM alumnos WHERE id = :id`.
- **Controlador:** `requireMethod('POST')`, llamar al modelo, informar con `flash()` y redirigir a `alumno`.

### 10.4. Ordenar alumnos (`order`)

- **URL:** `GET /alumno/order/{campo}` (campos: `id`, `alumno`, `email`, `nacionalidad`, `dni`, `edad`, `curso`).
- **Modelo:** crear `getAlumnosOrdenados($campo)` (o ampliar `getAlumnos` con un parámetro de ordenación).
- **Seguridad (importante):** un nombre de columna **no se puede pasar como parámetro** de una consulta preparada.
  Hay que validarlo contra una **lista blanca** de campos permitidos antes de añadirlo a `ORDER BY`.
  Si el campo no es válido, usar un orden por defecto o lanzar un 404.
- **Vista:** reutilizar `alumno/main/index`. Enlazar cada opción del menú *Ordenar por* a `url('alumno/order/campo')`
  en `views/alumno/partials/alumno.menu.php`.

### 10.5. Buscar alumnos (`search`)

- **URL:** `GET /alumno/search/{prompt}`
- **Modelo:** crear `buscar($prompt)` con `WHERE` y `LIKE` sobre varias columnas (nombre, apellidos, email, dni, curso...).
  Usar consulta preparada y poner los comodines `%` en el **valor** del parámetro, no en el SQL:
  ```php
  $stmt->bindValue(':prompt', '%' . $prompt . '%', PDO::PARAM_STR);
  ```
- **Vista:** reutilizar `alumno/main/index`. En `alumno.menu.php` el formulario de búsqueda envía el término por GET
  con `name="term"`, pero la ruta espera el término en la URL (`/alumno/search/{prompt}`).
  **Reto:** decidir cómo resolverlo (por ejemplo, con JavaScript que construya la URL, o con un método intermedio
  en el controlador que lea `$_GET['term']` y redirija).

### 10.6. Requisitos generales

1. Todas las consultas deben ser **preparadas**.
2. Capturar `PDOException` en el modelo y lanzar `HttpException`.
3. **Escapar** con `e()` toda salida en las vistas.
4. Usar `flash()` y `redirect()` tras las operaciones que modifican datos.
5. Las acciones que modifican datos sólo aceptan **POST**.
6. Usar `url()` para todos los enlaces y `action` de formularios.
7. **Ampliación opcional:** añadir validaciones en servidor a `create()` y `update()` (campos obligatorios, email válido,
   formato de DNI, DNI único) mostrando los errores en el formulario.
8. **Ampliación opcional:** mantener el criterio de orden/búsqueda tras otras operaciones.

### 10.7. Criterios de evaluación (propuesta)

| Criterio | Peso |
|----------|------|
| Funcionalidad `show` | 10 % |
| Funcionalidad `edit` / `update` | 25 % |
| Funcionalidad `delete` | 15 % |
| Funcionalidad `order` (con lista blanca) | 20 % |
| Funcionalidad `search` | 20 % |
| Respeto de la arquitectura MVC, seguridad y calidad del código | 10 % |


