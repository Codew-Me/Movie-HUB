<?php if (!$user): ?>
<div class="max-w-md mx-auto bg-white rounded-lg shadow-md p-6">
    <h2 class="text-2xl font-bold mb-6 text-center">Login</h2>
    
    <form method="POST" action="?action=login">
        <div class="mb-4">
            <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email</label>
            <input type="email" id="email" name="email" required
                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>
        
        <div class="mb-6">
            <label for="password" class="block text-sm font-medium text-gray-700 mb-2">Password</label>
            <input type="password" id="password" name="password" required
                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>
        
        <button type="submit" class="w-full bg-blue-600 text-white py-2 px-4 rounded-md hover:bg-blue-700 transition duration-300">
            Login
        </button>
    </form>
    
    <div class="mt-6 text-center">
        <p class="text-sm text-gray-600">Demo Credentials:</p>
        <p class="text-sm text-gray-600">Admin: admin@moviehub.com / 123</p>
        <p class="text-sm text-gray-600">User: john@example.com / password</p>
    </div>
</div>
<?php else: ?>
<div class="text-center">
    <h2 class="text-2xl font-bold mb-4">You are already logged in!</h2>
    <a href="?page=home" class="bg-blue-600 text-white px-6 py-3 rounded-lg">Go to Home</a>
</div>
<?php endif; ?>
