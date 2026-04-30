# Aprender logica de programacion con PHP

Proyecto educativo en PHP organizado con una arquitectura simple y extensible.

## Estructura

- `public/`: punto de entrada publico y assets.
- `bootstrap/`: autoload y armado de dependencias.
- `config/`: datos iniciales de lecciones y proyectos.
- `src/Controller/`: controladores de la aplicacion.
- `src/Core/`: piezas de infraestructura propia, como contenedor y vistas.
- `src/Domain/`: modelos del dominio educativo.
- `src/Repository/`: contrato y fuente de datos de aprendizaje.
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

## Ejecutar

```bash
php -S 127.0.0.1:8087 -t public
```

Luego abre:

```text
http://127.0.0.1:8087/
```
