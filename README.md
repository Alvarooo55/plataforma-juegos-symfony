# 🎮 Plataforma de Juegos - Documentación

## Estructura del Proyecto

Este proyecto consta de:
- **Backend**: API REST en Symfony 7.2
- **Frontend**: HTML/CSS/JavaScript vanilla con integración a la API

## Estructura de la Base de Datos

Según el diseño proporcionado:

### Tablas

1. **users** (Usuarios)
   - id (PK)
   - username
   - email (unique)
   - password (hasheada)
   - roles (JSON)
   - api_token (para autenticación)
   - activo (boolean)

2. **applications** (Aplicaciones)
   - id (PK)
   - name
   - api_key (unique) - **Clave de aplicación**
   - activo (boolean)

3. **games** (Juegos)
   - id (PK)
   - name
   - description
   - image
   - token (unique) - **Token del juego**
   - activo (boolean)
   - application_id (FK a applications)

4. **scores** (Puntuaciones)
   - id (PK)
   - user_id (FK a users)
   - game_id (FK a games)
   - points
   - played_at (fecha/hora)

## API Endpoints

### Autenticación (Público - No requiere token)

#### Registro
```
POST /api/auth/register
Content-Type: application/json

{
  "username": "nombre_usuario",
  "email": "usuario@email.com",
  "password": "contraseña123"
}

Response:
{
  "message": "User registered successfully",
  "user": {
    "id": 1,
    "email": "usuario@email.com",
    "username": "nombre_usuario"
  },
  "token": "a1b2c3d4e5f6..."
}
```

#### Login
```
POST /api/auth/login
Content-Type: application/json

{
  "email": "usuario@email.com",
  "password": "contraseña123"
}

Response:
{
  "message": "Login successful",
  "user": {
    "id": 1,
    "email": "usuario@email.com",
    "username": "nombre_usuario"
  },
  "token": "a1b2c3d4e5f6..."
}
```

### Juegos (Requiere autenticación)

#### Listar todos los juegos
```
GET /api/games
Authorization: Bearer {token}

Response:
{
  "games": [
    {
      "id": 1,
      "name": "Juego de Memoria",
      "description": "Encuentra las parejas",
      "image": "/images/memory.png",
      "token": "game_abc123",
      "activo": true,
      "application": {
        "id": 1,
        "name": "Mi App",
        "apiKey": "app_xyz789",
        "activo": true
      }
    }
  ]
}
```

#### Listar juegos por aplicación
```
GET /api/games?app_token={apiKey}
Authorization: Bearer {token}
```

#### Obtener info de un juego
```
GET /api/games/{id}
Authorization: Bearer {token}
```

### Puntuaciones (Requiere autenticación)

#### Obtener ranking de un juego
```
GET /api/scores/game/{gameId}
Authorization: Bearer {token}

Response:
{
  "game": {
    "id": 1,
    "name": "Juego de Memoria"
  },
  "ranking": [
    {
      "id": 1,
      "points": 1500,
      "playedAt": "2025-12-18 10:30:00",
      "user": {
        "id": 2,
        "username": "jugador1"
      }
    }
  ],
  "userScore": {
    "id": 5,
    "points": 800,
    "playedAt": "2025-12-18 09:15:00"
  }
}
```

#### Guardar puntuación
```
POST /api/scores/save
Authorization: Bearer {token}
Content-Type: application/json

{
  "gameId": 1,
  "points": 1200
}

Response:
{
  "message": "Score saved successfully",
  "score": {
    "id": 10,
    "points": 1200,
    "playedAt": "2025-12-18 11:45:00"
  }
}
```

## Frontend

### Páginas disponibles

1. **/** - Página de inicio
2. **/login** - Iniciar sesión
3. **/register** - Registro de usuario
4. **/games** - Listado de juegos
5. **/game/{id}/ranking** - Ranking de un juego específico
6. **/game/{id}/play** - Pantalla para jugar

### Funciones JavaScript disponibles (api.js)

```javascript
// Autenticación
await register(username, email, password)
await login(email, password)
logout()
isLoggedIn()

// Juegos
await fetchGames(appToken = null)
await fetchGameInfo(gameId)

// Puntuaciones
await fetchRanking(gameId)
await saveScore(gameId, points)

// Token management
getToken()
saveToken(token)
getUserData()
```

## Integración de Juegos (Para Marco)

Cuando Marco termine un juego, debe llamar a esta función global:

```javascript
// Al finalizar el juego, llamar con los puntos obtenidos
window.saveGameScore(puntos);
```

Ejemplo en el juego:
```javascript
function finalizarJuego() {
    let puntosFinales = calcularPuntos();
    
    // Esto guarda automáticamente la puntuación y redirige al ranking
    window.saveGameScore(puntosFinales);
}
```

## Instalación y Configuración

### 1. Configurar base de datos

Editar el archivo `.env`:
```env
DATABASE_URL="mysql://usuario:password@127.0.0.1:3306/juegos_db?serverVersion=8.0"
```

### 2. Crear la base de datos

```bash
# Opción 1: Usar el archivo SQL
mysql -u root -p < database_schema.sql

# Opción 2: Con Symfony (crear migration)
php bin/console doctrine:database:create
php bin/console make:migration
php bin/console doctrine:migrations:migrate
```

### 3. Iniciar el servidor

```bash
symfony serve
# o
php -S localhost:8000 -t public
```

### 4. Acceder a la aplicación

Abrir navegador en: http://localhost:8000

## Flujo de Uso

1. Usuario se registra en `/register`
2. Sistema genera token automáticamente
3. Usuario es redirigido a `/games`
4. Usuario selecciona un juego
5. Ve el ranking en `/game/{id}/ranking`
6. Click en "Jugar" → `/game/{id}/play`
7. El juego de Marco se ejecuta
8. Al terminar, Marco llama `window.saveGameScore(puntos)`
9. Sistema guarda puntuación y muestra ranking actualizado

## Notas Importantes

- ✅ **Tokens**: Cada usuario tiene su token (autenticación), cada juego tiene su token (identificación), cada aplicación tiene su apiKey
- ✅ **Campo activo**: Todas las tablas principales tienen el campo `activo` para soft-delete
- ✅ **Sin lógica de juegos**: El frontend solo muestra, el juego lo maneja Marco
- ✅ **API REST**: Todo el backend es API REST consumible desde cualquier frontend
