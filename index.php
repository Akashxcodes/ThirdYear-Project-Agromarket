<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>AgroMarket - Home</title>

 
<script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

  <!-- Optional: Smooth scroll -->
  <style>
    html { scroll-behavior: smooth; }
  </style>
</head>

<body class="font-sans bg-gray-50 text-gray-800">

<!-- Hero Section -->
<section class="relative bg-cover bg-center h-[100vh]" 
style="background-image:url('/AgroMarket/uploads/products/farm.jpg')">



  <!-- Navbar -->
  <header class="absolute top-0 left-0 w-full z-30">
    <div class="container mx-auto flex justify-between items-center px-6 py-4 text-white">
      <h1 class="text-2xl font-bold flex items-center gap-2">
        <i class="fas fa-seedling text-yellow-300 animate-pulse"></i> AgroMarket
      </h1>

      <nav>
        <ul class="flex gap-6 font-medium tracking-wide text-lg">
          <li><a href="#hero" class="hover:text-yellow-300 transition"><i class="fas fa-home"></i> Home</a></li>
          <li><a href="/agromarket/customer/products.php" class="hover:text-yellow-300 transition"><i class="fas fa-store"></i> Market</a></li>
          <?php if(isset($_SESSION['user_id'])) { ?>

    <?php if($_SESSION['role'] == 'farmer') { ?>
        <a href="/agromarket/farmer/dashboard.php" class="hover:text-yellow-300">
            <i class="fas fa-gauge"></i> Dashboard
        </a>
    <?php } ?>

    <?php if($_SESSION['role'] == 'customer') { ?>
        <a href="/agromarket/customer/dashboard.php" class="hover:text-yellow-300">
            <i class="fas fa-gauge"></i> Dashboard
        </a>
    <?php } ?>

    <?php if($_SESSION['role'] == 'admin') { ?>
        <a href="/agromarket/admin/dashboard.php" class="hover:text-yellow-300">
            <i class="fas fa-gauge"></i> Admin Panel
        </a>
    <?php } ?>

<?php } ?>

           <?php if(isset($_SESSION['user_id'])) { ?>

            <!-- Logout -->
            <a href="/agromarket/auth/logout.php" 
               class="bg-red-500 hover:bg-red-400 px-4 py-1 rounded-lg shadow transition duration-200">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>

        <?php } else { ?>

            <!-- Login -->
            <a href="/agromarket/auth/login.php" 
               class="bg-white text-green-700 hover:bg-gray-200 px-4 py-1 rounded-lg shadow transition duration-200">
                <i class="fas fa-user"></i> Login
            </a>

        <?php } ?>
         
        </ul>
      </nav>
    </div>
  </header>

  <!-- Hero Content -->
  <div class="relative flex items-center justify-center h-full text-center px-6">
    <div class="max-w-3xl text-white">
      <h1 class="text-4xl md:text-6xl font-bold mb-4 text-yellow-400 drop-shadow-lg">
        Fresh From Farm to You
      </h1>
      <p class="text-lg md:text-xl mb-8 text-gray-100 drop-shadow-md">
        Organic • Sustainable • Fair Trade. <br>
        Support farmers and bring healthy food directly to your table.
      </p>
      <div class="flex flex-col sm:flex-row justify-center gap-4">
        <a href="/agromarket/customer/products.php" class="bg-yellow-500 hover:bg-yellow-600 text-white px-8 py-3 rounded-full font-semibold shadow-lg transform hover:scale-105 transition duration-300 flex items-center justify-center gap-2">
          <i class="fas fa-store"></i> Explore Market
        </a>
        <a href="/agromarket/auth/login.php" class="border-2 border-white px-8 py-3 rounded-full font-semibold hover:bg-white hover:text-green-700 transition duration-300 flex items-center justify-center gap-2">
          <i class="fas fa-user-plus"></i> Join Us
        </a>
      </div>
    </div>
  </div>
</section>

<!-- 🗂️ CATEGORY SECTION -->
<section class="py-20 bg-gray-100">
  <h2 class="text-4xl font-bold text-center text-green-700 mb-12">
    Shop by Category
  </h2>

  <div class="max-w-7xl mx-auto grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-10 px-6">

    <!-- Category Card - Vegetables -->
    <a href="/agromarket/customer/categories/vegetables.php"
       class="bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-2xl transform hover:-translate-y-2 transition">
       
       <img src="/agromarket/uploads/products/vegetables.png"
            alt="Vegetables" class="h-40 w-full object-cover">

       <div class="p-6 text-center">
         <h3 class="text-xl font-semibold text-gray-800">Vegetables</h3>
       </div>
    </a>

    <!-- Category Card - Fruits -->
    <a href="/agromarket/customer/categories/fruits.php"
       class="bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-2xl transform hover:-translate-y-2 transition">
       
       <img src="/agromarket/uploads/products/fruits.png"
            alt="Fruits" class="h-40 w-full object-cover">

       <div class="p-6 text-center">
         <h3 class="text-xl font-semibold text-gray-800">Fruits</h3>
       </div>
    </a>

    <!-- Category Card - Milk Products -->
    <a href="/agromarket/customer/categories/milk.php"
       class="bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-2xl transform hover:-translate-y-2 transition">
       
       <img src="/agromarket/uploads/products/milkproduct.png"
            alt="Milk Products" class="h-40 w-full object-cover">

       <div class="p-6 text-center">
         <h3 class="text-xl font-semibold text-gray-800">Milk Products</h3>
       </div>
    </a>

    <!-- Category Card - Grains -->
    <a href="/agromarket/customer/categories/grains.php"
       class="bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-2xl transform hover:-translate-y-2 transition">
       
       <img src="/agromarket/uploads/products/grains.png"
            alt="Grains" class="h-40 w-full object-cover">

       <div class="p-6 text-center">
         <h3 class="text-xl font-semibold text-gray-800">Grains</h3>
       </div>
    </a>

  </div>
