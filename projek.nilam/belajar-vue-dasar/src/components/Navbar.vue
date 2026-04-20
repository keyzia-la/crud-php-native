<template>
  <nav class="navbar">
    <div class="logo">Elena's Shop</div>
    <ul class="nav-links">
      <li><router-link to="/">Home</router-link></li>
      <li><router-link to="/produk">Produk</router-link></li>
      <li><router-link to="/kontak">Contact</router-link></li>
    </ul>
  </nav>
</template>

<style scoped>
.navbar {
  position: fixed;
  top: 0;
  left: 0; /* Pastikan mulai dari paling kiri */
  width: 100%;
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 15px 40px;
  /* Warna biru pastel yang lebih solid agar senada footer */
  background: #B9D9EB; 
  backdrop-filter: blur(10px);
  box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
  box-sizing: border-box; /* Sangat penting agar padding tidak menambah lebar */
  z-index: 1000;
}

.logo {
  font-size: 1.5rem;
  font-weight: bold;
  color: #4A4A4A;
}

.nav-links {
  list-style: none;
  display: flex;
  gap: 20px;
  margin: 0;
  padding: 0;
}

.nav-links a {
  text-decoration: none;
  color: #4A4A4A;
  font-weight: 500;
  padding: 8px 15px;
  transition: all 0.3s ease;
  border-radius: 8px;
}

.nav-links a:hover,
.nav-links a.router-link-active {
  color: #ffffff;
  background-color: #89CFF0; /* Biru yang sedikit lebih cerah saat aktif */
}
</style>