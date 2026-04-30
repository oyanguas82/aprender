# Despliegue en hosting con GitHub y SSH

Esta guia aplica para hosting compartido tipo Hostinger/cPanel con soporte de Git.

## 1. Agregar la clave publica en GitHub

En GitHub:

1. Abre el repositorio `oyanguas82/aprender`.
2. Entra a `Settings`.
3. Abre `Deploy keys`.
4. Pulsa `Add deploy key`.
5. Titulo sugerido: `Hostinger br-asc-web1436`.
6. Pega la clave publica SSH generada por el hosting.
7. Deja desmarcado `Allow write access`.
8. Guarda la clave.

La clave publica se usa para que el hosting pueda leer el repositorio. No se guarda dentro del codigo.

## 2. Conectar el repositorio en el hosting

En el panel del hosting, usa:

```text
Repositorio SSH: git@github.com:oyanguas82/aprender.git
Rama: main
```

Si el panel pide ruta de despliegue, usa una de estas opciones:

- Mejor opcion: apuntar el dominio a la carpeta `public`.
- Opcion compatible: clonar el proyecto completo en `public_html`; el `index.php` de la raiz cargara la app y las reglas `.htaccess` protegeran carpetas internas.

## 3. Configurar permisos

La aplicacion necesita escribir en:

```text
storage/
storage/uploads/
```

Permisos sugeridos:

```text
775 para carpetas
664 para archivos
```

## 4. Seguridad

- No subir `storage/app.json` al repositorio.
- No subir archivos reales importados de aprendices.
- Cambiar la clave inicial del instructor.

La clave de instructor por defecto es:

```text
1234
```

En produccion, configura la variable de entorno:

```text
INSTRUCTOR_PIN=tu_clave_segura
```

## 5. Actualizar la web

Cuando hagas cambios:

```bash
git add -A
git commit -m "Descripcion del cambio"
git push
```

Despues, desde el panel del hosting, ejecuta `Pull` o `Deploy` para traer la ultima version.
