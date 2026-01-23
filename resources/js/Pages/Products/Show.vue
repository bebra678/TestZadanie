<template>
  <div class="container mx-auto py-8 px-4">
    <div class="mb-6">
      <Link :href="route('products.index')" class="text-blue-500 hover:underline flex items-center">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1" viewBox="0 0 20 20" fill="currentColor">
          <path fill-rule="evenodd" d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z" clip-rule="evenodd" />
        </svg>
        Назад к списку товаров
      </Link>
    </div>
    
    <div class="bg-white rounded-lg shadow-lg overflow-hidden">
      <div class="p-6">
        <div class="flex flex-col md:flex-row">
          <div class="w-full md:w-1/3 mb-6 md:mb-0 md:pr-6">
            <div class="bg-gray-200 h-64 rounded flex items-center justify-center">
              <span class="text-gray-500">Изображение товара</span>
            </div>
          </div>
          
          <div class="w-full md:w-2/3">
            <h1 class="text-3xl font-bold mb-2">{{ product.name }}</h1>
            <div class="text-sm text-blue-500 mb-4">
              Категория: {{ product.category.name }}
            </div>
            
            <div class="text-2xl font-bold text-green-600 mb-6">
              {{ formatPrice(product.price) }} ₽
            </div>
            
            <div class="mb-8">
              <h2 class="text-xl font-semibold mb-2">Описание</h2>
              <p class="text-gray-700">{{ product.description }}</p>
            </div>
            
            <div class="flex items-center space-x-4">
              <button class="px-6 py-3 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition">
                Добавить в корзину
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { Link } from '@inertiajs/vue3';

// Получаем props от сервера
const props = defineProps({
  product: Object
});

// Форматирование цены
const formatPrice = (price) => {
  return new Intl.NumberFormat('ru-RU').format(price);
};
</script>