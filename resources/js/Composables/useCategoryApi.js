import { ref } from 'vue';
import axios from 'axios';

export function useCategoryApi() {
  const categories = ref([]);
  const loading = ref(false);
  const error = ref(null);

  const getCategories = async () => {
    loading.value = true;
    error.value = null;
    
    try {
      const response = await axios.get('/api/categories');
      categories.value = response.data.data;
      return categories.value;
    } catch (err) {
      error.value = err.response?.data?.message || 'Произошла ошибка при загрузке категорий';
      throw error.value;
    } finally {
      loading.value = false;
    }
  };

  return {
    categories,
    loading,
    error,
    getCategories,
  };
}