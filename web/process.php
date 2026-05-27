<?php

declare(strict_types=1);

/**
 * Students must implement this form-processing page.
 *
 * Required behavior:
 * 1. Accept data submitted from register.php using the POST method.
 * 2. Validate submitted fields using App\FormValidator.
 * 3. Reject invalid input and return clear feedback to the user.
 * 4. Escape all rendered output with htmlspecialchars().
 * 5. On success, display a confirmation summary without exposing raw unvalidated input.
 */

require_once dirname(__DIR__) . '/vendor/autoload.php';

use App\FormValidator;

$validator = new FormValidator();
$data = $_POST;
$errors = [];
$submitted = $_SERVER['REQUEST_METHOD'] === 'POST';

if ($submitted) {
    // TODO: Replace this placeholder handling with a full validation workflow.
    // TODO: Call $validator->validateAll($data) and branch on the returned errors.
    // TODO: Re-render user input safely when validation fails.
    // TODO: Display a clean confirmation page when validation succeeds.
    $errors = $validator->validateAll($data);

    if (!empty($errors)) {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }


        $_SESSION['old'] = [
            'name' => $data['name'] ?? '',
            'email' => $data['email'] ?? '',
            'age' => $data['age'] ?? '',
        ];
        $_SESSION['errors'] = $errors;


        header('Location: register.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Processing Stub</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="bg-gray-100 text-gray-800 min-h-screen flex flex-col items-center justify-center p-4">
    <div class="bg-white p-8 rounded-lg shadow-md w-full max-w-md">
        <h1 class="text-2xl font-bold text-center text-gray-900 mb-4">Form Processing</h1>

        <?php if (!$submitted): ?>
            <div class="text-center">
                <p class="text-gray-600 mb-4">No form data has been submitted yet.</p>
                <a href="register.php" class="inline-block bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded-md transition duration-150 ease-in-out">
                    Go back to register.php
                </a>
            </div>
        <?php else: ?>
            <div class="bg-green-50 border border-green-200 text-green-800 p-4 rounded-md mb-6 text-center font-medium">
                🎉 Registration Successful!
            </div>

            <p class="text-sm text-gray-500 mb-4 text-center">Below is the verified record summary stored in the registration pipeline:</p>

            <div class="border-t border-gray-200 pt-4 space-y-3">
                <div>
                    <span class="block text-xs font-semibold uppercase tracking-wider text-gray-400">Student Name</span>
                    <span class="text-base font-medium text-gray-900"><?= htmlspecialchars((string)($data['name'] ?? ''), ENT_QUOTES, 'UTF-8') ?></span>
                </div>
                <div>
                    <span class="block text-xs font-semibold uppercase tracking-wider text-gray-400">Email Address</span>
                    <span class="text-base font-medium text-gray-900"><?= htmlspecialchars((string)($data['email'] ?? ''), ENT_QUOTES, 'UTF-8') ?></span>
                </div>
                <div>
                    <span class="block text-xs font-semibold uppercase tracking-wider text-gray-400">Validated Age</span>
                    <span class="text-base font-medium text-gray-900"><?= htmlspecialchars((string)($data['age'] ?? ''), ENT_QUOTES, 'UTF-8') ?> Years Old</span>
                </div>
            </div>

            <div class="mt-6 border-t border-gray-200 pt-4 text-center">
                <a href="register.php" class="text-sm text-blue-600 hover:text-blue-800 font-medium transition">
                    ← Register Another Student
                </a>
            </div>
        <?php endif; ?>
    </div>
</body>

</html>