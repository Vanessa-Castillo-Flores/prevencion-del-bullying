# 📘 Plantilla de Documentación Técnica (README.md)
> **Materia:** Implementación de Aplicaciones Web  
> **Semana 14:** Documentación Técnica, Estructura y Proceso de Despliegue  
> **Instrucciones:** Sustituye los textos entre corchetes `[COMPLETAR AQUÍ]` con la información específica de tu sitio web.

---

## 📌 1. Información General del Proyecto

* **Nombre del Proyecto:**Prevencion bullying ("Romper el silencio )
* **Institución:** Centro de Bachillerato Tecnológico Industrial y de Servicios No. 49 "José Santana"
* **Equipo de Desarrollo / Autores:**
  * Nelly Danae Chavez Lopez - Rol: Líder de Proyecto / Interactividad y validaciones
  * Vanessa Daniela Castillo Flores - Rol: Programación y lógica del servidor
  * Valeria Patzily Flores Plascencia - Rol: Diseño y maquetación web
* **Grupo y Turno:** 5º Semestre - Grupo E
* **Profesor(a):** Dunia Luna Martinez
* **Enlace al Repositorio en GitHub:** `[https://github.com/Vanessa-Castillo-Flores/prevencion-del-bullying]`
* **Enlace al Sitio Web Publicado:** `[https://prevencion-del-bullying.infinityfreeapp.com]`

---

## 🎯 2. Descripción General y Propósito del Sitio

### 2.1 ¿Qué es este sitio web?
Este es un sitio web informativo, que ayuda a las personas que sufren de acoso en su lugar de trabajo o escuela, a pedir ayuda a través de los diferentes apartados que incluye nuestra pagina, como lo es: consejeria donde puedes encontrar recomendaciones y consejos en caso de una situacion de bullying, otro apartado importante ademas de los informativos es el de numeros de emergencia el cual funciona para que las personas puedan saber cuales son los numeros de emergencia de mexico asi como el del plantel educativo en caso de estudiar en el cbtis 49, y llamar en caso de crisis, o situaciones que requieren ayuda profesional.

### 2.2 Problema que resuelve
* Punto 1 - En caso de que seas agredid@ fisicamente o mentalmete contamos con los numeros de emergencias principales esa llamada podria salvar tu vida.
* Punto 2 - Ofrece un espacio seguro y con opción anónima en la sección de mensajería para que cualquier persona pueda expresarse o pedir apoyo sin miedo a burlas o amenazas.
* Punto 3 - Te da una orientación clara en el apartado de consejería e información preventiva para reconocer los tipos de bullying que son físico, verbal, social y cibernético y saber que hacer si te pasa a ti o a un compañero.

### 2.3 Público Objetivo
1. **Estudiantes de 12 a 25 años:** Para pedir ayuda, confesar su caso, y saber que hacer en caso de que esa persona sea bulead@.
2. **Docentes y Orientadores:** Para saber que es lo que esta pasando con los estudiantes, y para brindar a ellos tambien la ayuda necesaria.

---

## 💻 3. Requisitos del Sistema y Stack Tecnológico

|   Capa / Herramienta     | Tecnología / Programa | Versión Recomendada |              Función en el Proyecto                  |
| **Frontend**             | html5,css3,JavaScript |    HTML5 y CSS3     |   Diseño visual, estilos y funciones interactivas    |
| **Backend**              |        PHP/PDO        | PHP 8.0 o superior  |Validación de formularios, sesiones y conexión segura.|
| **Base de Datos**        |    MySQL/ MariaDB     |     MySQL 8.0       |           Guarda mensajes y encuestas.               |
| **Servidor Local**       |  XAMPP Apache y mySQL |     XAMPP 8.0+      |           Pruebas locales (`localhost`)              |
| **Hosting Remoto**       |     InfinityFree      |Plan Web PHP + MySQL |                  Publicar web                        |
| **Gestión BD Remota**    |       phpMyAdmin      |   phpMyAdmin 5.x    |              Administra tablas y datos               |
| **Transferencia FTP**    |       Filezilla       |    FileZilla 3.x    |                  Sube archivos                       |
| **Control de Versiones** |     Git y Github      |      Git 2.40+      |            Respaldo y trabajo en equipo.             |
| **Editor de Código**     |   Visual Studio Code  |    Git 2.40+        |           Edición del código del proyecto.           |

---

## 📁 4. Estructura de Directorios del Proyecto

```text
rompe_el_silencio/
├── css/
│   └── estilos.css            # Estilos visuales y diseño responsivo
├── js/
│   └── validaciones.js        # Interactividad y validaciones en el navegador
├── img/
│   ├── logo.png               # Logotipo del proyecto
│   └── banner.webp            # Imagen principal optimizada
├── db.php                     # Conexión segura a la base de datos (PDO)
├── index.php                  # Página de inicio (información sobre bullying)
├── consejeria.php             # Orientación y recomendaciones ante el acoso
├── numeros_emergencia.php     # Líneas de emergencia y contacto CBTIS 49
├── contacto.php               # Mensajería de convivencia (con opción anónima)
├── login.php                  # Acceso protegido para la encuesta
├── formulario.php             # Encuesta diagnóstica de 25 preguntas
├── schema.sql                 # Script de tablas para phpMyAdmin
└── README.md                  # Documentación técnica del proyecto
```

### Descripción de Archivos Clave:
* **`consejeria.php`**:Muestra consejos, recomendaciones y pasos a seguir si alguien sufre de bullying. 
* **`contacto.php`**:Tiene el buzón de mensajeria de convivencia con la opccion de que sea anonimo y guarda lo que se envia a la base de datos.  
* **`estilos.css`**:Defiende los colores, letras y el diseño general que comparten varias secciones del sitio.
* **`formulario.php`**:Contiene la encuesta de 25 preguntas y procesa las respuestas enviadas.
* **`index.php`**:Es la pagina principal del sitio; explica que es el bullying, sus tipos y como lo pueden prevenir.
* **`login.php`**:Controla el inicio de sesión para solo alumnos registrados puedan entrar a contestar la encuesta.
* **`numeros_emergencia.php`**:Incluye las lineas de ayuda 24/7 en mexico y los datos de contacto del cbtis 49.
* **`scripts.js`**:Agrega las funciones interactivas en el navegador, como validaciones en formularios, contadores o alertas.
* **`consejeria.css`**:Da formato y acomodo visual especifico a la pagina de consejeria.
* **`contacto.css`**:Acomoda el diseño del formulario y los mensajes en la sección de contacto. 
* **`formulario.css`**:Define los estilos visuales y el diseño de las preguntas de la encuesta.
* **`index.css`**:Contiene los estilos propios de la página de inicio.
* **`login.css`**:Da estilo al cuadro y campos de inicio de sesión.
* **`numeros_emergencia.css`**:Ordena visualmente las tarjetas y botones de los teléfonos de ayuda.

---

## 🛠️ 5. Guía de Instalación y Configuración Local (XAMPP)

1. **Clonar Repositorio:**
   ```bash
   cd C:/xampp/htdocs/
   git clone: https://github.com/Vanessa-Castillo-Flores/prevencion-del-bullying
   ```
2. **Iniciar Servidores en XAMPP Control Panel:** Iniciar Apache y MySQL.
3. **Importar Base de Datos:**
   * Entrar a `http://localhost/phpmyadmin`.
   * Crear base de datos local e importar `schema.sql`.
4. **Verificar `db.php` Local:**
   ```php
   $host = 'localhost';
   $dbname = 'cbtis_web';
   $user = 'root';
   $password = '';
   ```
5. **Prueba en Navegador:** Abrir `http://localhost/tu_proyecto/index.php`.

---

## 🚀 6. Guía de Despliegue en Producción (InfinityFree + FileZilla)

1. **Crear Base de Datos Remota:** En InfinityFree ⟶ MySQL Databases ⟶ Abrir phpMyAdmin ⟶ Ejecutar script SQL de la tabla.
2. **Actualizar `db.php` para Producción:**
   ```php
   $host     = "sqlXXX.infinityfree.com";
   $dbname   = "epiz_XXXX_web";
   $user     = "epiz_XXXX";
   $password = "CLAVE_ASIGNADA";
   ```
3. **Subir por FTP en FileZilla:**
   * Conectar con Servidor FTP (`ftpupload.net`), Usuario (`epiz_XXXX`), Puerto 21.
   * Transferir todos los archivos locales dentro de la carpeta pública **`htdocs`**.
   * Confirmar que el archivo inicial sea `index.php`.

---

## 🛡️ 7. Arquitectura de Datos y Seguridad Web

### 7.1 Esquema de la Tabla `mensajes`
| Campo | Tipo | Llave | Descripción |
| :--- | :--- | :--- | :--- |
| `id` | `INT` | Primary Key | Identificador numérico automático de cada mensaje. |
| `mensaje` | `VARCHAR(500)` | NOT NULL | Contenido del mensaje enviado (hasta 500 caracteres). |
| `anonimo` | `TINYINT(1)` | DEFAULT 1 | Indica si el envío se marcó como anónimo. |
| `fecha` | `TIMESTAMP` | DEFAULT | Fecha y hora en que se guardó el registro. |

### 7.2 Medidas de Seguridad
1. **Consultas preparadas con PDO:** Ayudan a evitar que se alteren las consultas SQL directamente desde el código PHP.
2. **Limpieza de texto (XSS):** Se usa `htmlspecialchars()` al mostrar datos para que nadie pueda meter scripts o etiquetas HTML dañinas.
3. **Validación en dos partes:** Se revisan los datos primero en el formulario del navegador y después en PHP antes de guardarlos, además de exigir inicio de sesión donde corresponde.

---

## 📊 8. Control de Calidad: Pruebas y Rendimiento

* **Pruebas funcionales:** envío correcto del buzón de convivencia (`contacto.php`), funcionamiento de la opción anónima, bloqueo de campos vacíos, validación de inicio de sesión (`login.php`), envío de la encuesta de 25 preguntas (`formulario.php`) y comprobación de los registros guardados en phpMyAdmin.
* **Pruebas de seguridad:** protección de rutas para que nadie entre a la encuesta sin iniciar sesión, bloqueo de caracteres maliciosos como `' OR 1=1 --` mediante consultas preparadas (PDO) y sanitización de texto (`<script>alert(1)</script>`) para evitar ejecución de código en los mensajes.
* **Auditoría Lighthouse y compatibilidad:** * Resultado obtenido:
 * Móvil: Rendimiento 91, Accesibilidad 93, Prácticas recomendadas 100, SEO 91.
 * Escritorio: Rendimiento 72, Accesibilidad 93, Prácticas recomendadas 96, SEO 91.

---

## 🔄 9. Flujo de Trabajo con Git y GitHub

```bash
git status
git add .
git commit -m "Semana 14: Finaliza documentación técnica README.md"
git push origin main
```

---

## 📝 10. Conclusiones

Con el proyecto **Prevención bullying ("Rompe el silencio")** buscamos ofrecer un espacio accesible y claro para los estudiantes del CBTIS 
49 donde puedan informarse sobre el acoso escolar, consultar números de ayuda y expresar lo que viven de forma segura, incluso de manera 
anónima.

Documentación técnica estructurada para mantener la trazabilidad, seguridad y despliegue del proyecto web.
