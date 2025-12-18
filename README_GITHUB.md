# 🎮 Plataforma de Juegos - Gaming Platform

Una aplicación web completa con backend en Symfony y frontend en JavaScript vanilla que permite a usuarios registrados jugar a diferentes juegos y competir en rankings.

## 📋 Características

- **Sistema de Autenticación**: Registro y login de usuarios con tokens de API
- **Gestión de Juegos**: Listado de juegos disponibles (Memoria, Snake, Tetris, Pong)
- **Sistema de Puntuaciones**: Guardado y visualización de rankings por juego
- **API RESTful**: Endpoints completamente documentados para consumo externo
- **Autenticación de Aplicaciones**: Sistema de tokens para aplicaciones y juegos
- **Frontend Responsive**: Interfaz moderna con JavaScript vanilla

## 🛠️ Tecnologías

### Backend
- **Symfony 7.2**: Framework PHP
- **Doctrine ORM**: Gestión de base de datos
- **MySQL**: Base de datos
- **Custom Token Authentication**: Sistema de autenticación sin JWT

### Frontend
- **JavaScript Vanilla**: Sin frameworks
- **HTML5 & CSS3**: Diseño responsive
- **Fetch API**: Consumo de API REST

## 📁 Estructura del Proyecto

```
Juegos/
├── src/
│   ├── Controller/          # Controladores API y Frontend
│   ├── Entity/              # Entidades (User, Application, Game, Score)
│   ├── Repository/          # Repositorios Doctrine
│   ├── Security/            # Autenticador personalizado
│   └── Command/             # Comandos de consola
├── templates/               # Vistas Twig
│   └── frontend/            # Plantillas del frontend
├── public/
│   ├── js/                  # JavaScript API consumer
│   └── index.php            # Entry point
├── config/                  # Configuración Symfony
└── migrations/              # Migraciones de base de datos
```

## 🚀 Instalación

### Requisitos Previos
- PHP 8.2 o superior
- Composer
- MySQL 8.0 o superior
- Extensiones PHP: PDO, MySQL, mbstring, xml, intl

### Pasos de Instalación

1. **Clonar el repositorio**
```bash
git clone https://github.com/TU_USUARIO/plataforma-juegos.git
cd plataforma-juegos
```

2. **Instalar dependencias**
```bash
composer install
```

3. **Configurar base de datos**
   - Copiar `.env.dev` a `.env` y ajustar las credenciales:
```env
DATABASE_URL="mysql://root:@127.0.0.1:3306/Juegos?charset=utf8mb4"
```

4. **Crear base de datos**
```bash
php bin/console doctrine:database:create
php bin/console doctrine:schema:update --force
```

5. **Cargar datos de prueba**
```bash
php bin/console app:load-test-data
```

6. **Iniciar servidor de desarrollo**
```bash
php -S localhost:8000 -t public
```

7. **Acceder a la aplicación**
   - Frontend: http://localhost:8000
   - API Base: http://localhost:8000/api

## 📡 Endpoints de la API

### Autenticación
- `POST /api/auth/register` - Registro de usuarios
- `POST /api/auth/login` - Login de usuarios

### Juegos
- `GET /api/juegos` - Listar todos los juegos
- `GET /api/juegos/{id}` - Obtener detalles de un juego
- `GET /api/juegos/{id}/puntuaciones` - Rankings de un juego específico

### Puntuaciones
- `POST /api/puntuaciones` - Guardar nueva puntuación
- `GET /api/puntuaciones` - Obtener todas las puntuaciones

Consulta [POSTMAN_TESTS.md](POSTMAN_TESTS.md) para ejemplos detallados de uso.

## 🎮 Datos de Prueba

Después de ejecutar `php bin/console app:load-test-data`:

**Aplicación:**
- API Key: `app_ffa0ea932f0486aba95dedd6754a5b6d`

**Juegos disponibles:**
1. Memoria - Token: `game_token_memoria_abc123`
2. Snake - Token: `game_token_snake_def456`
3. Tetris - Token: `game_token_tetris_ghi789`
4. Pong - Token: `game_token_pong_jkl012`

## 🔐 Autenticación

El sistema utiliza tres tipos de tokens:

1. **User Token**: Generado al registrarse/iniciar sesión
   - Se envía en el header: `Authorization: Bearer {token}`

2. **Application API Key**: Identifica la aplicación que consume la API
   - Se envía en el header: `X-Api-Key: {apiKey}`

3. **Game Token**: Identifica el juego al guardar puntuaciones
   - Se envía en el body del POST

## 🖥️ Páginas Frontend

- `/` - Página de inicio
- `/login` - Inicio de sesión
- `/register` - Registro de usuarios
- `/juegos` - Listado de juegos
- `/ranking` - Rankings globales
- `/play/{id}` - Página para jugar (placeholder)

## 🤝 Contribuir

1. Fork el proyecto
2. Crea una rama para tu feature (`git checkout -b feature/AmazingFeature`)
3. Commit tus cambios (`git commit -m 'Add some AmazingFeature'`)
4. Push a la rama (`git push origin feature/AmazingFeature`)
5. Abre un Pull Request

## 📝 Licencia

Este proyecto es de código abierto y está disponible bajo la licencia MIT.

## 👥 Autor

**Alvaro Peris**
- Email: alvaro.perisandres@cieep.com
- Proyecto desarrollado para CIEEP

## 🐛 Problemas Conocidos

- El campo username no se envía correctamente en el registro (en investigación)
- Necesita implementación de los juegos frontend

## 📞 Soporte

Para reportar bugs o solicitar features, por favor abre un issue en GitHub.

---

⭐ Si este proyecto te ha sido útil, considera darle una estrella en GitHub!
