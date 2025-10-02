// API Service for PesoPal
const API_BASE_URL = 'http://localhost/pesopal/src/api';

class ApiService {
    
    // Test database connection
    static async testConnection() {
        try {
            const response = await fetch(`${API_BASE_URL}/test-connection.php`);
            return await response.json();
        } catch (error) {
            console.error('Connection test failed:', error);
            return { success: false, message: 'Connection failed' };
        }
    }

    // User Registration
    static async register(userData) {
        try {
            const response = await fetch(`${API_BASE_URL}/auth/register.php`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify(userData)
            });
            
            const data = await response.json();
            return data;
        } catch (error) {
            console.error('Registration error:', error);
            return { success: false, message: 'Registration failed' };
        }
    }

    // User Login
    static async login(credentials) {
        try {
            const response = await fetch(`${API_BASE_URL}/auth/login.php`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify(credentials)
            });
            
            const data = await response.json();
            return data;
        } catch (error) {
            console.error('Login error:', error);
            return { success: false, message: 'Login failed' };
        }
    }

    // User Logout
    static async logout() {
        try {
            const response = await fetch(`${API_BASE_URL}/auth/logout.php`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                }
            });
            
            const data = await response.json();
            return data;
        } catch (error) {
            console.error('Logout error:', error);
            return { success: false, message: 'Logout failed' };
        }
    }

    // Check Session
    static async checkSession() {
        try {
            const response = await fetch(`${API_BASE_URL}/auth/check-session.php`);
            const data = await response.json();
            return data;
        } catch (error) {
            console.error('Session check error:', error);
            return { success: false, message: 'Session check failed' };
        }
    }
}

export default ApiService;