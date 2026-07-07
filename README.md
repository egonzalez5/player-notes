# Player Notes

Módulo **Historial de Notas de Jugador**, desarrollado como prueba técnica en Laravel. Permite a agentes de soporte consultar el listado de jugadores y gestionar notas internas asociadas a cada uno, con control de acceso basado en permisos.

## 1. Descripción del proyecto

**Player Notes** implementa el módulo _Historial de Notas de Jugador_: una pantalla donde un agente de soporte puede ver el listado de jugadores, entrar al detalle de uno de ellos, consultar el historial de notas internas registradas y agregar nuevas notas, siempre que su cuenta tenga el permiso correspondiente.

El objetivo es ofrecer a soporte un lugar centralizado para dejar observaciones internas sobre un jugador, visibles únicamente para el personal autorizado.

## 2. Tecnologías utilizadas

- Laravel 11 (PHP ^8.2)
- Livewire 3
- Blade
- Tailwind CSS
- MySQL
- SQLite (base de datos en memoria para testing)
- Spatie Laravel Permission
- Laravel Breeze (autenticación)
- PHPUnit

## 3. Instalación

```bash
git clone https://github.com/egonzalez5/player-notes.git
cd player-notes

composer install
npm install

cp .env.example .env
php artisan key:generate
```

Configurar en `.env` la conexión a MySQL (la base de datos debe crearse antes, por ejemplo `player_notes`):

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=player_notes
DB_USERNAME=root
DB_PASSWORD=
```

Migrar y sembrar los datos de prueba:

```bash
php artisan migrate --seed
```

Levantar la aplicación:

```bash
npm run build
php artisan serve
```

La aplicación queda disponible en `http://localhost:8000` y redirige automáticamente a `/login`.

## 4. Usuarios de prueba

Contraseña para todas las cuentas: `password`. Las credenciales también se muestran en la pantalla de login para facilitar la revisión.

| Email                              | Perfil                           | Permisos                                    |
| ---------------------------------- | -------------------------------- | ------------------------------------------- |
| `agent1@player-notes.test`         | Agente de Soporte                | Ver jugadores y crear notas                 |
| `agent2@player-notes.test`         | Agente de Soporte                | Ver jugadores y crear notas                 |
| `agent3@player-notes.test`         | Agente de Soporte                | Ver jugadores y crear notas                 |
| `agent.readonly@player-notes.test` | Agente de Soporte (solo lectura) | Ver jugadores, sin permiso para crear notas |

Los usuarios con rol de jugador existen en la base de datos como sujetos de las notas, pero no tienen acceso al login: no se incluyen en esta lista porque no son usuarios del sistema.

## 5. Funcionalidades implementadas

- Listado de jugadores en el panel principal, con conteo de notas por jugador.
- Historial de notas de un jugador (fecha, autor, contenido) en formato tabla.
- Creación de notas desde un formulario Livewire, con actualización de la tabla sin recargar la página.
- Validación de contenido: campo obligatorio, máximo 300 caracteres, con contador de caracteres en tiempo real.
- Control de permisos: el formulario de creación solo se muestra y se ejecuta para usuarios con el permiso `player-notes.create`, validado tanto en la interfaz como en el servidor.
- Mensajes de confirmación y error diferenciados visualmente.

## 6. Arquitectura

- **Repository Pattern**: El acceso a datos de las notas está encapsulado en PlayerNoteRepository, utilizando la interfaz PlayerNoteRepositoryInterface. La implementación se registra mediante inyección de dependencias en AppServiceProvider. Esto desacopla el componente Livewire de los detalles de persistencia.
- **Livewire**: el listado y la creación de notas se resuelven en un único componente (`players.player-notes`), que expone una propiedad computada (`notes`) y una acción (`addNote`) consumidas directamente desde Blade.
- **Autorización con Spatie Laravel Permission y Policies**: se definieron los permisos `player-notes.view` y `player-notes.create`, y los roles `support_agent` y `player`. La autorización en el código se resuelve mediante una Policy de Laravel (`PlayerNotePolicy`), que internamente consulta los permisos de Spatie — combinando el mecanismo estándar de autorización de Laravel con un motor de permisos más granular.
- **Principios SOLID**: se priorizó la aplicación del principio de **Inversión de Dependencias** (el componente Livewire depende de una interfaz, no de una implementación concreta), por ser el que más valor aporta a un módulo de este alcance. El resto del diseño se mantuvo simple y directo, evitando capas o abstracciones adicionales que no aportaran beneficio real al tamaño del proyecto.

## 7. Testing

```bash
php artisan test
```

`tests/Feature/PlayerNoteCreationTest.php` verifica que un agente con el permiso `player-notes.create` puede crear una nota y que esta queda correctamente persistida en la base de datos. `tests/Feature/PlayerNoteTest.php` cubre casos adicionales: validación de contenido, longitud máxima, usuarios sin permiso y listado de notas.

Los tests se ejecutan contra una base de datos SQLite en memoria (configurada en `phpunit.xml`), aislada de la base de datos MySQL de desarrollo.

## 8. Consideraciones finales

- La interfaz y los mensajes de validación están en español (`APP_LOCALE=es`).
- El proyecto parte del scaffolding de autenticación de Laravel Breeze; el modelo `PlayerNote`, el repositorio, la policy, los permisos, el componente Livewire y los tests fueron desarrollados específicamente para este módulo.
