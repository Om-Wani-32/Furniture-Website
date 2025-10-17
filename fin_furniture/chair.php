<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chair Product Page</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />
    <style>
        body { font-family: 'Poppins', sans-serif; }
    </style>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">

<div class="bg-white shadow-lg rounded-lg p-6 flex flex-col max-w-4xl w-full my-8">

    <div class="flex">
        <div class="w-1/2 flex items-center justify-center">
            <div class="mt-20 bg-[#DDE3E6] text-[#2F2F2F] text-[15px] rounded-2xl flex justify-center flex-col items-center h-[230px] relative w-[200px]">
                <img src="images/product-1.png" alt="" class="absolute mb-44 w-[180px] transform hover:scale-105 transition duration-1000 ease-in-out">
                <h2 class="mt-36 font-semibold">Modern Chair</h2>
                <span class="font-semibold">$60.00</span>
            </div>
        </div>
        
        <div class="w-1/2 p-4">
            <h2 class="text-2xl font-bold text-gray-800">Modern Chair</h2>
            <p class="text-gray-600 mt-2">A stylish and comfortable chair with a soft cushion and sturdy wooden legs. Perfect for home or office use.</p>
            
            <div class="mt-4">
                <span class="text-2xl font-semibold text-green-600">$60.00</span>
            </div>
            
            <div class="mt-2">
                <span class="text-sm text-gray-500">Availability:</span> 
                <span class="text-green-600 font-semibold">In Stock</span>
            </div>
            
            <div class="mt-4">
                <button id="addToCartBtn" class="bg-[rgb(53,115,110)] text-white px-6 py-2 rounded-full hover:bg-[rgb(53,115,110)]/80 transition shadow-md">
                    Add to cart 
                </button>

                <div id="cartPopup" class="hidden fixed bottom-5 right-5 bg-green-500 text-white py-3 px-6 rounded-lg shadow-lg transition-opacity duration-300">
                    ✅ Added to Cart
                </div>

                <a href="./cart2.php"><button class="border border-black text-black px-6 py-2 rounded-full ml-4 hover:bg-black hover:text-white transition">
                    View Cart
                </button></a>
            </div>
        </div>
    </div>

    <div class="border-t mt-6 pt-4 flex justify-between text-center text-blue-700">
        <div class="flex flex-col items-center">
            <span class="material-symbols-outlined text-3xl">local_shipping</span>
            <span class="mt-2">Free Delivery</span>
        </div>
        <div class="flex flex-col items-center">
            <span class="material-symbols-outlined text-3xl">autorenew</span>
            <span class="mt-2">10 Days Replacement</span>
        </div>
        <div class="flex flex-col items-center">
            <span class="material-symbols-outlined text-3xl">verified</span>
            <span class="mt-2">7 Day Warranty</span>
        </div>
        <div class="flex flex-col items-center">
            <span class="material-symbols-outlined text-3xl">lock</span>
            <span class="mt-2">Secure Transaction</span>
        </div>
    </div>

    <div class="border-t mt-6 pt-4">
        <h2 class="text-xl font-bold text-gray-800 mb-2">About This Item</h2>
        <ul class="list-disc list-outside text-gray-700 space-y-2">
            <li><strong>Premium Build Quality -</strong> Crafted with a durable wooden frame and high-density foam for long-lasting comfort and support.</li>
            <li><strong>Stylish & Modern -</strong> Designed with a sleek, contemporary look that complements any home, office, or workspace decor.</li>
            <li><strong>Ergonomic Comfort -</strong> Features a curved backrest and cushioned seat, providing excellent lumbar support for prolonged sitting.</li>
            <li><strong>Versatile Usage -</strong> Ideal for dining rooms, study areas, workspaces, or even as an accent chair in your living room.</li>
            <li><strong>Easy Assembly -</strong> Comes with simple instructions and all necessary tools, making setup quick and hassle-free.</li>
            <li><strong>Perfect for Any Space -</strong> Whether placed in a cozy corner, at a dining table, or in a home office, this chair enhances the aesthetic appeal of any room.</li>
        </ul>
    </div>
</div>

<script>
    const addToCartBtn = document.getElementById("addToCartBtn");
    const cartPopup = document.getElementById("cartPopup");

    addToCartBtn.addEventListener("click", () => {
        // Define the item to be added to the cart
        const chairItem = {
            id: 1, // Unique ID for the chair
            name: 'Modern Chair',
            price: 60.00,
            quantity: 1,
            image: 'images/product-1.png'
        };

        // Get existing cart items from localStorage or initialize an empty array
        let cartItems = JSON.parse(localStorage.getItem('cartItems')) || [];

        // Check if the item already exists in the cart
        const existingItemIndex = cartItems.findIndex(item => item.id === chairItem.id);
        if (existingItemIndex > -1) {
            // If it exists, increase the quantity
            cartItems[existingItemIndex].quantity += 1;
        } else {
            // If it doesn't exist, add it to the cart
            cartItems.push(chairItem);
        }

        // Save the updated cart items back to localStorage
        localStorage.setItem('cartItems', JSON.stringify(cartItems));

        // Show the popup
        cartPopup.classList.remove("hidden");
        cartPopup.classList.add("opacity-100");

        setTimeout(() => {
            cartPopup.classList.add("hidden");
            cartPopup.classList.remove("opacity-100");
        }, 2000); // Hide after 2 seconds
    });
</script>
</body>
</html>