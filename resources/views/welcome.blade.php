<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SmartSpeak - AI Public Speaking Learning Platform</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>

<body class="min-h-screen bg-gray-50">
    <div class="flex min-h-screen">
        <!-- Main Container -->
        <div class="w-full max-w-6xl mx-auto flex items-center justify-center p-4">
            <!-- Login Form Container -->
            <div id="loginContainer" class="bg-white rounded-3xl shadow-2xl overflow-hidden w-full max-w-5xl">
                <div id="loginSection" class="grid grid-cols-1 sm:grid-cols-2">
                    <!-- Left Side - Login Form -->
                    <div class="p-8 lg:p-12">
                        <!-- Logo and Header -->
                        <div class="flex items-center mb-6">
                            <div class="w-10 h-10 bg-pink-100 rounded-xl flex items-center justify-center mr-3">
                                <svg class="w-6 h-6 text-pink-600" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                </svg>
                            </div>
                            <span class="text-xl font-bold text-gray-900">SmartSpeak</span>
                        </div>

                        <div class="mb-8">
                            <h1 class="text-3xl font-bold text-gray-900 mb-2">Holla, Welcome Back</h1>
                            <p class="text-gray-600">Hey, welcome back to your special place</p>
                        </div>

                        <!-- Login Form -->
                        <div id="loginForm" class="space-y-6">
                            @if ($errors->any())
                                <div class="p-4 bg-red-50 border border-red-200 rounded-xl">
                                    <div class="flex items-center">
                                        <svg class="w-5 h-5 text-red-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd"
                                                d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z"
                                                clip-rule="evenodd"></path>
                                        </svg>
                                        <span class="text-red-700 text-sm">{{ $errors->first() }}</span>
                                    </div>
                                </div>
                            @endif

                            <form action="{{ route('login') }}" method="POST" class="space-y-5">
                                @csrf
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                                    <input type="email" name="email" value="{{ old('email') }}" required
                                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-pink-500 focus:border-pink-500 bg-white"
                                        placeholder="azizthenextfebri13@gmail.com">
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Password</label>
                                    <input type="password" name="password" required
                                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-pink-500 focus:border-pink-500 bg-white"
                                        placeholder="........">
                                </div>

                                <div class="flex items-center justify-between">
                                    <label class="flex items-center">
                                        <input type="checkbox" name="remember"
                                            class="w-4 h-4 text-pink-600 border-gray-300 rounded focus:ring-pink-500">
                                        <span class="ml-2 text-sm text-gray-600">Remember me</span>
                                    </label>
                                    <a href="#"
                                        class="text-sm text-pink-600 hover:text-pink-500 font-medium">Forgot
                                        Password?</a>
                                </div>

                                <button type="submit"
                                    class="w-full bg-pink-600 text-white py-3 px-6 rounded-lg font-medium hover:bg-pink-700 transition-colors duration-200">
                                    Sign In
                                </button>
                            </form>

                            <div class="text-center mt-6">
                                <p class="text-gray-600">Don't have an account?
                                    <button type="button" onclick="switchTab('register')"
                                        class="text-pink-600 hover:text-pink-500 font-medium">Sign Up</button>
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Right Side - Illustration -->
                    <div class="hidden sm:block bg-gradient-to-br from-pink-400 to-purple-600 relative overflow-hidden">
                        <div class="absolute inset-0 bg-black opacity-10"></div>
                        <div class="relative z-10 flex items-center justify-center h-full p-8">
                            <img src="/images/login.png" alt="Login Illustration" class="max-w-md w-full h-auto">
                        </div>
                    </div>
                </div>

                <!-- Register Form (Hidden by default) -->
                <div id="registerForm" class="hidden bg-white rounded-3xl shadow-2xl overflow-hidden w-full max-w-5xl">
                    <div class="grid grid-cols-1 sm:grid-cols-2">
                        <!-- Left Side - Illustration for Register -->
                        <div
                            class="hidden sm:block bg-gradient-to-br from-pink-400 to-purple-600 relative overflow-hidden">
                            <div class="absolute inset-0 bg-black opacity-10"></div>
                            <div class="relative z-10 flex items-center justify-center h-full p-8">
                                <img src="/images/login.png" alt="Register Illustration" class="max-w-md w-full h-auto">
                            </div>
                        </div>

                        <!-- Right Side - Register Form -->
                        <div class="p-8 lg:p-12">
                            <!-- Logo and Header -->
                            <div class="flex items-center mb-6">
                                <div class="w-10 h-10 bg-pink-100 rounded-xl flex items-center justify-center mr-3">
                                    <svg class="w-6 h-6 text-pink-600" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z">
                                        </path>
                                    </svg>
                                </div>
                                <span class="text-xl font-bold text-gray-900">SmartSpeak</span>
                            </div>

                            <div class="mb-8">
                                <h1 class="text-3xl font-bold text-gray-900 mb-2">Create New Account</h1>
                                <p class="text-gray-600">Join SmartSpeak to start your journey</p>
                            </div>
                            @if ($errors->any())
                                <div class="p-4 bg-red-50 border border-red-200 rounded-xl">
                                    <div class="flex items-center">
                                        <svg class="w-5 h-5 text-red-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd"
                                                d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z"
                                                clip-rule="evenodd"></path>
                                        </svg>
                                        <span class="text-red-700 text-sm">{{ $errors->first() }}</span>
                                    </div>
                                </div>
                            @endif

                            <form action="{{ route('register') }}" method="POST" class="space-y-5">
                                @csrf
                                <div class="grid grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">First Name</label>
                                        <input type="text" name="first_name" value="{{ old('first_name') }}"
                                            required
                                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-pink-500 focus:border-pink-500 bg-white"
                                            placeholder="First name">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Last Name</label>
                                        <input type="text" name="last_name" value="{{ old('last_name') }}"
                                            required
                                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-pink-500 focus:border-pink-500 bg-white"
                                            placeholder="Last name">
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                                    <input type="email" name="email" value="{{ old('email') }}" required
                                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-pink-500 focus:border-pink-500 bg-white"
                                        placeholder="yourname@gmail.com">
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Password</label>
                                    <input type="password" name="password" required
                                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-pink-500 focus:border-pink-500 bg-white"
                                        placeholder="Create a strong password">
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Confirm
                                        Password</label>
                                    <input type="password" name="password_confirmation" required
                                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-pink-500 focus:border-pink-500 bg-white"
                                        placeholder="Confirm your password">
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Account Type</label>
                                    <select name="user_type"
                                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-pink-500 focus:border-pink-500 bg-white">
                                        <option value="student" {{ old('user_type') == 'student' ? 'selected' : '' }}>
                                            Student</option>
                                        <option value="teacher" {{ old('user_type') == 'teacher' ? 'selected' : '' }}>
                                            Teacher</option>
                                    </select>
                                </div>

                                <div class="flex items-start">
                                    <input type="checkbox" name="terms" required
                                        class="w-4 h-4 text-pink-600 border-gray-300 rounded focus:ring-pink-500 mt-1">
                                    <label class="ml-2 text-sm text-gray-600">
                                        I agree to the <a href="#"
                                            class="text-pink-600 hover:text-pink-500 font-medium">Terms &
                                            Conditions</a>
                                        and
                                        <a href="#"
                                            class="text-pink-600 hover:text-pink-500 font-medium">Privacy Policy</a>
                                    </label>
                                </div>

                                <button type="submit"
                                    class="w-full bg-pink-600 text-white py-3 px-6 rounded-lg font-medium hover:bg-pink-700 transition-colors duration-200">
                                    Sign Up
                                </button>
                            </form>

                            <div class="text-center mt-6">
                                <p class="text-gray-600">Already have an account?
                                    <button type="button" onclick="switchTab('login')"
                                        class="text-pink-600 hover:text-pink-500 font-medium">Sign In</button>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <script>
                function switchTab(tab) {
                    const loginSection = document.getElementById('loginSection');
                    const registerForm = document.getElementById('registerForm');

                    if (tab === 'login') {
                        // Show login form
                        registerForm.classList.add('hidden');
                        loginSection.classList.remove('hidden');
                    } else {
                        // Show register form
                        loginSection.classList.add('hidden');
                        registerForm.classList.remove('hidden');
                    }
                }

                // Initialize
                document.addEventListener('DOMContentLoaded', function() {
                    // Keep initial state from markup (login visible, register hidden)
                    // Open register tab automatically when visiting /register
                    const shouldOpenRegister = {{ isset($openRegister) && $openRegister ? 'true' : 'false' }};
                    if (shouldOpenRegister) {
                        switchTab('register');
                    }
                });
            </script>
</body>

</html>
