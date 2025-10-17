<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ergonomic Chair Product Page</title>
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
            <div class="mt-28 min-[375px]:mt-20 md:mt-0 bg-[#DDE3E6] text-[#2F2F2F] text-[15px] rounded-2xl flex justify-center flex-col items-center h-[230px] w-[300px]">
                <img src="images/product-3.png" alt="" class="absolute mb-40 lg:mb-32 min-[375px]:w-[130px] w-[150px] lg:w-[130px] transform hover:scale-105 transition duration-1000 ease-in-out">
                <h2 class="mt-36 font-semibold">Ergonomic Chair</h2>
                <span class="font-semibold">$88.00</span>
            </div>
        </div>
        
        <div class="w-1/2 p-4">
            <h2 class="text-2xl font-bold text-gray-800">Ergonomic Chair</h2>
            <p class="text-gray-600 mt-2">Experience superior comfort with the ergonomic chair, designed to provide optimal support for long hours of sitting. With an adjustable height, breathable mesh back, and contoured seat, it promotes proper posture and reduces strain, making it perfect for both work and relaxation.</p>
            
            <div class="mt-4">
                <span class="text-2xl font-semibold text-green-600">$88.00</span>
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
            <li><strong>Ergonomic Cushion Design -</strong> Features a cushioned seat and backrest that provide enhanced comfort and support for long sitting hours, promoting proper posture.</li>
            <li><strong>Fixed Height -</strong> The chair comes with a fixed height, offering stability and comfort for a variety of workspaces.</li>
            <li><strong>Durable Construction -</strong> Built with a sturdy frame and premium fabric, ensuring long-term durability and reliable performance.</li>
            <li><strong>360° Swivel -</strong> The chair features a smooth 360-degree swivel for easy movement and increased mobility in your workspace.</li>
            <li><strong>Breathable Mesh Back -</strong> The breathable mesh back keeps you cool and comfortable by promoting airflow, preventing discomfort during prolonged use.</li>
            <li><strong>Easy Assembly -</strong> Comes with easy-to-follow instructions and all necessary tools for quick and hassle-free assembly.</li>
        </ul>
    </div>
</div>

<script>
    const addToCartBtn = document.getElementById("addToCartBtn");
    const cartPopup = document.getElementById("cartPopup");

    addToCartBtn.addEventListener("click", () => {
        // Define the item to be added to the cart
        const chairItem = {
            id: 3, // Unique ID for the chair
            name: 'Ergonomic Chair',
            price: 88.00,
            quantity: 1,
            image: 'images/product-3.png'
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