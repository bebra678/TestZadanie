import { ref } from 'vue';
import axios from 'axios';

export function useProductApi() {
  const products = ref([]);
  const product = ref(null);
  const loading = ref(false);
  const error = ref(null);
  const pagination = ref({});

  const getProducts = async (page = 1, categoryId = null) => {
    loading.value = true;
    error.value = null;
    
    try {
      const params = { page };
      if (categoryId) {
        params.category_id = categoryId;
      }
      
      const response = await axios.get('/api/products', { params });
      products.value = response.data.data;
      
      pagination.value = {
        current_page: response.data.meta.current_page,
        last_page: response.data.meta.last_page,
        from: response.data.meta.from,
        to: response.data.meta.to,
        total: response.data.meta.total,
        links: response.data.meta.links,
      };
      
      return response.data;
    } catch (err) {
      error.value = err.response?.data?.message || 'Произошла ошибка при загрузке товаров';
      throw error.value;
    } finally {
      loading.value = false;
    }
  };

  const getProduct = async (id) => {
    loading.value = true;
    error.value = null;
    
    try {
      const response = await axios.get(`/api/products/${id}`);
      product.value = response.data.data;
      return product.value;
    } catch (err) {
      error.value = err.response?.data?.message || 'Произошла ошибка при загрузке товара';
      throw error.value;
    } finally {
      loading.value = false;
    }
  };

  const createProduct = async (productData) => {
    loading.value = true;
    error.value = null;
    
    try {
      const response = await axios.post('/api/products', productData);
      return response.data.data;
    } catch (err) {
      error.value = err.response?.data?.message || 'Произошла ошибка при создании товара';
      throw error.value;
    } finally {
      loading.value = false;
    }
  };

  const updateProduct = async (id, productData) => {
    loading.value = true;
    error.value = null;
    
    try {
      const response = await axios.put(`/api/products/${id}`, productData);
      return response.data.data;
    } catch (err) {
      error.value = err.response?.data?.message || 'Произошла ошибка при обновлении товара';
      throw error.value;
    } finally {
      loading.value = false;
    }
  };

  const deleteProduct = async (id) => {
    loading.value = true;
    error.value = null;
    
    try {
      await axios.delete(`/api/products/${id}`);
      return true;
    } catch (err) {
      error.value = err.response?.data?.message || 'Произошла ошибка при удалении товара';
      throw error.value;
    } finally {
      loading.value = false;
    }
  };

  return {
    products,
    product,
    loading,
    error,
    pagination,
    getProducts,
    getProduct,
    createProduct,
    updateProduct,
    deleteProduct,
  };
}