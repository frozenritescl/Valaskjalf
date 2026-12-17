# Valaskjalf · frozenrites.cl

Archivos de la página web de **Frozen Rites** ([frozenrites.cl](https://frozenrites.cl)): el Ritual diario de discos de metal, la agenda de conciertos en Chile y la comunidad de tiendas de la escena. Tiene estética de fanzine fotocopiado y cada Ritual va en español y en inglés.

## Dónde está alojado

| Qué | Dónde |
| --- | --- |
| Dominio `frozenrites.cl` | Registrado en [NIC Chile](https://www.nic.cl) (se renueva cada año en nic.cl). |
| DNS | Apuntan a los servidores de nombre de ProNetworking (`ns2.pronetworking.cl`). |
| Hosting y código del sitio en línea | ProNetworking, administrado por un amigo de Frozen Rites. |
| Panel de administración | [frozenrites.cl/admin](https://frozenrites.cl/admin) (hecho con Filament). |
| Correo de contacto del sitio | contacto@frozenrites.cl |

Este repositorio no guarda contraseñas ni datos de acceso. Esos quedan fuera de GitHub.

## Cómo se publica

### Contenido del día a día (panel /admin)

Casi todo se publica desde el panel, sin tocar código:

1. Entrar a `frozenrites.cl/admin` con la cuenta del sitio.
2. **Rituales**: crear o editar el Ritual (número, orden, banda, disco, año, bajada), llenar la ficha en español y en inglés, pegar la reseña larga en *Text es* y *Text en*, subir la lámina de Instagram (versión ES y EN) y el link de YouTube (solo canales oficiales de la banda o del sello). Marcar *Publicado* y guardar.
3. **Conciertos**: agregar fecha, hora, lugar, comuna, link de entradas, afiche y logos de las bandas (en orden de salida). También se pueden importar varios de una vez desde una planilla como la de `contenido/conciertos/`.
4. **Comunidad, Muro y Ferias**: aprobar las tiendas y publicaciones que llegan desde el formulario *Súmate*.
5. **Textos y ajustes**: nombre del sitio, pestañas del menú, pie de página, Instagram y correo que recibe los avisos.

Lo que se guarda en el panel aparece de inmediato en el sitio.

### Cambios de diseño o de código

El diseño, las plantillas y el código del panel viven en el hosting de ProNetworking. Esos cambios los hace quien tiene acceso a esos archivos (hoy, el amigo que administra el hosting): se editan los archivos y se suben al servidor por el panel del hosting o por FTP.

## Qué hay en este repositorio

```
sitio-estatico/        Primera versión del sitio, en una sola página (index.html + img/).
                       Se puede abrir directo en el navegador o subir tal cual a cualquier hosting.
herramientas/          armar_sitio.py: script que generó sitio-estatico/ desde la maqueta original
                       (la maqueta de origen no está guardada acá).
contenido/
  rituales/
    resenas/es/        Reseñas largas de los Rituales I a XIII en español (campo Text es del panel).
    resenas/en/        Las mismas reseñas en inglés (campo Text en).
    laminas/           Láminas de Instagram de cada Ritual (ES y EN), las que se suben al panel.
  conciertos/          Planilla de conciertos importada al panel el 12 de diciembre de 2026.
```

### Lo que todavía no está acá

- **El código del sitio en línea** (plantillas, estilos, panel /admin y base de datos) está en el servidor de ProNetworking y no hay una copia fuera de él. Para tenerlo acá, quien administra el hosting puede descargar los archivos del sitio (sin el archivo `.env` ni otros con contraseñas) y subirlos a este repositorio, por ejemplo en una carpeta `app/`.
- Láminas en inglés de los Rituales II a VII (no existen todavía).
- El Ritual XIV se agrega cuando esté publicado en el sitio.

## Reglas para este repositorio

- El repositorio es público: nunca subir contraseñas, archivos `.env`, claves de API ni datos de acceso al hosting o al panel.
- La información de discos y bandas se revisa primero en [Encyclopaedia Metallum](https://www.metal-archives.com).
