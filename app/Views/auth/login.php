<?= $this->extend('layout') ?>

<?= $this->section('content') ?>

<div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-blue-50 via-blue-100 to-blue-50 px-4">
    <div class="w-full max-w-md">
        <!-- Login Card -->
        <div class="bg-white rounded-lg shadow-lg p-8 border-t-4 border-blue-600">
            <h2 class="text-2xl font-bold text-gray-800 mb-6 text-center">Sign In</h2>

            <form method="POST" action="/do-login" class="space-y-5">
                <!-- Email Input -->
                <div>
                    <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">Email Address</label>
                    <input type="email" id="email" name="email" class="input-field" required placeholder="your@email.com">
                </div>

                <!-- Password Input -->
                <div>
                    <label for="password" class="block text-sm font-semibold text-gray-700 mb-2">Password</label>
                    <input type="password" id="password" name="password" class="input-field" required placeholder="••••••••">
                </div>

                <!-- Sign In Button -->
                <button type="submit" class="btn-primary w-full mt-8">Sign In</button>
            </form>

            <div class="mt-6 pt-6 border-t border-gray-200 text-center">
                <p class="text-gray-600">Don't have an account? <a href="/register" class="text-blue-600 font-semibold hover:underline">Create one</a></p>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
