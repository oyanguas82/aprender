# Aprender logica de programacion con PHP

Proyecto educativo en PHP organizado con una arquitectura simple y extensible.

## Estructura

- `public/`: punto de entrada publico y assets.
- `bootstrap/`: autoload y armado de dependencias.
- `config/`: datos iniciales de lecciones y proyectos.
- `storage/`: datos locales generados por la app, ignorados por Git.
- `src/Controller/`: controladores de la aplicacion.
- `src/Core/`: piezas de infraestructura propia, como contenedor y vistas.
- `src/Domain/`: modelos del dominio educativo.
- `src/Repository/`: contrato y fuente de datos de aprendizaje.
- `src/Service/`: casos de uso como importacion, respuestas y analisis.
- `src/Support/`: utilidades transversales.
- `views/`: plantillas PHP y parciales.

## Principios usados

- Front Controller: `public/index.php` recibe la peticion.
- MVC ligero: controlador, modelos de dominio y vistas separadas.
- Repository Pattern: el controlador depende de `LearningRepositoryInterface`, no de arrays concretos.
- Dependency Injection: las dependencias se arman en `bootstrap/app.php`.
- Single Responsibility: cada clase tiene una tarea puntual.
- Open/Closed: se puede cambiar el repositorio sin modificar el controlador.
- Dependency Inversion: el controlador usa una interfaz para obtener el contenido.

## Modulos

- Inicio: muestra la ruta de aprendizaje y accesos por rol.
- Aprendiz: ingreso por numero de documento, actividades, puntaje, avance e historial.
- Instructor: ingreso con clave, importacion de aprendices y dashboard grupal.
- Importador: acepta `.xlsx` y `.csv` sin dependencias externas.
- Analisis: calcula avance, promedio, intentos, actividades pendientes y temas por reforzar.
- Base de datos: usa JSON en local por defecto y MySQL en hosting al activar `config/local.php`.

## Columnas para importar aprendices

El archivo debe incluir una columna de documento para permitir el ingreso del aprendiz. Se aceptan encabezados como `Documento`, `Numero de Documento`, `Número de Documento`, `Identificacion` o `Cedula`.

Tambien debe incluir:

- `Nombre`
- `Apellidos`
- `Estado`
- `Fecha de Nacimiento`
- `Celular`
- `Correo Electronico` o `Correo Electrónico`
- `Direccion de Residencia` o `Dirección de Residencia`
- `EPS`
- `Tipo de Poblacion` o `Tipo de Población`
- `Tipo de Vulnerabilidad`
- `Discapacidad`

## Acceso del instructor

La clave inicial local es:

```text
1234
```

Puedes cambiarla configurando la variable de entorno `INSTRUCTOR_PIN`.

## Ejecutar

```bash
php -S 127.0.0.1:8087 -t public
```

Luego abre:

```text
http://127.0.0.1:8087/
```

## Despliegue

Para conectar el repositorio con hosting compartido mediante SSH, revisa:

```text
docs/deploy-hostinger.md
```

La configuracion MySQL de produccion debe ir en `config/local.php`, que no se sube a Git.
