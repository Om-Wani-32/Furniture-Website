<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />
    <style>
        body { font-family: 'Poppins', sans-serif; }
    </style>
</head>
<body>
<div class="container max-w-screen-xl p-4"> 
    <div class="container mx-auto p-4">
        <div class="bg-white rounded-lg shadow-md p-6">
            <h2 class="text-xl font-bold">Delivering to Customer</h2>
            <p id="addressDisplay" class="text-gray-600">You Need to Enter your Delivery Address</p>

            <div class="relative">
                <button id="changeAddressBtn" class="text-blue-500 hover:underline">Change</button>
                <div class="hidden absolute top-full right-0 bg-white rounded-lg shadow-md p-6 mt-2 w-72" id="addressForm">
                    <h2 class="text-xl font-bold mb-4">Update Delivery Address</h2>
                    <form id="addressUpdateForm">
                        <div class="mb-4">
                            <label for="fullName" class="block text-gray-700">Full Name</label>
                            <input type="text" id="fullName" class="border border-gray-300 rounded-md p-2 w-full" placeholder="Enter Full Name">
                        </div>
                        <div class="mb-4">
                            <label for="address" class="block text-gray-700">Address</label>
                            <textarea id="address" rows="3" class="border border-gray-300 rounded-md p-2 w-full" placeholder="Enter Address"></textarea>
                        </div>
                        <div class="mb-4">
                            <label for="city" class="block text-gray-700">City</label>
                            <input type="text" id="city" class="border border-gray-300 rounded-md p-2 w-full" placeholder="Enter City">
                        </div>
                        <div class="mb-4">
                            <label for="state" class="block text-gray-700">State</label>
                            <input type="text" id="state" class="border border-gray-300 rounded-md p-2 w-full" placeholder="Enter State">
                        </div>
                        <div class="mb-4">
                            <label for="postalCode" class="block text-gray-700">Postal Code</label>
                            <input type="text" id="postalCode" class="border border-gray-300 rounded-md p-2 w-full" placeholder="Enter Postal Code">
                        </div>
                        <div class="flex justify-end">
                            <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">Update</button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="relative">
                <button id="deliveryBtn" class="text-blue-500 hover:underline">Add Delivery Instructions</button>
                <div class="hidden absolute top-full left-0 bg-white rounded-lg shadow-md p-6 mt-2 w-80" id="deliveryForm">
                    <h2 class="text-xl font-bold mb-4">Delivery Instructions</h2>
                    <form>
                        <div class="mb-4">
                            <label for="instructions" class="block text-gray-700 font-medium">Special Instructions</label>
                            <textarea id="instructions" rows="4" class="border border-gray-300 rounded-md p-2 w-full" placeholder="e.g., Leave at the front door, call before delivery, etc."></textarea>
                        </div>
                        <div class="mb-4">
                            <label for="preferredTime" class="block text-gray-700 font-medium">Preferred Delivery Time</label>
                            <select id="preferredTime" class="border border-gray-300 rounded-md p-2 w-full">
                                <option value="Anytime">Anytime</option>
                                <option value="Morning">Morning (8 AM - 12 PM)</option>
                                <option value="Afternoon">Afternoon (12 PM - 4 PM)</option>
                                <option value="Evening">Evening (4 PM - 8 PM)</option>
                            </select>
                        </div>
                        <div class="flex justify-end space-x-2">
                            <button type="button" id="closeDeliveryBtn" class="border border-gray-400 text-gray-600 px-4 py-2 rounded hover:bg-gray-100">Cancel</button>
                            <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">Save</button>
                        </div>
                    </form>
                </div>
            </div>

            <hr class="my-6">

            <div>
                <h2 class="text-xl font-bold">Order Summary</h2>
                <div class="flex justify-between mb-2">
                    <span>Items:</span>
                    <span id="itemsTotal">$0.00</span>
                </div>
                <div class="flex justify-between mb-2">
                    <span>Delivery:</span>
                    <span>$5.00</span>
                </div>
                <div class="flex justify-between mb-2">
                    <span>Total:</span>
                    <span id="orderTotal">$0.00</span>
                </div>
            </div>

            <hr class="my-6">

            <div class="flex justify-between mb-4">
                <h2 class="text-xl font-bold">Pay on delivery (Cash/Card)</h2>
                <div class="relative">
                    <button id="paymentBtn" class="text-blue-500 hover:underline">Change Payment Option</button>
                    <div id="paymentForm" class="hidden absolute top-full right-0 bg-white rounded-lg shadow-md p-6 mt-2 w-80">
                        <h2 class="text-xl font-bold mb-4">Select Payment Method</h2>
                        <form>
                            <div class="mb-4">
                                <label class="block text-gray-700 font-medium mb-2">Choose Payment Type:</label>
                                <div class="flex flex-col space-y-2">
                                    <label class="flex items-center space-x-2">
                                        <input type="radio" name="paymentType" value="Gift Card" class="payment-option" checked>
                                        <span>Gift Card</span>
                                    </label>
                                    <label class="flex items-center space-x-2">
                                        <input type="radio" name="paymentType" value="Voucher" class="payment-option">
                                        <span>Voucher</span>
                                    </label>
                                    <label class="flex items-center space-x-2">
                                        <input type="radio" name="paymentType" value="Promo Code" class="payment-option">
                                        <span>Promo Code</span>
                                    </label>
                                </div>
                            </div>
                            <div class="mb-4">
                                <label for="paymentInput" class="block text-gray-700 font-medium">Enter Code:</label>
                                <input type="text" id="paymentInput" class="border border-gray-300 rounded-md p-2 w-full" placeholder="Enter Gift Card Code">
                            </div>
                            <div class="flex justify-end space-x-2">
                                <button type="button" id="closePaymentBtn" class="border border-gray-400 text-gray-600 px-4 py-2 rounded hover:bg-gray-100">Cancel</button>
                                <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">Apply</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <p class="text-gray-600">Use a gift card, voucher, or promo code</p>

            <hr class="my-6">

            <a href="successful.php"><button class="mt-6 bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">Next</button></a>
        </div>
    </div>
