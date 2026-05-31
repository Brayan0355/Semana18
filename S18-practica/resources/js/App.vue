<template>
  <div class="min-h-screen bg-gray-50 text-gray-900 font-sans p-6">
    <div class="max-w-6xl mx-auto space-y-8">
      <header class="text-center mb-10">
        <h1 class="text-4xl font-extrabold tracking-tight text-indigo-600 mb-2">Gestión de Inventario y Ventas</h1>
      </header>

      <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        <!-- Panel de Productos -->
        <div class="bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden">
          <div class="p-6 bg-indigo-600 text-white flex justify-between items-center">
            <h2 class="text-2xl font-bold">Catálogo de Productos</h2>
            <button @click="fetchProducts" class="p-2 bg-indigo-500 rounded-full hover:bg-indigo-400 transition-colors" title="Actualizar">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
              </svg>
            </button>
          </div>
          <div class="p-0">
            <div v-if="loading" class="p-8 text-center text-gray-500">
              <div class="animate-spin rounded-full h-10 w-10 border-b-2 border-indigo-600 mx-auto mb-3"></div>
              Cargando productos...
            </div>
            <table v-else class="w-full text-left border-collapse">
              <thead>
                <tr class="bg-gray-50 text-gray-500 uppercase text-xs tracking-wider border-b border-gray-200">
                  <th class="p-4 font-semibold">Producto</th>
                  <th class="p-4 font-semibold text-right">Precio</th>
                  <th class="p-4 font-semibold text-right">Stock</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-gray-100">
                <tr v-for="product in products" :key="product.id" class="hover:bg-indigo-50 transition-colors duration-150">
                  <td class="p-4">
                    <div class="font-medium text-gray-900">{{ product.name }}</div>
                  </td>
                  <td class="p-4 text-right text-gray-600 font-medium">${{ Number(product.price).toFixed(2) }}</td>
                  <td class="p-4 text-right">
                    <span :class="['px-3 py-1 inline-flex text-sm leading-5 font-semibold rounded-full', product.stock > 0 ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800']">
                      {{ product.stock }}
                    </span>
                  </td>
                </tr>
                <tr v-if="products.length === 0">
                  <td colspan="3" class="p-8 text-center text-gray-500">No hay productos disponibles.</td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>

        <!-- Panel de Registro de Ventas -->
        <div class="bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden h-fit">
          <div class="p-6 bg-emerald-600 text-white">
            <h2 class="text-2xl font-bold">Registrar Venta</h2>
            <p class="text-emerald-100 mt-1 text-sm">Selecciona un producto para vender</p>
          </div>
          
          <div class="p-6">
            <div v-if="message" :class="['mb-6 p-4 rounded-lg flex items-start', message.type === 'success' ? 'bg-green-50 text-green-800 border border-green-200' : 'bg-red-50 text-red-800 border border-red-200']">
              <div class="mr-3 mt-0.5">
                <svg v-if="message.type === 'success'" class="w-5 h-5 text-green-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                <svg v-else class="w-5 h-5 text-red-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path></svg>
              </div>
              <div>{{ message.text }}</div>
            </div>

            <form @submit.prevent="submitSale" class="space-y-5">
              <div>
                <label for="product_id" class="block text-sm font-medium text-gray-700 mb-1">Producto</label>
                <select id="product_id" v-model="form.product_id" required class="block w-full rounded-lg border-gray-300 bg-gray-50 shadow-sm focus:border-emerald-500 focus:ring focus:ring-emerald-200 transition-colors p-3 border">
                  <option value="" disabled>-- Selecciona un producto --</option>
                  <option v-for="product in products" :key="product.id" :value="product.id" :disabled="product.stock === 0">
                    {{ product.name }} (Stock: {{ product.stock }} | ${{ Number(product.price).toFixed(2) }})
                  </option>
                </select>
              </div>

              <div>
                <label for="quantity" class="block text-sm font-medium text-gray-700 mb-1">Cantidad</label>
                <input type="number" id="quantity" v-model="form.quantity" required min="1" class="block w-full rounded-lg border-gray-300 bg-gray-50 shadow-sm focus:border-emerald-500 focus:ring focus:ring-emerald-200 transition-colors p-3 border" placeholder="Ej: 2" />
              </div>

              <!-- Resumen de venta -->
              <div v-if="selectedProduct && form.quantity > 0" class="bg-emerald-50 p-4 rounded-lg border border-emerald-100">
                <div class="flex justify-between text-sm text-emerald-800 mb-1">
                  <span>Precio unitario:</span>
                  <span class="font-medium">${{ Number(selectedProduct.price).toFixed(2) }}</span>
                </div>
                <div class="flex justify-between text-lg font-bold text-emerald-900">
                  <span>Total estimado:</span>
                  <span>${{ (selectedProduct.price * form.quantity).toFixed(2) }}</span>
                </div>
              </div>

              <button type="submit" :disabled="isSubmitting || !isValidSale" class="w-full flex justify-center py-3 px-4 border border-transparent rounded-lg shadow-sm text-sm font-medium text-white bg-emerald-600 hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-500 transition-all disabled:opacity-50 disabled:cursor-not-allowed">
                <svg v-if="isSubmitting" class="animate-spin -ml-1 mr-2 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                  <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                  <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                <span v-if="!isSubmitting">Registrar Venta</span>
                <span v-else>Procesando...</span>
              </button>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, computed } from 'vue';
import axios from 'axios';

const products = ref([]);
const loading = ref(true);
const isSubmitting = ref(false);
const message = ref(null);

const form = ref({
  product_id: '',
  quantity: 1
});

const selectedProduct = computed(() => {
  if (!form.value.product_id) return null;
  return products.value.find(p => p.id === form.value.product_id);
});

const isValidSale = computed(() => {
  if (!selectedProduct.value) return false;
  return form.value.quantity > 0 && form.value.quantity <= selectedProduct.value.stock;
});

const fetchProducts = async () => {
  loading.value = true;
  try {
    const response = await axios.get('/api/products');
    products.value = response.data;
  } catch (error) {
    console.error("Error fetching products:", error);
    showMessage('error', 'Error al cargar los productos. Asegúrate de que la API esté funcionando.');
  } finally {
    loading.value = false;
  }
};

const showMessage = (type, text) => {
  message.value = { type, text };
  setTimeout(() => {
    message.value = null;
  }, 5000);
};

const submitSale = async () => {
  if (!isValidSale.value) {
    showMessage('error', 'Cantidad inválida o superior al stock disponible.');
    return;
  }

  isSubmitting.value = true;
  message.value = null;

  try {
    const response = await axios.post('/api/sales', form.value);
    
    // Venta exitosa
    showMessage('success', response.data.message || 'Venta registrada con éxito.');
    
    // Resetear formulario (excepto el producto seleccionado para facilitar múltiples ventas, opcional)
    form.value.quantity = 1;
    
    // Actualizar productos para reflejar el nuevo stock
    await fetchProducts();
  } catch (error) {
    console.error("Error submitting sale:", error);
    let errorMessage = 'Error al registrar la venta.';
    if (error.response && error.response.data && error.response.data.message) {
      errorMessage = error.response.data.message;
    }
    showMessage('error', errorMessage);
  } finally {
    isSubmitting.value = false;
  }
};

onMounted(() => {
  fetchProducts();
});
</script>
