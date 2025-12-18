# 🧪 Guía de Pruebas con Postman - API de Juegos

## Endpoints Disponibles

### Base URL
```
http://localhost:8000/api
```

---

## 1. Registro de Usuario

**Endpoint:** `POST /api/auth/register`

**Headers:**
```
Content-Type: application/json
```

**Body (JSON):**
```json
{
  "username": "jugador1",
  "email": "jugador1@test.com",
  "password": "password123"
}
```

**Respuesta Exitosa (201):**
```json
{
  "message": "User registered successfully",
  "user": {
    "id": 1,
    "email": "jugador1@test.com",
    "username": "jugador1"
  },
  "token": "a1b2c3d4e5f6g7h8i9j0..."
}
```

⚠️ **Importante:** Guarda el `token` para usarlo en las siguientes peticiones.

---

## 2. Login de Usuario

**Endpoint:** `POST /api/auth/login`

**Headers:**
```
Content-Type: application/json
```

**Body (JSON):**
```json
{
  "email": "jugador1@test.com",
  "password": "password123"
}
```

**Respuesta Exitosa (200):**
```json
{
  "message": "Login successful",
  "user": {
    "id": 1,
    "email": "jugador1@test.com",
    "username": "jugador1"
  },
  "token": "x1y2z3a4b5c6d7e8f9g0..."
}
```

---

## 3. Listar Todos los Juegos

**Endpoint:** `GET /api/juegos`

**Headers:**
```
Authorization: Bearer {tu_token_aqui}
Content-Type: application/json
```

**Respuesta Exitosa (200):**
```json
{
  "games": [
    {
      "id": 1,
      "name": "Juego de Memoria",
      "description": "Encuentra las parejas de cartas iguales",
      "image": "/images/memory-game.png",
      "token": "game_fe9d2d991ad2e39886733119d747dc92",
      "activo": true,
      "application": {
        "id": 1,
        "name": "Plataforma de Juegos Principal",
        "apiKey": "app_ffa0ea932f0486aba95dedd6754a5b6d",
        "activo": true
      }
    },
    ...
  ]
}
```

---

## 4. Obtener Información de un Juego

**Endpoint:** `GET /api/juegos/{id}`

**Ejemplo:** `GET /api/juegos/1`

**Headers:**
```
Authorization: Bearer {tu_token_aqui}
Content-Type: application/json
```

**Respuesta Exitosa (200):**
```json
{
  "game": {
    "id": 1,
    "name": "Juego de Memoria",
    "description": "Encuentra las parejas de cartas iguales",
    "image": "/images/memory-game.png",
    "token": "game_fe9d2d991ad2e39886733119d747dc92",
    "activo": true,
    "application": {
      "id": 1,
      "name": "Plataforma de Juegos Principal",
      "apiKey": "app_ffa0ea932f0486aba95dedd6754a5b6d",
      "activo": true
    }
  }
}
```

---

## 5. Obtener Ranking de un Juego

**Endpoint:** `GET /api/juegos/{id}/puntuaciones`

**Ejemplo:** `GET /api/juegos/1/puntuaciones`

**Headers:**
```
Authorization: Bearer {tu_token_aqui}
Content-Type: application/json
```

**Respuesta Exitosa (200):**
```json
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
        "username": "jugador2"
      }
    },
    {
      "id": 2,
      "points": 1200,
      "playedAt": "2025-12-18 09:15:00",
      "user": {
        "id": 1,
        "username": "jugador1"
      }
    }
  ],
  "userScore": {
    "id": 2,
    "points": 1200,
    "playedAt": "2025-12-18 09:15:00"
  }
}
```

---

## 6. Guardar Puntuación

**Endpoint:** `POST /api/puntuaciones`

**Headers:**
```
Authorization: Bearer {tu_token_aqui}
Content-Type: application/json
```

**Body (JSON):**
```json
{
  "gameId": 1,
  "points": 1500
}
```

**Respuesta Exitosa (201):**
```json
{
  "message": "Score saved successfully",
  "score": {
    "id": 5,
    "points": 1500,
    "playedAt": "2025-12-18 11:45:00"
  }
}
```

---

## 🎯 Flujo Completo de Prueba

1. **Registrar usuario** → Guarda el token
2. **Login** (opcional, ya tienes token del registro)
3. **Listar juegos** → Guarda un `gameId`
4. **Ver ranking del juego** → Comprueba puntuaciones actuales
5. **Guardar puntuación** → Envía tu score
6. **Ver ranking nuevamente** → Verifica que tu puntuación aparece

---

## ⚠️ Códigos de Error Comunes

- **400** - Bad Request (datos faltantes o incorrectos)
- **401** - Unauthorized (token inválido o faltante)
- **404** - Not Found (recurso no existe)
- **409** - Conflict (usuario ya existe en registro)

---

## 📝 Notas Importantes

1. **Token de Autenticación:** Debe incluirse en todas las peticiones excepto register y login
2. **Formato del Token:** `Authorization: Bearer {token}`
3. **Datos de Prueba:** Ya hay 4 juegos creados con IDs del 1 al 4
4. **API Key de Aplicación:** `app_ffa0ea932f0486aba95dedd6754a5b6d`

---

## ✅ Checklist de Funcionalidades

- ✅ Registro de usuario
- ✅ Login de usuario
- ✅ Autenticación con tokens
- ✅ Listar juegos
- ✅ Ver detalle de juego
- ✅ Ver ranking de juego
- ✅ Guardar puntuación
- ✅ Filtrar por aplicación (query param `app_token`)
- ✅ Protección de endpoints con autenticación
- ✅ Gestión de tokens de aplicación y juegos
