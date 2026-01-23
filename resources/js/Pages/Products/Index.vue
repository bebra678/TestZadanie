<template>
  <div class="container mx-auto py-8 px-4">
    <div class="flex justify-between items-center mb-6">
      <h1 class="text-3xl font-bold">Каталог товаров</h1>
      <div>
        <Link v-if="$page.props.auth.user" :href="route('admin.products.index')" class="px-4 py-2 bg-gray-800 text-white rounded hover:bg-gray-700">
          Админ-панель
        </Link>
        <Link v-else :href="route('login')" class="px-4 py-2 bg-gray-800 text-white rounded hover:bg-gray-700">
          Вход
        </Link>
      </div>
    </div>
    
    <!-- Фильтр по категориям -->
    <div class="mb-8 bg-white p-4 rounded shadow">
      <h2 class="text-lg font-semibold mb-2">Фильтр по категориям</h2>
      <div class="flex flex-wrap gap-2">
        <button 
          @click="clearFilter" 
          class="px-4 py-2 rounded border"
          :class="!filters.category ? 'bg-blue-500 text-white' : 'bg-white hover:bg-gray-100'"
        >
          Все категории
        </button>
        <button 
          v-for="category in categories" 
          :key="category.id"
          @click="filterByCategory(category.id)"
          class="px-4 py-2 rounded border"
          :class="filters.category == category.id ? 'bg-blue-500 text-white' : 'bg-white hover:bg-gray-100'"
        >
          {{ category.name }}
        </button>
      </div>
    </div>
    
    <!-- Список товаров -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
      <div v-for="product in products.data" :key="product.id" class="bg-white rounded-lg shadow overflow-hidden">
        <div class="p-4">
          <h3 class="text-xl font-semibold mb-2">{{ product.name }}</h3>
          <div class="text-sm text-gray-500 mb-2">{{ product.category.name }}</div>
          <p class="text-gray-700 mb-4 line-clamp-2">{{ product.description }}</p>
          <div class="flex items-center justify-between">
            <span class="text-xl font-bold">{{ formatPrice(product.price) }} ₽</span>
            <Link :href="route('products.show', product.id)" class="px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600">
              Подробнее
            </Link>
          </div>
        </div>
      </div>
    </div>
    
    <!-- Пагинация -->
    <div class="mt-8">
      <Pagination :links="products.links" />
    </div>
  </div>
</template>

<script setup>
import { Link, router } from '@inertiajs/vue3';
import { computed } from 'vue';
import Pagination from '@/Components/Pagination.vue';

// Получаем props от сервера
const props = defineProps({
  products: Object,
  categories: Array,
  filters: Object
});

// Форматирование цены
const formatPrice = (price) => {
  return new Intl.NumberFormat('ru-RU').format(price);
};

// Фильтрация по категории
const filterByCategory = (categoryId) => {
  router.get(route('products.index'), { category: categoryId }, {
    preserveState: true,
    replace: true
  });
};

// Очистка фильтра
const clearFilter = () => {
  router.get(route('products.index'), {}, {
    preserveState: true,
    replace: true
  });
};
</script>