<?php

declare(strict_types=1);

/**
 * Students must build a registration form on this page.
 *
 * Required behavior:
 * 1. Display an HTML form that collects at least name, email, and age.
 * 2. Use the POST method and submit to process.php.
 * 3. Preserve submitted values where appropriate after validation errors.
 * 4. Show user-friendly validation feedback near the relevant fields.
 * 5. Keep presentation markup in this file and business validation logic in src/FormValidator.php.
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$old = [
    'name' => $_SESSION['old']['name'] ?? '',
    'email' => $_SESSION['old']['email'] ?? '',
    'age' => $_SESSION['old']['age'] ?? '',
];

$errors = $_SESSION['errors'] ?? [];

unset($_SESSION['old'], $_SESSION['errors']);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Registration Stub</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="bg-gray-100 text-gray-800 min-h-screen flex flex-col items-center justify-center p-4">
    <div class="bg-white p-8 rounded-lg shadow-md w-full max-w-md">
        <h1 class="text-2xl font-bold text-center text-gray-900 mb-2">Student Registration</h1>
        <p class="text-sm text-gray-500 text-center mb-6">This page is a stub. Students should complete the form and connect it to <code>process.php</code>.</p>

        <form action="process.php" method="post" novalidate class="space-y-5">
            <div>
                <label for="name" class="block text-sm font-semibold text-gray-700 mb-1">Name</label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    class="w-full px-3 py-2 border rounded-md text-base transition focus:outline-hidden focus:ring-2 <?= isset($errors['name']) ? 'border-red-500 bg-red-50 focus:ring-red-200' : 'border-gray-300 focus:border-blue-500 focus:ring-blue-200' ?>"
                    value="<?= htmlspecialchars((string)$old['name'], ENT_QUOTES, 'UTF-8') ?>"
                    placeholder="Enter full name">
                <?php if (isset($errors['name'])): ?>
                    <p class="text-red-600 text-xs font-medium mt-1.5"><?= htmlspecialchars($errors['name'], ENT_QUOTES, 'UTF-8') ?></p>
                <?php endif; ?>
            </div>

            <div>
                <label for="email" class="block text-sm font-semibold text-gray-700 mb-1">Email</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    class="w-full px-3 py-2 border rounded-md text-base transition focus:outline-hidden focus:ring-2 <?= isset($errors['email']) ? 'border-red-500 bg-red-50 focus:ring-red-200' : 'border-gray-300 focus:border-blue-500 focus:ring-blue-200' ?>"
                    value="<?= htmlspecialchars((string)$old['email'], ENT_QUOTES, 'UTF-8') ?>"
                    placeholder="student@example.com">
                <?php if (isset($errors['email'])): ?>
                    <p class="text-red-600 text-xs font-medium mt-1.5"><?= htmlspecialchars($errors['email'], ENT_QUOTES, 'UTF-8') ?></p>
                <?php endif; ?>
            </div>

            <div>
                <label for="age" class="block text-sm font-semibold text-gray-700 mb-1">Age</label>
                <input
                    type="number"
                    id="age"
                    name="age"
                    class="w-full px-3 py-2 border rounded-md text-base transition focus:outline-hidden focus:ring-2 <?= isset($errors['age']) ? 'border-red-500 bg-red-50 focus:ring-red-200' : 'border-gray-300 focus:border-blue-500 focus:ring-blue-200' ?>"
                    value="<?= htmlspecialchars((string)$old['age'], ENT_QUOTES, 'UTF-8') ?>"
                    placeholder="18">
                <?php if (isset($errors['age'])): ?>
                    <p class="text-red-600 text-xs font-medium mt-1.5"><?= htmlspecialchars($errors['age'], ENT_QUOTES, 'UTF-8') ?></p>
                <?php endif; ?>
            </div>

            <button
                type="submit"
                class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded-md transition duration-150 ease-in-out cursor-pointer mt-2">
                Submit
            </button>
        </form>
    </div>
</body>

</html>