<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register Form</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-50 min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-md">
        <div class="bg-white rounded-lg shadow-md p-8">
            <div class="text-center mb-8">
                <!-- Dynamic title and description based on form mode -->
                <h1 id="form-title" class="text-2xl font-bold text-gray-900 mb-2">Register Here</h1>
 
            </div>

            <form class="space-y-6" action="Function.php" method="post" enctype="multipart/form-data">
                <!-- Added name field for registration -->
                <div id="name-field" >
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                        Full Name
                    </label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                        placeholder="Enter your full name">
                </div>

                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                        Email Address
                    </label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        required
                        class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                        placeholder="Enter your email">
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-2">
                        Password
                    </label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        required
                        class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                        placeholder="Enter your password">
                </div>

                <!-- Added confirm password field for registration -->
                <div id="confirm-password-field" >
                    <label for="profile" class="block text-sm font-medium text-gray-700 mb-2">
                        Profile
                    </label>
                    <input
                        type="file"
                        id="profile"
                        name="profile"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                </div>

                <!-- Remember me checkbox only shows in login mode -->
                <div id="remember-section" class="flex items-center justify-between">
                    <div class="flex items-center">
                        <input
                            type="checkbox"
                            id="remember"
                            name="remember"
                            class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                        <label for="remember" class="ml-2 block text-sm text-gray-700">
                            Remember me
                        </label>
                    </div>

                    <a href="#" class="text-sm text-blue-600 hover:text-blue-500">
                        Forgot password?
                    </a>
                </div>

               

                <!-- Dynamic submit button text -->
                <button
                    type="submit"
                    id="submit-button"
                    name="submitRegister"
                    class="w-full bg-blue-600 text-white py-2 px-4 rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition duration-200 font-medium">
                    Sign Up
                </button>
            </form>

            <div class="mt-6 text-center">
                <!-- Dynamic toggle text and functionality -->
                <p class="text-sm text-gray-600">
                    <span id="toggle-text">Already have an account?</span>
                    <a href="login.php">
                        <button
                        type="button"
                        id="toggle-button"
                        class="text-blue-600 hover:text-blue-500 font-medium ml-1 focus:outline-none">
                        Sign in here
                    </button>
                    </a>
                </p>
            </div>
        </div>
    </div>


</body>

</html>