<?= $this->extend('layout') ?>

<?= $this->section('content') ?>

<div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-blue-50 via-blue-100 to-blue-50 px-4">
    <div class="w-full max-w-md">
        <!-- Register Card -->
        <div class="bg-white rounded-lg shadow-lg p-8 border-t-4 border-blue-600">
            <h2 class="text-2xl font-bold text-gray-800 mb-6 text-center">Create Account</h2>

            <form method="POST" action="/do-register" class="space-y-5">
                <!-- Full Name Input -->
                <div>
                    <label for="name" class="block text-sm font-semibold text-gray-700 mb-2">Full Name</label>
                    <input type="text" id="name" name="name" class="input-field" required placeholder="John Doe">
                </div>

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

                <!-- Confirm Password Input -->
                <div>
                    <label for="password_confirm" class="block text-sm font-semibold text-gray-700 mb-2">Confirm Password</label>
                    <input type="password" id="password_confirm" name="password_confirm" class="input-field" required placeholder="••••••••">
                </div>

                <!-- Register Button -->
                <button type="submit" class="btn-primary w-full mt-8">Create Account</button>
            </form>

            <!-- Login Link -->
            <div class="mt-6 pt-6 border-t border-gray-200 text-center">
                <p class="text-gray-600">Already have an account? <a href="/" class="text-blue-600 font-semibold hover:underline">Sign in</a></p>
            </div>
        </div>
   </div>
</div>

<?= $this->endSection() ?>
