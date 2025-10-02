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
                credentials: 'include',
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
                credentials: 'include',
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

    // Get Dashboard Summary
    static async getDashboardSummary() {
        try {
            const response = await fetch(`${API_BASE_URL}/dashboard/summary.php`, {
                method: 'GET',
                credentials: 'include',
                headers: {
                    'Content-Type': 'application/json',
                }
            });
            
            const data = await response.json();
            return data;
        } catch (error) {
            console.error('Dashboard summary error:', error);
            return { success: false, message: 'Failed to load dashboard data' };
        }
    }

    // Get User Profile
    static async getUserProfile() {
        try {
            const response = await fetch(`${API_BASE_URL}/user/profile.php`, {
                method: 'GET',
                credentials: 'include',
                headers: {
                    'Content-Type': 'application/json',
                }
            });
            
            const data = await response.json();
            return data;
        } catch (error) {
            console.error('User profile error:', error);
            return { success: false, message: 'Failed to load user profile' };
        }
    }

    // Get Transactions
    static async getTransactions() {
        try {
            const response = await fetch(`${API_BASE_URL}/transactions/list.php`, {
                method: 'GET',
                credentials: 'include',
                headers: {
                    'Content-Type': 'application/json',
                }
            });
            
            const data = await response.json();
            return data;
        } catch (error) {
            console.error('Get transactions error:', error);
            return { success: false, message: 'Failed to load transactions' };
        }
    }

    // Add Transaction
    static async addTransaction(transactionData) {
        try {
            const response = await fetch(`${API_BASE_URL}/transactions/add.php`, {
                method: 'POST',
                credentials: 'include',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify(transactionData)
            });
            
            const data = await response.json();
            return data;
        } catch (error) {
            console.error('Add transaction error:', error);
            return { success: false, message: 'Failed to add transaction' };
        }
    }

    // Debug Transactions
    static async debugTransactions() {
        try {
            const response = await fetch(`${API_BASE_URL}/debug/transactions.php`, {
                method: 'GET',
                credentials: 'include',
                headers: {
                    'Content-Type': 'application/json',
                }
            });
            
            const data = await response.json();
            return data;
        } catch (error) {
            console.error('Debug transactions error:', error);
            return { success: false, message: 'Debug failed' };
        }
    }

    // Create Sample Transactions
    static async createSampleTransactions() {
        try {
            const response = await fetch(`${API_BASE_URL}/debug/create-sample-transactions.php`, {
                method: 'GET',
                credentials: 'include',
                headers: {
                    'Content-Type': 'application/json',
                }
            });
            
            const data = await response.json();
            return data;
        } catch (error) {
            console.error('Create sample transactions error:', error);
            return { success: false, message: 'Failed to create sample transactions' };
        }
    }

    // Test Simple API
    static async testSimple() {
        try {
            const response = await fetch(`${API_BASE_URL}/test-simple.php`, {
                method: 'GET',
                credentials: 'include',
                headers: {
                    'Content-Type': 'application/json',
                }
            });
            
            const text = await response.text();
            console.log('Raw response:', text);
            
            const data = JSON.parse(text);
            return data;
        } catch (error) {
            console.error('Test simple error:', error);
            return { success: false, message: 'Test failed', error: error.message };
        }
    }

    // Test Transactions Debug
    static async testTransactionsDebug() {
        try {
            const response = await fetch(`${API_BASE_URL}/transactions/list-debug.php`, {
                method: 'GET',
                credentials: 'include',
                headers: {
                    'Content-Type': 'application/json',
                }
            });
            
            const text = await response.text();
            console.log('Transactions debug raw response:', text);
            
            const data = JSON.parse(text);
            return data;
        } catch (error) {
            console.error('Test transactions debug error:', error);
            return { success: false, message: 'Transactions debug failed', error: error.message };
        }
    }

}

export default ApiService;