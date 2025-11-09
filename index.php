<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bakso 88</title>
    <link rel="stylesheet" href="style.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Knewave&family=Montserrat:ital,wght@0,100..900;1,100..900&family=Red+Hat+Display:ital,wght@0,300..900;1,300..900&display=swap" rel="stylesheet">

  </head>
  <body>

  <header class="navbar">
      <img src="img/logo.png" class="logo" alt="Logo">
  </header>

  <section class="hero">
      <h1>Welcome To Bakso 88</h1>
      <h3>Kenangan Rasa, Setiap Suapan!</h3>

      <div class="filter-container">
          <button class="filter-btn active" data-filter="all">Tampilkan Semua</button>
          <button class="filter-btn" data-filter="makanan">Makanan</button>
          <button class="filter-btn" data-filter="minuman">Minuman</button>
      </div>
  </section>

  <section class="product-section">
  <?php 
  $products = [
      ["img/bakso.jpeg","Bakso",15000,"makanan",],
      ["img/mieayam.jpg","Mie Ayam",12000,"makanan"],
      ["img/mb.png","Mie Ayam Bakso",18000,"makanan"],
      ["img/esjeruk.jpeg","Es Jeruk",5000,"minuman"],
      ["img/esteh.jpg","Es Teh",5000,"minuman"],
      ["img/air.png","Air Mineral",5000,"minuman"],
  ];

  foreach($products as $p): ?>
    <div class="card card-item" data-category="<?= $p[3] ?>">
        <img src="<?= $p[0] ?>" alt="" class="product-img">
        <h4><?= $p[1] ?></h4>
        <p><?= $p[3] ?></p>
        <p class="price">Rp <?= number_format($p[2],0,",",".") ?></p>
        <button class="add-cart">Tambah ke Keranjang</button>
    </div>
    <?php endforeach; ?>
  </section>

  <section class="cart-section">
      <h2>Keranjang Belanja</h2>
      <table class="cart-table">
          <tbody id="cart-body"></tbody>
      </table>
      <h3 id="cart-total">Total: Rp 0</h3>
  </section>

  <footer class="footer">
      &copy; Bakso 88 
  </footer>

  <script src="script.js"></script>
</body>
</html>