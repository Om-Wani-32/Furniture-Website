<?php
session_start();
include 'db.php';

// Initialize error message variable
$error_message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    $user_type = $_POST['user_type']; // Get the user type from the form

    $sql = "SELECT * FROM users WHERE email = '$email'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];

            // Redirect based on user type
            if ($user_type === 'admin') {
                header("Location: admin.php");
            } else {
                header("Location: /fin_furniture/");
            }
            exit();
        } else {
            $error_message = "Incorrect password. Please try again.";
        }
    } else {
        $error_message = "No user found with this email. Please try again or sign up.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Fin Furniture</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
        }
    </style>
</head>
<body class="bg-gray-50 min-h-screen flex items-center justify-center">
    <div class="max-w-md w-full mx-auto p-6">
        <!-- Logo and Title -->
        <div class="text-center mb-8">
            <h2 class="text-3xl font-bold text-gray-800 mb-2">Welcome Back</h2>
            <p class="text-gray-600">Please sign in to your account</p>
        </div>

        <!-- Back Button -->
        <div class="mb-4">
            <a href="/fin_furniture" class="flex items-center text-sm text-[#35736E] hover:text-[#2a5c58]">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 mr-2" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM9 4v5H6.414l3.293 3.293a1 1 0 010 1.414l-4 4a1 1 0 01-1.414-1.414L7.586 10H9V4a1 1 0 112 0z" clip-rule="evenodd" />
                </svg>
                Back to Home
            </a>
        </div>

        <!-- Login Card -->
        <div class="bg-white rounded-xl shadow-lg p-8">
            <!-- Error Message Display -->
            <?php if (!empty($error_message)): ?>
                <div class="bg-red-50 text-red-500 px-4 py-3 rounded-lg mb-6">
                    <?php echo htmlspecialchars($error_message); ?>
                </div>
            <?php endif; ?>

            <!-- Login Form -->
            <form action="login.php" method="POST" class="space-y-6">
                <!-- User Type Selection -->
                <div>
                    <label for="user_type" class="block text-sm font-medium text-gray-700 mb-2">
                        Login as
                    </label>
                    <select 
                        id="user_type" 
                        name="user_type" 
                        required
                        class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-[#35736E] focus:border-transparent outline-none transition duration-200"
                    >
                        <option value="user">User </option>
                        <option value="admin">Admin</option>
                    </select>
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
                        placeholder="Enter your password"
                    >
                </div>

                <!-- Remember Me and Forgot Password -->
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <input 
                            type="checkbox" 
                            id="remember" 
                            name="remember" 
                            class="h-4 w-4 text-[#35736E] focus:ring-[#35736E] border-gray-300 rounded"
                        >
                        <label for="remember" class="ml-2 block text-sm text-gray-700">
                            Remember me
                        </label>
                    </div>
                    <div>
                        <a href="#" class="text-sm text-[#35736E] hover:text-[#2a5c58]">
                            Forgot your password?
                        </a>
                    </div>
                </div>

                <!-- Login Button -->
                <button 
                    type="submit"
                    class="w-full bg-[#35736E] text-white py-3 px-4 rounded-lg hover:bg-[#2a5c58] focus:outline-none focus:ring-2 focus:ring-[#35736E] focus:ring-offset-2 transition duration-200"
                >
                    Sign In
                </button>
            </form>

            <!-- Sign Up Link -->
            <div class="text-center mt-6">
                <p class="text-gray-600">
                    Don't have an account? 
                    <a href="signup.php" class="text-[#35736E] hover:text-[#2a5c58] font-medium">
                        Sign up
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

    <!-- Optional: Add some decorative elements -->
    <div class="fixed top-0 left-0 w-full h-2 bg-[#35736E]"></div>
</body>
</html>