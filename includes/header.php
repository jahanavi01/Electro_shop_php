<!doctype html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>ElectroShop</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50">

  <!-- Fixed Header -->
  <header class="fixed top-0 left-0 w-full bg-gradient-to-r from-indigo-600 to-blue-500 shadow-md z-50">
    <div class="max-w-7xl mx-auto flex items-center justify-between px-6 py-3">
      <!-- Logo -->
      <div class="flex items-center gap-2 text-white font-bold text-2xl tracking-wide">
        <!-- Shopping cart logo -->
        <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 24 24" class="w-8 h-8 text-yellow-300">
          <path d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2 9h14M10 21a1 1 0 11-2 0 1 1 0 012 0zm8 0a1 1 0 11-2 0 1 1 0 012 0z" />
        </svg>
        ElectroShop
      </div>

      <!-- Navigation -->
      <nav class="hidden md:flex gap-6 text-white font-medium">
        <a href="index.php" class="hover:text-yellow-200 transition">Home</a>
        <a href="mobiles.php" class="hover:text-yellow-200 transition">Mobiles</a>
        <a href="refrigerators.php" class="hover:text-yellow-200 transition">Refrigerators</a>
        <a href="washing_machines.php" class="hover:text-yellow-200 transition">Washing Machines</a>
      </nav>

      <!-- Add Product Button -->
      <a href="add_product.php" class="ml-4 bg-yellow-400 hover:bg-yellow-500 text-gray-900 px-4 py-2 rounded-lg font-semibold transition">
        + Add Product
      </a>
    </div>
  </header>
