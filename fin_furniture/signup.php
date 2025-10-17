<?php
include 'db.php';

// Initialize error message variable
$error_message = '';
$success_message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Check if the email already exists
    $check_email_query = "SELECT * FROM users WHERE email = '$email'";
    $result = $conn->query($check_email_query);
    
    if ($result->num_rows > 0) {
        $error_message = "Email already in use. Please try another email.";
    } else {
        $sql = "INSERT INTO users (username, email, password) VALUES ('$username', '$email', '$hashed_password')";

        if ($conn->query($sql) === TRUE) {
            $success_message = "Registration successful! Redirecting...";
            header("Refresh: 2; URL=/fin_furniture/");
            exit();
        } else {
            $error_message = "Error: " . $conn->error;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up - Fin Furniture</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
        }
    </style>
</head>
<body class="bg-gray-50 min-h-screen">
    <!-- Back Button -->
    <div class="fixed top-4 left-4">
        <a href="/fin_furniture/" 
           class="flex items-center gap-2 text-gray-600 hover:text-[#35736E] transition-colors duration-200">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            <span>Back to Home</span>
        </a>
    </div>

    <div class="max-w-md w-full mx-auto p-6 min-h-screen flex flex-col justify-center">
        <!-- Logo and Title -->
        <div class="text-center mb-8">
            <h2 class="text-3xl font-bold text-gray-800 mb-2">Create Account</h2>
            <p class="text-gray-600">Join OW Furniture today</p>
        </div>

        <!-- Signup Card -->
        <div class="bg-white rounded-xl shadow-lg p-8">
            <!-- Error/Success Message Display -->
            <?php if (!empty($error_message)): ?>
                <div class="bg-red-50 text-red-500 px-4 py-3 rounded-lg mb-6">
                    <?php echo htmlspecialchars($error_message); ?>
                </div>
            <?php endif; ?>

            <?php if (!empty($success_message)): ?>
                <div class="bg-green-50 text-green-500 px-4 py-3 rounded-lg mb-6">
                    <?php echo htmlspecialchars($success_message); ?>
                </div>
            <?php endif; ?>

            <!-- Signup Form -->
            <form action="signup.php" method="POST" class="space-y-6">
                <!-- Username Field -->
                <div>
                    <label for="username" class="block text-sm font-medium text-gray-700 mb-2">
                        Username
                    </label>
                    <input 
                        type="text" 
                        id="username" 
                        name="username" 
                        required
                        class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-[#35736E] focus:border-transparent outline-none transition duration-200"
                        placeholder="Choose a username"
                    >
                </div>

                <!-- Email Field -->
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                        Email Address
                    </label>
                    <input 
                        type="email" 
                        id="email" 
                        name="email" 
                        required
                        class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-[#35736E] focus:border-transparent outline-none transition duration-200"
                        placeholder="Enter your email"
                    >
                </div>

                <!-- Password Field -->
                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-2">
                        Password
                    </label>
                    <input 
                        type="password" 
                        id="password" 
                        name="password" 
                        required
                        class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-[#35736E] focus:border-transparent outline-none transition duration-200"
                        placeholder="Create a password"
                    >
                    <p class="mt-2 text-sm text-gray-500">
                        Password must be at least 8 characters long
                    </p>
                </div>

                <!-- Terms and Conditions -->
                <div class="flex items-start">
                    <input 
                        type="checkbox" 
                        id="terms" 
                        name="terms" 
                        required
                        class="mt-1 h-4 w-4 text-[#35736E] focus:ring-[#35736E] border-gray-300 rounded"
                    >
                    <label for="terms" class="ml-2 block text-sm text-gray-700">
                        I agree to the 
                        <a href="#" class="text-[#35736E] hover:text-[#2a5c58]">Terms and Conditions</a>
                        and
                        <a href="#" class="text-[#35736E] hover:text-[#2a5c58]">Privacy Policy</a>
                    </label>
                </div>

                <!-- Sign Up Button -->
                <button 
                    type="submit"
                    class="w-full bg-[#35736E] text-white py-3 px-4 rounded-lg hover:bg-[#2a5c58] focus:outline-none focus:ring-2 focus:ring-[#35736E] focus:ring-offset-2 transition duration-200"
                >
                    Create Account
                </button>
            </form>

            <!-- Login Link -->
            <div class="text-center mt-6">
                <p class="text-gray-600">
                    Already have an account? 
                    <a href="login.php" class="text-[#35736E] hover:text-[#2a5c58] font-medium">
                        Sign in
                    </a>
                </p>
            </div>
        </div>

        <!-- Footer -->
        <div class="text-center mt-8">
            <p class="text-gray-500 text-sm">
                © 2025 OW Furniture. All rights reserved.
            </p>
        </div>
    </div>

    <!-- Top Border -->
    <div class="fixed top-0 left-0 w-full h-2 bg-[#35736E]"></div>
</body>
</html>