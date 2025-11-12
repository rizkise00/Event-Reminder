<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Event Reminder' ?></title>
    <link rel="stylesheet" href="<?= base_url('css/output.css') ?>">
</head>
<body class="bg-gray-50 flex flex-col min-h-screen">
    <!-- Navigation -->
    <?php if (session()->has('user_id')): ?>
        <nav class="bg-blue-600 text-white shadow-lg sticky top-0 z-50">
            <div class="max-w-7xl mx-auto px-4 py-4 flex justify-between items-center">
                <a href="/dashboard" class="text-2xl font-bold flex items-center gap-2 text-white no-underline">
                    📅 Event Reminder
                </a>
                <div class="flex items-center gap-6">
                    <span class="text-blue-100">Welcome, <strong><?= session()->get('user_name') ?></strong></span>
                    <form method="POST" action="/logout" style="display: inline;">
                        <button type="submit" class="bg-red-500 text-white font-semibold px-4 py-2 rounded-lg hover:bg-red-600 transition-colors">Logout</button>
                    </form>
                </div>
            </div>
        </nav>
    <?php endif; ?>

    <!-- Main Content -->
    <div class="flex-grow">
        <?php if (session()->has('success')): ?>
            <div class="max-w-7xl mx-auto mt-4 p-4 bg-green-100 text-green-800 rounded-lg border-l-4 border-green-500 shadow-md">
                ✅ <?= session('success') ?>
            </div>
        <?php endif; ?>

        <?php if (session()->has('error')): ?>
            <div class="max-w-7xl mx-auto mt-4 p-4 bg-red-100 text-red-800 rounded-lg border-l-4 border-red-500 shadow-md">
                ❌ <?= session('error') ?>
            </div>
        <?php endif; ?>

        <?= $this->renderSection('content') ?>
    </div>

    <!-- Footer -->
    <?php if (!in_array(uri_string(), ['', 'register'])): ?>
        <footer class="bg-gray-800 text-gray-400 text-center py-6 mt-12 border-t border-gray-700">
            <div class="max-w-7xl mx-auto px-4">
                <p>&copy; 2025 Event Reminder Application. All rights reserved.</p>
            </div>
        </footer>
    <?php endif; ?>

    <!-- Modal Containers - Rendered by child views -->
    <div id="modalContainer"></div>

</body>
</html>
