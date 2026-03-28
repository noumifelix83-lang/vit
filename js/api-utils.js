const API_BASE_URL = 'http://localhost:8080/vital_db/backend/config/api/';

async function apiCall(endpoint, options = {}) {
    const {
        method = 'GET',
        data = null,
        headers = {}
    } = options;

    const config = {
        method,
        headers: {
            'Content-Type': 'application/json',
            ...headers
        }
    };

    if (data && ['POST', 'PUT', 'PATCH', 'DELETE'].includes(method.toUpperCase())) {
        config.body = JSON.stringify(data);
    }

    try {
        const response = await fetch(`${API_BASE_URL}${endpoint}`, config);

        // Vérifie si la réponse est OK
        if (!response.ok) {
            const errorText = await response.text();
            throw new Error(`HTTP ${response.status}: ${errorText}`);
        }

        // Essaye de parser en JSON
        try {
            return await response.json();
        } catch {
            throw new Error('Réponse invalide du serveur (pas du JSON)');
        }

    } catch (error) {
        console.error('API Error:', error.message);
        throw error;
    }
}


async function login(email, password) {
    return apiCall('login.php', {
        method: 'POST',
        data: { email, password }
    });
}

async function register(fullname, email, password, role) {
    return apiCall('register.php', {
        method: 'POST',
        data: { fullname, email, password, role }
    });
}




function getCurrentUser() {
    try {
        const user = JSON.parse(localStorage.getItem('user'));
        return user && typeof user === 'object' ? user : null;
    } catch {
        return null;
    }
}

function setCurrentUser(user) {
    if (user && typeof user === 'object') {
        localStorage.setItem('user', JSON.stringify(user));
    }
}

function clearCurrentUser() {
    localStorage.removeItem('user');
}

function isUserAuthenticated() {
    return !!getCurrentUser();
}

function getUserRole() {
    const user = getCurrentUser();
    return user?.role || null;
}

function isDoctor() {
    return getUserRole() === 'doctor';
}

function isPatient() {
    return getUserRole() === 'patient';
}

function isAdmin() {
    return getUserRole() === 'admin';
}
