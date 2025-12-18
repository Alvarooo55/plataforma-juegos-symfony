// API Base URL
const API_URL = '/api';

// VERSIÓN DEL ARCHIVO API.JS - Si no ves esto en consola, hay problema de caché
console.log('=== API.JS VERSIÓN 2.0 CARGADO ===');

// Local Storage Keys
const TOKEN_KEY = 'auth_token';
const USER_KEY = 'user_data';

/**
 * Get token from localStorage
 */
function getToken() {
    return localStorage.getItem(TOKEN_KEY);
}

/**
 * Save token to localStorage
 */
function saveToken(token) {
    localStorage.setItem(TOKEN_KEY, token);
}

/**
 * Get user data from localStorage
 */
function getUserData() {
    const userData = localStorage.getItem(USER_KEY);
    return userData ? JSON.parse(userData) : null;
}

/**
 * Save user data to localStorage
 */
function saveUserData(user) {
    localStorage.setItem(USER_KEY, JSON.stringify(user));
}

/**
 * Clear auth data from localStorage
 */
function clearAuthData() {
    localStorage.removeItem(TOKEN_KEY);
    localStorage.removeItem(USER_KEY);
}

/**
 * Check if user is logged in
 */
function isLoggedIn() {
    return !!getToken();
}

/**
 * Make authenticated API request
 */
async function apiRequest(endpoint, options = {}) {
    const token = getToken();
    
    const headers = {
        'Content-Type': 'application/json',
        ...options.headers,
    };

    if (token && !endpoint.includes('/auth/')) {
        headers['Authorization'] = `Bearer ${token}`;
    }

    // Debug: log the full request
    console.log('=== API REQUEST DEBUG ===');
    console.log('Endpoint:', endpoint);
    console.log('Options:', options);
    console.log('Headers:', headers);
    console.log('Body (raw):', options.body);
    if (options.body) {
        console.log('Body (parsed):', JSON.parse(options.body));
    }
    console.log('========================');

    const response = await fetch(`${API_URL}${endpoint}`, {
        ...options,
        headers,
    });

    const data = await response.json();

    if (!response.ok) {
        throw new Error(data.error || 'Error en la petición');
    }

    return data;
}

/**
 * Register new user
 */
async function register(username, email, password) {
    console.log('=== REGISTER FUNCTION DEBUG ===');
    console.log('username recibido:', username, '(tipo:', typeof username, ')');
    console.log('email recibido:', email, '(tipo:', typeof email, ')');
    console.log('password recibido:', password, '(tipo:', typeof password, ')');
    
    const body = { username, email, password };
    console.log('Body construido:', body);
    console.log('Body JSON.stringify:', JSON.stringify(body));
    console.log('===============================');
    
    const data = await apiRequest('/auth/register', {
        method: 'POST',
        body: JSON.stringify(body),
    });

    if (data.token) {
        saveToken(data.token);
        saveUserData(data.user);
        updateNavbar();
    }

    return data;
}

/**
 * Login user
 */
async function login(email, password) {
    const data = await apiRequest('/auth/login', {
        method: 'POST',
        body: JSON.stringify({ email, password }),
    });

    if (data.token) {
        saveToken(data.token);
        saveUserData(data.user);
        updateNavbar();
    }

    return data;
}

/**
 * Logout user
 */
function logout() {
    clearAuthData();
    updateNavbar();
    window.location.href = '/login';
}

/**
 * Fetch list of games
 */
async function fetchGames(appToken = null) {
    const endpoint = appToken ? `/juegos?app_token=${appToken}` : '/juegos';
    return await apiRequest(endpoint);
}

/**
 * Fetch game info by ID
 */
async function fetchGameInfo(gameId) {
    return await apiRequest(`/juegos/${gameId}`);
}

/**
 * Fetch ranking for a game
 */
async function fetchRanking(gameId) {
    return await apiRequest(`/juegos/${gameId}/puntuaciones`);
}

/**
 * Save score for a game
 */
async function saveScore(gameId, points) {
    return await apiRequest('/puntuaciones', {
        method: 'POST',
        body: JSON.stringify({ gameId, points }),
    });
}

/**
 * Update navbar based on authentication status
 */
function updateNavbar() {
    const isAuth = isLoggedIn();
    const user = getUserData();

    // Show/hide elements based on auth status
    document.getElementById('nav-login').classList.toggle('hidden', isAuth);
    document.getElementById('nav-register').classList.toggle('hidden', isAuth);
    document.getElementById('nav-games').classList.toggle('hidden', !isAuth);
    document.getElementById('nav-logout').classList.toggle('hidden', !isAuth);
    document.getElementById('user-info').classList.toggle('hidden', !isAuth);

    // Update username display
    if (isAuth && user) {
        document.getElementById('navbar-username').textContent = user.username;
    }
}

/**
 * Initialize app
 */
document.addEventListener('DOMContentLoaded', () => {
    updateNavbar();

    // Add logout event listener
    const logoutBtn = document.getElementById('nav-logout');
    if (logoutBtn) {
        logoutBtn.addEventListener('click', logout);
    }
});
