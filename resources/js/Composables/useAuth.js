import { ref } from 'vue';
import axios from 'axios';

export function useAuth() {
  const user = ref(null);
  const token = ref(localStorage.getItem('token') || null);
  const loading = ref(false);
  const error = ref(null);

  const setAuthHeader = (token) => {
    if (token) {
      axios.defaults.headers.common['Authorization'] = `Bearer ${token}`;
    } else {
      delete axios.defaults.headers.common['Authorization'];
    }
  };

  if (token.value) {
    setAuthHeader(token.value);
  }

  const login = async (credentials) => {
    loading.value = true;
    error.value = null;
    
    try {
      const response = await axios.post('/api/login', credentials);
      token.value = response.data.access_token;
      user.value = response.data.user;
      
      localStorage.setItem('token', token.value);
      
      setAuthHeader(token.value);
      
      return response.data;
    } catch (err) {
      error.value = err.response?.data?.message || 'Ошибка аутентификации';
      throw error.value;
    } finally {
      loading.value = false;
    }
  };

  const logout = async () => {
    loading.value = true;
    error.value = null;
    
    try {
      if (token.value) {
        await axios.post('/api/logout');
      }
      
      token.value = null;
      user.value = null;
      localStorage.removeItem('token');
      
      setAuthHeader(null);
      
      return true;
    } catch (err) {
      error.value = err.response?.data?.message || 'Ошибка при выходе из системы';
      throw error.value;
    } finally {
      loading.value = false;
    }
  };

  const checkAuth = async () => {
    if (!token.value) {
      return false;
    }
    
    loading.value = true;
    error.value = null;
    
    try {
      const response = await axios.get('/api/user');
      user.value = response.data;
      return true;
    } catch (err) {
      if (err.response?.status === 401) {
        await logout();
      }
      
      error.value = err.response?.data?.message || 'Ошибка проверки аутентификации';
      return false;
    } finally {
      loading.value = false;
    }
  };

  return {
    user,
    token,
    loading,
    error,
    login,
    logout,
    checkAuth,
  };
}