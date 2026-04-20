<script setup>
import Navbar from './components/Navbar.vue'
import Footer from './components/Footer.vue'
import { ref } from 'vue'

const products = ref([
  { id: 1, name: 'Kamera Retro', price: 'Rp 5.000.000', img: 'https://i.pinimg.com/736x/89/c1/20/89c120907f90812e66f486f150c40d35.jpg' },
  { id: 2, name: 'Laptop Slim', price: 'Rp 15.000.000', img: 'https://i.pinimg.com/736x/ee/08/52/ee085210ae28e063d34d867be96dd2e1.jpg' },
  { id: 3, name: 'Phone Pastel', price: 'Rp 3.500.000', img: 'https://i.pinimg.com/736x/f6/d3/99/f6d3995ce4ba9f1782657fd54d90173b.jpg' },
  { id: 4, name: 'Cloud Headset', price: 'Rp 800.000', img: 'https://i.pinimg.com/1200x/42/b1/f5/42b1f5aaa7e5ec48e6a6940ae54a2a91.jpg' },
  { id: 5, name: 'Soft Watch', price: 'Rp 1.200.000', img: 'https://i.pinimg.com/736x/ee/08/52/ee085210ae28e063d34d867be96dd2e1.jpg' },
  { id: 6, name: 'Sky Drone', price: 'Rp 2.500.000', img: 'https://i.pinimg.com/736x/ef/b3/7e/efb37e8b705caf6e4c408da5af315302.jpg' },
])
</script>

<template>
  <div class="app-container">
    <Navbar />

    <main class="content">
      <h1 class="title">Koleksi Pastel</h1>
      
      <div class="product-grid">
        <div v-for="item in products" :key="item.id" class="card">
          <div class="image-wrapper">
             <img :src="item.img" alt="produk">
          </div>
          <h3>{{ item.name }}</h3>
          <p class="price">{{ item.price }}</p>
          <button class="btn-buy">Tambah ke Keranjang</button>
        </div>
      </div>
    </main>

    <Footer />
  </div>
</template>

<style>


* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
  font-family: 'Poppins', sans-serif; /* Ganti font agar lebih modern */
}

.app-container {
  background-color: #EBF5FB; /* Latar biru langit sangat muda */
  min-height: 100vh;
}

.title {
  text-align: center;
  margin: 40px 0;
  color: #2E86C1;
  font-weight: 300;
  letter-spacing: 2px;
}

.content {
  max-width: 1100px;
  margin: 0 auto;
  padding-bottom: 40px;
}

.product-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
  gap: 30px;
  padding: 0 20px;
}

.card {
  background: #ffffff;
  padding: 25px;
  border-radius: 20px; /* Lebih bulat agar terlihat lembut */
  text-align: center;
  border: 1px solid #D6EAF8;
  transition: all 0.3s ease;
}

.card:hover {
  transform: translateY(-8px);
  box-shadow: 0 10px 20px rgba(174, 214, 241, 0.4);
}

.image-wrapper {
  background-color: #F4F9FD;
  border-radius: 15px;
  padding: 10px;
  margin-bottom: 15px;
}

.card img {
  width: 100%;
  border-radius: 10px;
}

.card h3 {
  color: #34495E;
  font-size: 1.2rem;
}

.price {
  color: #5DADE2;
  font-weight: bold;
  margin: 10px 0 20px 0;
}

.btn-buy {
  background-color: #AED6F1;
  color: #2874A6;
  border: none;
  padding: 12px 20px;
  border-radius: 10px;
  cursor: pointer;
  width: 100%;
  font-weight: bold;
  transition: background 0.3s;
}

.btn-buy:hover {
  background-color: #85C1E9;
  color: white;
}
</style>