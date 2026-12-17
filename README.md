# Sistema de Solicitudes Estudiantiles UEES

Materia: Lenguajes de Programación | Periodo: 2026-2 | Estado: En desarrollo

## Equipo de trabajo

[Briana Chang](https://github.com/brichang625) · Grupo 3, Revisión y Consejo. [Ver los cuatro equipos y sus aportes](#créditos).

## Capturas / Demo

Vistas del módulo de Revisión y Consejo con datos de prueba.

![Bandeja del asistente](docs/screenshots/main.png)

[Director](docs/screenshots/director.png) · [Agendas](docs/screenshots/agendas.png) · [Resoluciones](docs/screenshots/resoluciones.png)

## Funcionalidad

- [x] Crear solicitudes desde el portal del estudiante. [Commit](https://github.com/sandbox-lab-david/proyecto-integrador/commit/3499c863f0c4ee5f61ae43e871f7624aaf31e020)
- [x] Revisar expedientes, preparar agendas y registrar resoluciones. [Commit](https://github.com/sandbox-lab-david/proyecto-integrador/commit/f3d963a7e4c6fef1004cf6dedc3b955d0554051c)
- [x] Integrar las consultas del portal con Prolog. [Commit](https://github.com/sandbox-lab-david/proyecto-integrador/commit/72e675fc33b161eb6339e5098662b450f6751fdb)

## Tecnologías

`PHP` | `Laravel` | `Blade` | `PostgreSQL` | `SWI-Prolog` | `Vite`

## Ejecución

```bash
git clone https://github.com/sandbox-lab-david/proyecto-integrador.git
cd proyecto-integrador
```

Requiere PHP 8.2 o posterior, Composer 2, Node.js 20.19 o 22.12 en adelante y PostgreSQL 14 o posterior. Consulta las extensiones en la [guía local](docs/instalacion/instalacion-local.md).

```bash
git checkout develop
composer install
npm install
cp .env.example .env
php artisan key:generate
```

Crea una base de pruebas vacía y configura su conexión en `.env`.

```bash
php artisan migrate --seed
npm run build
php artisan serve
```

Abre http://localhost:8000 y revisa el [acceso por roles](docs/desarrollo/acceso-y-roles.md). Para el chatbot, inicia también el [servidor Prolog](docs/instalacion/servidor-prolog.md).

## Métricas de Progreso

| Indicador | Valor |
|---|---:|
| [Commits totales](https://github.com/sandbox-lab-david/proyecto-integrador/commits/develop/) | 50 |
| [Issues](https://github.com/sandbox-lab-david/proyecto-integrador/issues?q=is%3Aissue) / [PRs fusionados](https://github.com/sandbox-lab-david/proyecto-integrador/pulls?q=is%3Apr+is%3Amerged) | 0 / 50 |
| Cobertura de pruebas | Sin medir |
| Última actualización | 2026-12-17 |

Rama `develop`. Incluye la integración de esta documentación.

## Reflexión y Aprendizajes

- **Habilidades desarrolladas.** En Revisión y Consejo aprendí a coordinar las decisiones de distintos roles sobre una misma solicitud.

- **Qué funcionó bien.** El identificador del expediente permite relacionar las bandejas con las agendas y resoluciones sin depender del nombre del estudiante.

- **Qué se podría mejorar.** Probaría el caso en que dos asistentes intentan agendar la misma solicitud y verificaría que solo se registre una vez.

- **Conceptos clave aplicados.** Control de acceso por roles, estados, persistencia relacional e integración entre PHP y Prolog.

---

Aplicación web en Laravel para que los estudiantes de la UEES pidan sus trámites académicos, las facultades los revisen y los lleven al Consejo, con un chatbot que responde con reglas en Prolog. La construyeron 4 grupos, cada uno a cargo de un módulo.

## Créditos

### Grupo 1 · Administración académica

<p>
  <img alt="Módulo 1: Administración académica" src="https://img.shields.io/badge/M%C3%B3dulo%201-Administraci%C3%B3n%20acad%C3%A9mica-781c35">
</p>

<table>
  <tr>
    <td align="center" width="20%">
      <a href="https://github.com/fcostar25"><img src="https://github.com/fcostar25.png?size=120" width="100" alt="Foto de perfil de fcostar25"></a><br>
      <b>Fernando Costa Rosales</b><br>
      <a href="https://github.com/fcostar25">fcostar25</a>
    </td>
    <td align="center" width="20%">
      <a href="https://github.com/GdavidM"><img src="https://github.com/GdavidM.png?size=120" width="100" alt="Foto de perfil de GdavidM"></a><br>
      <b>Guillermo David Motoche Mendez</b><br>
      <img alt="Scrum Master" src="https://img.shields.io/badge/Scrum%20Master-781c35?style=for-the-badge"><br>
      <a href="https://github.com/GdavidM">GdavidM</a>
    </td>
    <td align="center" width="20%">
      <a href="https://github.com/jorgemedinauees"><img src="https://github.com/jorgemedinauees.png?size=120" width="100" alt="Foto de perfil de jorgemedinauees"></a><br>
      <b>Jorge Luis Medina Riofrio</b><br>
      <a href="https://github.com/jorgemedinauees">jorgemedinauees</a>
    </td>
    <td align="center" width="20%">
      <a href="https://github.com/JoseTroya-coder"><img src="https://github.com/JoseTroya-coder.png?size=120" width="100" alt="Foto de perfil de JoseTroya-coder"></a><br>
      <b>Jose Luis Troya Alava</b><br>
      <a href="https://github.com/JoseTroya-coder">JoseTroya-coder</a>
    </td>
    <td align="center" width="20%">
      <a href="https://github.com/jBrito2002"><img src="https://github.com/jBrito2002.png?size=120" width="100" alt="Foto de perfil de jBrito2002"></a><br>
      <b>Jose Rafael Brito Chamorro</b><br>
      <a href="https://github.com/jBrito2002">jBrito2002</a>
    </td>
  </tr>
</table>

**Rama de trabajo:** `grupo-3/modulo-administracion` (los cambios llegan a `develop` por *pull request*).

#### Qué hicimos

Construimos la **Administración académica**: la base sobre la que trabajan los demás módulos. Mantenemos los catálogos académicos, el personal y sus cuentas, la importación de datos del SIAC, el marco común de las páginas y el acceso por roles.

| Función | Qué hace |
|---|---|
| **Marco común** | Barra superior con el logo de la UEES y menú lateral `<x-layouts.app>`, que comparten todas las páginas del sistema; cada grupo solo pone su contenido y su menú |
| **Acceso y roles** | Inicio de sesión con Laravel Breeze, roles reales (`admin`, `asistente`, `director`, `docente`, `consulta`), rutas protegidas y que cada usuario llegue a la pantalla de su módulo |
| **Cuentas sin registro público** | Las cuentas de estudiantes se crean al importarlos del SIAC y las del personal al registrarlo; el estudiante entra la primera vez con su código estudiantil y el personal con una contraseña temporal, y los dos crean la suya al entrar |
| **Estructura académica** | Administrar facultades, carreras, mallas, periodos académicos, materias, paralelos y docentes |
| **Personas** | Administrar el personal, los directores de carrera, las cuentas de acceso y los roles |
| **Importaciones SIAC** | Cargar archivos de Excel con plantillas, vista previa, historial y descarga de errores en CSV, mostrando todos los errores de cada fila |
| **Contratos para los otros grupos** | Servicios, middleware, componentes, enums, *factories* y una API interna que los demás módulos usan para leer los datos académicos |
| **Datos de prueba y documentación** | Usuarios y datos de prueba con `migrate:fresh --seed`, manual por perfil y diagrama del modelo de datos (19 tablas) |

#### Agradecimientos

Un enorme agradecimiento a nuestro Scrum Master, **David Motoche**, por toda la gestión y la ayuda durante el desarrollo del proyecto.

---

### Grupo 2 · Portal del estudiante

<p>
  <img alt="Módulo 2: Portal del estudiante" src="https://img.shields.io/badge/M%C3%B3dulo%202-Portal%20del%20estudiante-781c35">
</p>

<table>
  <tr>
    <td align="center" width="25%">
      <a href="https://github.com/Juan04A"><img src="https://github.com/Juan04A.png?size=120" width="100" alt="Foto de perfil de Juan04A"></a><br>
      <b>Juan Sebastián Araujo Pacheco</b><br>
      <a href="https://github.com/Juan04A">Juan04A</a>
    </td>
    <td align="center" width="25%">
      <a href="https://github.com/AlejandraIturralde"><img src="https://github.com/AlejandraIturralde.png?size=120" width="100" alt="Foto de perfil de AlejandraIturralde"></a><br>
      <b>María Alejandra Iturralde Zamora</b><br>
      <a href="https://github.com/AlejandraIturralde">AlejandraIturralde</a>
    </td>
    <td align="center" width="25%">
      <a href="https://github.com/NathalyYcaza"><img src="https://github.com/NathalyYcaza.png?size=120" width="100" alt="Foto de perfil de NathalyYcaza"></a><br>
      <b>Gina Nathaly Ycaza Laínez</b><br>
      <a href="https://github.com/NathalyYcaza">NathalyYcaza</a>
    </td>
    <td align="center" width="25%">
      <a href="https://github.com/MarcusLopez-ING"><img src="https://github.com/MarcusLopez-ING.png?size=120" width="100" alt="Foto de perfil de MarcusLopez-ING"></a><br>
      <b>Marcos Antonio López López</b><br>
      <a href="https://github.com/MarcusLopez-ING">MarcusLopez-ING</a>
    </td>
  </tr>
</table>

**Rama de trabajo:** `grupo-2/modulo-portal-estudiante` (los cambios llegan a `develop` por *pull request*).

#### Qué hicimos

Construimos el **Portal del estudiante**: la parte del sistema donde el estudiante pide sus trámites académicos sin documentos de Word sueltos ni carpetas. Cubre todo el camino, desde que elige el trámite hasta que ve la resolución.

| Función | Qué puede hacer el estudiante |
|---|---|
| **Catálogo y ficha** | Buscar entre los 20 trámites y leer los requisitos y documentos de cada uno, que se consultan a la base de conocimiento en Prolog del Grupo 4, y hacerle preguntas a su chatbot, que también funciona con Prolog |
| **Formulario en 4 pasos** | Llenar sus datos, los del trámite y las materias de su malla. Los campos cambian según el trámite y se validan en el navegador y en el servidor |
| **Respaldos** | Subir varios archivos por cada documento requerido y revisarlos en un visor antes de enviar |
| **Comprobación previa** | Ver, antes de enviar, una revisión informativa de su caso que hace el motor en Prolog del Grupo 4 con los datos que declaró, sin que bloquee el envío |
| **Documento oficial** | Descargar su solicitud en Word o PDF, llenada sobre las plantillas originales de la facultad, firmarla y subirla |
| **Borrador** | Dejar la solicitud a medias: se guarda sola en su cuenta y puede seguirla desde cualquier navegador |
| **Envío y seguimiento** | Recibir un código `SOL-AAAA-00000` y seguir en "Mis solicitudes" el estado, el historial y la resolución |
| **Correcciones** | Corregir y reenviar una solicitud observada con el mismo código, sin perder las versiones anteriores |
| **Notificaciones** | Recibir un aviso en la campanita y por correo cada vez que cambia el estado de su solicitud |

---

### Grupo 3 · Revisión y Consejo

<p>
  <img alt="Módulo 3: Revisión y Consejo" src="https://img.shields.io/badge/M%C3%B3dulo%203-Revisi%C3%B3n%20y%20Consejo-781c35">
</p>

<table>
  <tr>
    <td align="center" width="20%">
      <a href="https://github.com/williambjc"><img src="https://github.com/williambjc.png?size=120" width="100" alt="Foto de perfil de williambjc"></a><br>
      <b>William Francisco Balseca Jimenez</b><br>
      <a href="https://github.com/williambjc">williambjc</a>
    </td>
    <td align="center" width="20%">
      <a href="https://github.com/brichang625"><img src="https://github.com/brichang625.png?size=120" width="100" alt="Foto de perfil de brichang625"></a><br>
      <b>Briana Estefania Chang Sanchez</b><br>
      <a href="https://github.com/brichang625">brichang625</a>
    </td>
    <td align="center" width="20%">
      <a href="https://github.com/ChristianG777"><img src="https://github.com/ChristianG777.png?size=120" width="100" alt="Foto de perfil de ChristianG777"></a><br>
      <b>Christian Javier Guerrero Garzon</b><br>
      <a href="https://github.com/ChristianG777">ChristianG777</a>
    </td>
    <td align="center" width="20%">
      <a href="https://github.com/carloslema0158776"><img src="https://github.com/carloslema0158776.png?size=120" width="100" alt="Foto de perfil de carloslema0158776"></a><br>
      <b>Carlos Alessandro Lema Armitano</b><br>
      <a href="https://github.com/carloslema0158776">carloslema0158776</a>
    </td>
    <td align="center" width="20%">
      <a href="https://github.com/NicolasPazos123"><img src="https://github.com/NicolasPazos123.png?size=120" width="100" alt="Foto de perfil de NicolasPazos123"></a><br>
      <b>Nicolas Rafael Pazos Altamirano</b><br>
      <a href="https://github.com/NicolasPazos123">NicolasPazos123</a>
    </td>
  </tr>
</table>

**Rama de trabajo:** [`grupo-1/modulo-administracion-g3`](https://github.com/sandbox-lab-david/proyecto-integrador/tree/grupo-1/modulo-administracion-g3) (los cambios llegan a `develop` por *pull request*).

#### Qué hicimos

Construimos **Revisión y Consejo**: la parte del sistema donde la facultad recibe las solicitudes, las revisa y las lleva hasta su resolución, sin carpetas ni agendas armadas a mano.

| Función | Qué hace |
|---|---|
| **Bandeja de la asistente** | Muestra las solicitudes de su facultad, con filtros por facultad, carrera, trámite y fecha |
| **Revisión del caso** | Detalle con los datos, las materias, los documentos y el PDF firmado; comprobación automática de documentos con Prolog; validar cada documento, observar, rechazar o enviar al director |
| **Aprobación del director** | Bandeja con los casos de sus carreras, para marcarlos como aptos para el Consejo o rechazarlos |
| **Agenda del Consejo** | Arma la agenda de una sesión con los casos aptos y puntos internos, y la genera en Word |
| **Resoluciones** | Registra el número y la decisión de cada caso, marca los ejecutados y exporta el listado |
| **Estados e historial** | Controla los cambios de estado de cada solicitud, guarda el historial y avisa al estudiante y al personal |
| **Consulta** | Vista de solo lectura de las resoluciones para el rol de consulta |

---

### Grupo 4 · Catálogo de trámites y chatbot

<p>
  <img alt="Módulo 4: Chatbot con Prolog" src="https://img.shields.io/badge/M%C3%B3dulo%204-Chatbot%20con%20Prolog-781c35">
</p>

<table>
  <tr>
    <td align="center" width="20%">
      <a href="https://github.com/AlexGamerylo"><img src="https://github.com/AlexGamerylo.png?size=120" width="100" alt="Foto de perfil de AlexGamerylo"></a><br>
      <b>Jeremy Llerena</b><br>
      <a href="https://github.com/AlexGamerylo">AlexGamerylo</a>
    </td>
    <td align="center" width="20%">
      <a href="https://github.com/mchavez23MC"><img src="https://github.com/mchavez23MC.png?size=120" width="100" alt="Foto de perfil de mchavez23MC"></a><br>
      <b>Mateo Chávez</b><br>
      <a href="https://github.com/mchavez23MC">mchavez23MC</a>
    </td>
    <td align="center" width="20%">
      <a href="https://github.com/becerrallan"><img src="https://github.com/becerrallan.png?size=120" width="100" alt="Foto de perfil de becerrallan"></a><br>
      <b>Allan Becerra</b><br>
      <a href="https://github.com/becerrallan">becerrallan</a>
    </td>
    <td align="center" width="20%">
      <a href="https://github.com/saskiabrito"><img src="https://github.com/saskiabrito.png?size=120" width="100" alt="Foto de perfil de saskiabrito"></a><br>
      <b>Saskia Brito</b><br>
      <a href="https://github.com/saskiabrito">saskiabrito</a>
    </td>
    <td align="center" width="20%">
      <a href="https://github.com/BryanGrogan24"><img src="https://github.com/BryanGrogan24.png?size=120" width="100" alt="Foto de perfil de BryanGrogan24"></a><br>
      <b>Bryan Grogan</b><br>
      <a href="https://github.com/BryanGrogan24">BryanGrogan24</a>
    </td>
  </tr>
</table>

**Rama de trabajo:** [`grupo-4/modulo-chatbot`](https://github.com/sandbox-lab-david/proyecto-integrador/tree/grupo-4/modulo-chatbot) (los cambios llegan a `develop` por *pull request*).

#### Qué hicimos

Construimos el **Chatbot con Prolog**: el asistente que orienta sobre los trámites académicos, consulta sus requisitos y documentos y permite comprobar previamente los datos de una solicitud. Integramos la base de conocimiento y el motor de reglas en Prolog con Laravel y los demás módulos.

#### Aportes por integrante

| Integrante | GitHub | Aporte |
|---|---|---|
| Jeremy Llerena | [@AlexGamerylo](https://github.com/AlexGamerylo) | Interfaz gráfica del chatbot: vista del chat, componentes, estilos generales, burbuja flotante con Ueesito y visibilidad por roles |
| Mateo Chávez | [@mchavez23MC](https://github.com/mchavez23MC) | Integración con Laravel: catálogo de trámites, contrato v3, categorías y umbrales configurables, seeders y unión con los demás módulos |
| Allan Becerra | [@becerrallan](https://github.com/becerrallan) | API del chatbot: persistencia en base de datos, contrato v2, seguridad de la API, rutas de trámites y verificación de documentos de respaldo en Prolog |
| Saskia Brito | [@saskiabrito](https://github.com/saskiabrito) | Puente HTTP entre Laravel y Prolog: servidor, clave de acceso, límites y pruebas |
| Bryan Grogan | [@BryanGrogan24](https://github.com/BryanGrogan24) | Base de conocimiento en Prolog: catálogo de hechos de los trámites y su documentación |

---

## Documentación

| Necesito… | Documento |
|---|---|
| Instalar el proyecto en mi computadora | [Instalar el proyecto](docs/instalacion/instalacion-local.md) |
| Instalar el sistema en el servidor con Docker | [Instalar con Docker](docs/instalacion/docker.md) |
| Encender el servidor Prolog que usa el chatbot | [Servidor Prolog del chatbot](docs/instalacion/servidor-prolog.md) |
| Resolver un error al instalar o después de traer cambios | [Problemas comunes](docs/instalacion/problemas-comunes.md) |
| Entrar al sistema, crear mi contraseña y usar la administración académica | [Manual de acceso y administración](docs/uso/administracion-y-acceso.md) |
| Saber qué comportamientos conocidos no se van a cambiar por ahora | [Limitaciones conocidas](docs/limitaciones-conocidas.md) |

La documentación técnica de cada módulo y la guía para programadores están en la carpeta [`docs/`](docs/).
