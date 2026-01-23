<template>
  <AdminLayout>
    <template #header>
      <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        Панель управления
      </h2>
    </template>

    <div class="py-12">
      <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
          <div class="p-6 text-gray-900">
            <h3 class="text-lg font-medium mb-4">Добро пожаловать в панель управления!</h3>
            <p class="mb-4">Здесь вы можете управлять товарами вашего каталога.</p>
            
            <div class="mt-8">
              <Link :href="route('admin.products.index')" class="px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600">
                Управление товарами
              </Link>
            </div>
          </div>
        </div>
      </div>
    </div>
  </AdminLayout>
</template>

<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { Link } from '@inertiajs/vue3';
</script>