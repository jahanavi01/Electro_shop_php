<?php include "includes/header.php"; ?>
<?php include "includes/sidebar.php"; ?>

<main class="p-8 bg-gray-50 min-h-screen flex flex-col items-center">
    

    <form action="upload.php" method="POST" enctype="multipart/form-data" 
          class="max-w-xl mx-auto mt-20 p-10 bg-white rounded-lg shadow-lg">
        <h1 class="text-2xl font-bold text-center text-gray-800 mb-8">New Product</h1>
        <!-- Product Name -->
        <div>
            <label class="block text-gray-700 font-semibold mb-2">Name</label>
            <input type="text" name="name" required
                   class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-indigo-500 focus:outline-none">
        </div>

        <!-- Category -->
        <div>
            <label class="block text-gray-700 font-semibold mb-2">Category</label>
            <select name="category" required
                    class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                <option value="">All Categories</option>
                <option value="Mobiles">Mobiles</option>
                <option value="Refrigerators">Refrigerators</option>
                <option value="Washing Machines">Washing Machines</option>
                <option value="Microwaves">Microwaves</option>
            </select>
        </div>

        <!-- Price -->
        <div>
            <label class="block text-gray-700 font-semibold mb-2">Price</label>
            <input type="number" name="price" required
                   class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-indigo-500 focus:outline-none">
        </div>

        <!-- Stock -->
        <div>
            <label class="block text-gray-700 font-semibold mb-2">Stock</label>
            <input type="number" name="stock" required
                   class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-indigo-500 focus:outline-none">
        </div>

        <!-- Description -->
        <div>
            <label class="block text-gray-700 font-semibold mb-2">Description</label>
            <textarea name="description" rows="3"
                      class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-indigo-500 focus:outline-none"></textarea>
        </div>

        <!-- Image -->
        <div>
            <label class="block text-gray-700 font-semibold mb-2">Image</label>
            <input type="file" name="image" accept="image/*" required
                   class="w-full border border-gray-300 rounded-lg mb-3 p-3 focus:ring-2 focus:ring-indigo-500 focus:outline-none">
        </div>

        <!-- Submit -->
        <button type="submit" 
                class="w-full bg-gradient-to-r from-indigo-700 to-blue-600 text-white font-bold py-3 rounded-lg shadow-md hover:from-indigo-800 hover:to-blue-700 transition">
            + Add Product
        </button>
    </form>
</main>

<?php include "includes/footer.php"; ?>