</section>


<!-- Features Section -->
<section class="py-20 bg-white text-center">
  <h2 class="text-3xl md:text-4xl font-bold text-green-700 mb-16">Why Choose AgroMarket?</h2>
  <div class="container mx-auto grid gap-10 md:grid-cols-3 px-6">
    <div class="bg-green-50 p-8 rounded-lg shadow hover:shadow-xl transition transform hover:-translate-y-2 duration-300">
      <h3 class="text-xl font-semibold text-yellow-600 mb-4 flex justify-center items-center gap-2">
        <i class="fas fa-seedling animate-pulse"></i> Organic Produce
      </h3>
      <p class="text-gray-700">All crops are grown naturally without harmful chemicals or pesticides.</p>
    </div>
    <div class="bg-green-50 p-8 rounded-lg shadow hover:shadow-xl transition transform hover:-translate-y-2 duration-300">
      <h3 class="text-xl font-semibold text-yellow-600 mb-4 flex justify-center items-center gap-2">
        <i class="fas fa-tractor animate-pulse"></i> Direct from Farmers
      </h3>
      <p class="text-gray-700">Support local farmers by purchasing directly without middlemen.</p>
    </div>
    <div class="bg-green-50 p-8 rounded-lg shadow hover:shadow-xl transition transform hover:-translate-y-2 duration-300">
      <h3 class="text-xl font-semibold text-yellow-600 mb-4 flex justify-center items-center gap-2">
        <i class="fas fa-shipping-fast animate-pulse"></i> Fast Delivery
      </h3>
      <p class="text-gray-700">Fresh fruits, vegetables, and grains delivered straight to your doorstep.</p>
    </div>
  </div>
</section>

<!-- ⭐ FEEDBACK / REVIEWS SECTION -->
<section class="py-20 bg-white">
  <h2 class="text-4xl font-bold text-center text-green-700 mb-12">
    What Our Customers Say
  </h2>

  <div class="max-w-6xl mx-auto grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-10 px-6">

    <!-- Review Card 1 -->
    <div class="bg-green-50 p-8 rounded-2xl shadow hover:shadow-xl transition transform hover:-translate-y-2 duration-300">
      <div class="flex items-center gap-4 mb-4">
        <img src="/AgroMarket/uploads/profiles/user1.png" class="w-14 h-14 rounded-full object-cover" alt="">
        <div>
          <h3 class="font-semibold text-gray-800 text-lg">Rahul Sharma</h3>
          <p class="text-yellow-500 text-sm">
            ★★★★★
          </p>
        </div>
      </div>
      <p class="text-gray-700">
        “AgroMarket delivers the freshest fruits and vegetables.  
        The quality is amazing and delivery is always quick!”
      </p>
    </div>

    <!-- Review Card 2 -->
    <div class="bg-green-50 p-8 rounded-2xl shadow hover:shadow-xl transition transform hover:-translate-y-2 duration-300">
      <div class="flex items-center gap-4 mb-4">
        <img src="/AgroMarket/uploads/profiles/user2.png" class="w-14 h-14 rounded-full object-cover" alt="">
        <div>
          <h3 class="font-semibold text-gray-800 text-lg">Priya Verma</h3>
          <p class="text-yellow-500 text-sm">
            ★★★★★
          </p>
        </div>
      </div>
      <p class="text-gray-700">
        “I love buying directly from farmers!  
        The products are organic, fresh and reasonably priced.”
      </p>
    </div>

    <!-- Review Card 3 -->
    <div class="bg-green-50 p-8 rounded-2xl shadow hover:shadow-xl transition transform hover:-translate-y-2 duration-300">
      <div class="flex items-center gap-4 mb-4">
        <img src="/AgroMarket/uploads/profiles/user3.png" class="w-14 h-14 rounded-full object-cover" alt="">
        <div>
          <h3 class="font-semibold text-gray-800 text-lg">Aman Patel</h3>
          <p class="text-yellow-500 text-sm">
            ★★★★☆
          </p>
        </div>
      </div>
      <p class="text-gray-700">
        “Very convenient platform.  
        The grains and dairy products are top quality.”
      </p>
    </div>

  </div>
    <div class="text-center mt-12">
    <a href="/agromarket/customer/view-feedback.php"
       class="bg-yellow-500 hover:bg-yellow-600 text-white px-8 py-3 rounded-full font-semibold shadow-lg transform hover:scale-105 transition duration-300">
       View Review
    </a>
  </div>

 
</section>


<!-- About Farmers Section -->
<section class="py-20 bg-green-100 text-center">
  <div class="container mx-auto px-6 max-w-4xl">
    <h2 class="text-3xl md:text-4xl font-bold text-green-700 mb-8">About Our Farmers</h2>
    <p class="text-lg md:text-xl leading-relaxed text-gray-800">
      At <strong>AgroMarket</strong>, we work with farmers who practice sustainable and organic farming methods.  
      Our farmers are dedicated to growing healthy crops while protecting the environment.  
      Every product you buy helps them earn a fair income and support their families.  
      Together, we are building a healthier food system for future generations.
    </p>
  </div>
</section>

<!-- Footer -->
<footer class="bg-green-700 text-white text-center py-6">
  <p>&copy; <?php echo date("Y"); ?> AgroMarket. All rights reserved.</p>
</footer>

</body>
</html>