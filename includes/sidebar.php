<!-- Sidebar -->
<aside class="w-64 h-screen bg-gradient-to-b from-indigo-700 to-blue-600 text-white p-6 fixed left-0 top-16">
  
  <h2 class="text-2xl font-bold mb-6">Dashboard</h2>

  <!-- Start Form -->
  <form method="GET" action="index.php"> 
    
    <!-- Search -->
    <div class="mb-6">
      <label for="search" class="block text-sm font-semibold text-yellow-300 mb-2">Search</label>
      <input type="text" id="search" placeholder="Search products..." name="product_name"
        class="w-full px-3 py-2 rounded-lg bg-white text-gray-900 placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-yellow-400">
    </div>

    <!-- Category Filter -->
    <div class="mb-6">
      <label for="category" class="block text-sm font-semibold text-yellow-300 mb-2">Filter by Category</label>
      <select id="category" name="category" 
              class="w-full px-3 py-2 rounded-lg bg-white text-gray-900 border border-gray-300 focus:outline-none focus:ring-2 focus:ring-yellow-400">
        <option value="">All Categories</option>
        <option value="Mobiles">Mobiles</option>
        <option value="Washing Machines">Washing Machines</option>
        <option value="Refrigerators">Refrigerators</option>
      </select>
    </div>

    <!-- Price Filter -->
    <div class="mb-6">
      <label class="block text-sm font-semibold text-yellow-300 mb-2">Filter by Price</label>
      <input type="number" placeholder="Min Price" name="min_price"
        class="w-full mb-3 px-3 py-2 rounded-lg bg-white text-gray-900 placeholder-gray-500 border border-gray-300 focus:outline-none focus:ring-2 focus:ring-yellow-400">
      <input type="number" placeholder="Max Price" name="max_price"
        class="w-full px-3 py-2 rounded-lg bg-white text-gray-900 placeholder-gray-500 border border-gray-300 focus:outline-none focus:ring-2 focus:ring-yellow-400">
    </div>

    <!-- Apply Button -->
    <button type="submit" 
            class="w-full bg-yellow-400 hover:bg-yellow-500 text-gray-900 font-semibold py-2 rounded-lg transition">
      Apply
    </button>
  </form>
  <!-- End Form -->

</aside>



