<template>
  <div class="wishlist-page">
    <div class="container">
      <h1>My Wishlist</h1>
      <div v-if="loading" class="loading">Loading...</div>
      <div v-else-if="error" class="error">{{ error }}</div>
      <div v-else-if="wishlistItems.length === 0" class="empty">
        <p>Your wishlist is empty</p>
        <router-link to="/shop" class="btn-shop">Start Shopping</router-link>
      </div>
      <div v-else class="wishlist-grid">
        <div v-for="item in wishlistItems" :key="item.id" class="wishlist-item">
          <div class="item-image">
            <img :src="item.product?.image_url || '/placeholder.jpg'" :alt="item.product?.name">
          </div>
          <div class="item-info">
            <h3>{{ item.product?.name }}</h3>
            <p class="price">${{ item.product?.price }}</p>
            <div class="item-actions">
              <button @click="addToCart(item.product_id)" class="btn-cart">Add to Cart</button>
              <button @click="removeItem(item.product_id)" class="btn-remove">Remove</button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { computed, onMounted } from 'vue'
import { useWishlistStore } from '../stores/wishlistStore'
import { useCartStore } from '../stores/cartStore'
import { useAuthStore } from '../stores/authStore'
import { useRouter } from 'vue-router'

const wishlistStore = useWishlistStore()
const cartStore = useCartStore()
const authStore = useAuthStore()
const router = useRouter()

const loading = computed(() => wishlistStore.loading)
const error = computed(() => wishlistStore.error)
const wishlistItems = computed(() => wishlistStore.items)

const addToCart = async (productId) => {
  if (!authStore.isAuthenticated) {
    router.push('/login')
    return
  }
  await cartStore.addToCart({ product_id: productId, quantity: 1 })
}

const removeItem = async (productId) => {
  await wishlistStore.removeFromWishlist(productId)
}

onMounted(async () => {
  if (authStore.isAuthenticated) {
    await wishlistStore.fetchWishlist()
  }
})
</script>

<style scoped>
.wishlist-page {
  padding: 40px 0;
}
.container {
  max-width: 1200px;
  margin: 0 auto;
  padding: 0 20px;
}
h1 {
  color: #FFD700;
  margin-bottom: 30px;
}
.loading, .error, .empty {
  text-align: center;
  padding: 40px;
  color: #fff;
}
.error {
  color: #ff6b6b;
}
.wishlist-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
  gap: 20px;
}
.wishlist-item {
  background: rgba(255,255,255,0.05);
  border-radius: 12px;
  overflow: hidden;
  border: 1px solid rgba(255,215,0,0.1);
  transition: all 0.3s;
}
.wishlist-item:hover {
  transform: translateY(-5px);
  box-shadow: 0 10px 30px rgba(0,0,0,0.3);
}
.item-image {
  height: 200px;
  overflow: hidden;
}
.item-image img {
  width: 100%;
  height: 100%;
  object-fit: cover;
}
.item-info {
  padding: 15px;
}
.item-info h3 {
  color: #fff;
  margin-bottom: 5px;
}
.price {
  color: #FFD700;
  font-size: 18px;
  font-weight: bold;
  margin-bottom: 10px;
}
.item-actions {
  display: flex;
  gap: 10px;
}
.btn-cart, .btn-remove {
  padding: 8px 16px;
  border: none;
  border-radius: 6px;
  cursor: pointer;
  font-weight: 600;
  transition: all 0.3s;
}
.btn-cart {
  background: linear-gradient(135deg, #FFD700, #F5A623);
  color: #1A1A2E;
}
.btn-cart:hover {
  transform: scale(1.05);
}
.btn-remove {
  background: rgba(255,107,107,0.2);
  color: #ff6b6b;
}
.btn-remove:hover {
  background: rgba(255,107,107,0.4);
}
.btn-shop {
  display: inline-block;
  padding: 12px 30px;
  background: linear-gradient(135deg, #FFD700, #F5A623);
  color: #1A1A2E;
  text-decoration: none;
  border-radius: 8px;
  font-weight: 600;
  transition: all 0.3s;
}
.btn-shop:hover {
  transform: translateY(-3px);
  box-shadow: 0 8px 30px rgba(255,215,0,0.3);
}
</style>