</div>

<script>
    // Retrieve total amount from localStorage
    const totalAmount = localStorage.getItem('totalAmount') || '0.00';
    const itemsTotal = document.getElementById('itemsTotal');
    const orderTotal = document.getElementById('orderTotal');

    // Update the displayed totals
    itemsTotal.textContent = `$${totalAmount}`;
    orderTotal.textContent = `$${(parseFloat(totalAmount) + 5.00).toFixed(2)}`; // Adding delivery fee

    // Address form toggle
    const changeButton = document.getElementById('changeAddressBtn');
    const addressForm = document.getElementById('addressForm');
    const addressDisplay = document.getElementById('addressDisplay');
    const addressUpdateForm = document.getElementById('addressUpdateForm');

    changeButton.addEventListener('click', () => {
        addressForm.classList.toggle('hidden');
    });

    document.addEventListener('click', (event) => {
        if (!addressForm.contains(event.target) && event.target !== changeButton) {
            addressForm.classList.add('hidden');
        }
    });

    // Update address display on form submission
    addressUpdateForm.addEventListener('submit', (event) => {
        event.preventDefault(); // Prevent form submission
        const fullName = document.getElementById('fullName').value;
        const address = document.getElementById('address').value;
        const city = document.getElementById('city').value;
        const state = document.getElementById('state').value;
        const postalCode = document.getElementById('postalCode').value;

        // Update the address display
        addressDisplay.textContent = `Delivering to: ${fullName}, ${address}, ${city}, ${state}, ${postalCode}`;
        addressForm.classList.add('hidden'); // Hide the form after updating
    });

    // Delivery instructions form toggle
    const deliveryBtn = document.getElementById('deliveryBtn');
    const deliveryForm = document.getElementById('deliveryForm');
    const closeDeliveryBtn = document.getElementById('closeDeliveryBtn');

    deliveryBtn.addEventListener('click', () => {
        deliveryForm.classList.toggle('hidden');
    });

    closeDeliveryBtn.addEventListener('click', () => {
        deliveryForm.classList.add('hidden');
    });

    // Payment options toggle
    const paymentBtn = document.getElementById('paymentBtn');
    const paymentForm = document.getElementById('paymentForm');
    const closePaymentBtn = document.getElementById('closePaymentBtn');

    paymentBtn.addEventListener('click', () => {
        paymentForm.classList.toggle('hidden');
    });

    closePaymentBtn.addEventListener('click', () => {
        paymentForm.classList.add('hidden');
    });
</script>
</body>
</html>