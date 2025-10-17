<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Placed Successfully</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.10.0/gsap.min.js"></script>
</head>
<body class="bg-[rgb(53,115,110)]">

    <div class="flex justify-center items-center min-h-screen">
        <div class="bg-white rounded-xl shadow-lg p-8 w-full sm:w-120 md:w-1/2 lg:w-1/3" id="orderSuccessDiv">
            <!-- Success Icon -->
            <div class="flex justify-center items-center mb-6" id="successIcon">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-24 h-24 text-green-500">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>

            <!-- Title -->
            <h2 class="text-3xl font-semibold text-center text-gray-800 mb-4" id="orderTitle">Order Placed Successfully!</h2>

            <!-- Order Details -->
            <p class="text-lg text-gray-600 text-center mb-6" id="orderDetails">Your order has been placed successfully. You will receive an email confirmation shortly.</p>

            <p class="text-lg text-gray-600 text-center mb-8" id="shippingDetails">You will be notified via email when your order is shipped.</p>
  
            <!-- Action Buttons with Timer -->
            <div class="flex items-center justify-center">
                <a href="../index.php" class="bg-blue-500 hover:bg-blue-700 text-white font-semibold py-3 px-6 rounded-full shadow-md transition duration-300 ease-in-out transform hover:scale-105">
                    Continue Shopping
                </a>

                <!-- Timer -->
                <div class="ml-4 text-gray-700 font-semibold" id="timer">Redirecting in <span id="countdown">5</span> seconds</div>
            </div>
        </div>
    </div>

    <script>
        // GSAP Animations to boost excitement
        window.onload = () => {
            // Animate the main div with a slide-up and fade-in effect
            gsap.from("#orderSuccessDiv", {
                duration: 1.5,
                opacity: 0,
                y: 100,
                ease: "power4.out",
                delay: 0.3
            });

            // Animate the success icon with a bounce effect
            gsap.from("#successIcon", {
                duration: 1.5,
                opacity: 0,
                scale: 0.5,
                ease: "bounce.out",
                delay: 0.5
            });

            // Animate the title text with a fade-in effect
            gsap.from("#orderTitle", {
                duration: 1,
                opacity: 0,
                y: -50,
                ease: "power4.out",
                delay: 1
            });

            // Animate the order details text with a slide-up effect
            gsap.from("#orderDetails", {
                duration: 1,
                opacity: 0,
                y: 50,
                ease: "power4.out",
                delay: 1.5
            });

            // Animate the shipping details with a fade-in and slide-up effect
            gsap.from("#shippingDetails", {
                duration: 1,
                opacity: 0,
                y: 50,
                ease: "power4.out",
                delay: 2
            });

            // Animate the action buttons with a zoom-in effect
            gsap.from("#actionButtons", {
                duration: 1,
                opacity: 0,
                scale: 0.8,
                ease: "back.out(1.7)",
                delay: 2.5
            });

            // Countdown timer functionality
            let countdownValue = 10;
            const countdownElement = document.getElementById("countdown");
            const countdownInterval = setInterval(() => {
                countdownValue--;
                countdownElement.textContent = countdownValue;

                if (countdownValue <= 0) {
                    clearInterval(countdownInterval);
                    window.location.href = "../index.php";
                }
            }, 1000);
        };
    </script>

</body>
</html>
