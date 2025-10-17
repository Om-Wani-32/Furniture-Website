<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
</head>
<body class="bg-gray-100 font-Poppins">

    <div class="container mx-auto px-4 py-8">
        <h1 class="text-3xl font-semibold text-gray-800 mb-6">Shopping Cart</h1>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Cart Items -->
            <div class="space-y-6 w-full">
                <!-- Cart items will be dynamically added here -->
            </div>

            <!-- Cart Summary -->
            <div class="bg-white p-6 rounded-lg shadow-md w-full">
                <h2 class="text-2xl font-semibold text-gray-800">Cart Total</h2>
                <div id="cartSummary" class="text-lg text-gray-600"></div>
                <p class="text-sm text-gray-600">This order contains a gift</p>

                <a href="./buy/buy.php"><div class="mt-6">
                    <button id="proceedBtn" class="w-full py-3 bg-yellow-400 hover:bg-yellow-500 text-white font-semibold rounded-md shadow-md focus:outline-none focus:ring-2 focus:ring-yellow-300">
                        Proceed to Buy
                    </button></a>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Initialize cartItems from localStorage or use default if not found
        let cartItems = JSON.parse(localStorage.getItem('cartItems')) || [];

        // Function to update the cart display
        function updateCart() {
            const cartContainer = document.querySelector('.space-y-6');
            cartContainer.innerHTML = '';
            let totalAmount = 0;
            let cartSummary = '';

            cartItems.forEach(item => {
                const itemElement = document.createElement('div');
                itemElement.classList.add('bg-white', 'p-4', 'rounded-lg', 'shadow-md', 'flex', 'space-x-4', 'items-center');
                itemElement.innerHTML = `
                    <div class="mt-28 min-[375px]:mt-20 md:mt-0 bg-[#DDE3E6] text-[#2F2F2F] text-[15px] rounded-2xl flex justify-center flex-col items-center h-[230px] w-[400px]">
                        <img src="${item.image}" alt="" class="absolute mb-44 lg:mb-36 w-[200px] min-[375px]:w-[150px] lg:w-[180px] transform hover:scale-105 transition duration-1000 ease-in-out">
                        <h2 class="mt-36 font-semibold">${item.name}</h2>
                        <span class="font-semibold price">$${item.price.toFixed(2)}</span>
                    </div>
                    <div class="flex-grow">
                        <h3 class="text-lg font-semibold text-gray-800">${item.name}</h3>
                        <p class="text-gray-600 text-sm font-medium">$${item.price.toFixed(2)}</p>
                        <div class="mt-4 flex items-center space-x-2">
                            <button class="w-8 h-8 bg-gray-200 rounded-full text-gray-600 hover:bg-gray-300 minus-btn" data-id="${item.id}">-</button>
                            <span class="quantity text-lg font-semibold">${item.quantity}</span>
                            <button class="w-8 h-8 bg-gray-200 rounded-full text-gray-600 hover:bg-gray-300 plus-btn" data-id="${item.id}">+</button>
                        </div>
                    </div>
                `;
                cartContainer.appendChild(itemElement);
                totalAmount += item.price * item.quantity;

                // Prepare the cart summary
                cartSummary += `
                    <p class="text-gray-800">${item.name}: ${item.quantity} x $${item.price.toFixed(2)} = $${(item.price * item.quantity).toFixed(2)}</p>
                `;
            });

            // Update the total amount and cart summary
            document.getElementById('cartSummary').innerHTML = `
                ${cartSummary}
                <hr class="my-4">
                <p class="text-xl font-semibold text-gray-800">Total: $${totalAmount.toFixed(2)}</p>
            `;

            // Save cartItems to localStorage
            localStorage.setItem('cartItems', JSON.stringify(cartItems));
            // Save total amount to localStorage for use in buy.php
            localStorage.setItem('totalAmount', totalAmount.toFixed(2));
        }

        // Handle button clicks to adjust quantity
        document.addEventListener('click', (e) => {
            if (e.target.classList.contains('plus-btn')) {
                const itemId = e.target.dataset.id;
                const item = cartItems.find(i => i.id === parseInt(itemId));
                item.quantity++;
                updateCart();
            }

            if (e.target.classList.contains('minus-btn')) {
                const itemId = e.target.dataset.id;
                const item = cartItems.find(i => i.id === parseInt(itemId));
                if (item.quantity > 1) {
                    item.quantity--;
                } else {
                    cartItems = cartItems.filter(i => i.id !== parseInt(itemId)); // Remove item if quantity is 0
                }
                updateCart();
            }
        });

        // Initialize the cart on page load
        updateCart();
    </script>

</body>
</html>