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
    // Call $validator->validateAll($data) and branch on the returned errors.
    $errors = $validator->validateAll($data);
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Processing</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            margin: 20px;
            color: #333;
        }

        .error-box {
            background-color: #f8d7da;
            color: #721c24;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            border: 1px solid #f5c6cb;
        }

        .success-box {
            background-color: #d4edda;
            color: #155724;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            border: 1px solid #c3e6cb;
        }

        .error-list {
            margin: 5px 0 0 20px;
        }

        .summary-table {
            width: 100%;
            max-width: 500px;
            border-collapse: collapse;
            margin-top: 15px;
        }

        .summary-table th,
        .summary-table td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }

        .summary-table th {
            background-color: #f2f2f2;
        }

        .btn {
            display: inline-block;
            background: #007BFF;
            color: #fff;
            padding: 10px 15px;
            text-decoration: none;
            border-radius: 5px;
            margin-top: 15px;
        }

        .btn:hover {
            background: #0056b3;
        }
    </style>
</head>

<body>
    <h1>Form Processing</h1>

    <?php if (!$submitted): ?>
        <div class="error-box">
            <p><strong>Error:</strong> No form data has been submitted yet.</p>
            <p>Please go back and fill out the registration form first: <a href="register.php">register.php</a>.</p>
        </div>

    <?php elseif (!empty($errors)): ?>
        <div class="error-box">
            <h3>Validation Failed</h3>
            <p>Please correct the following errors before proceeding:</p>
            <ul class="error-list">
                <?php foreach ($errors as $field => $message): ?>
                    <li><strong><?php echo htmlspecialchars(ucfirst($field), ENT_QUOTES, 'UTF-8'); ?>:</strong> <?php echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?></li>
                <?php endforeach; ?>
            </ul>
        </div>

        <h3>Your Submitted Details:</h3>
        <p>Review your inputs below and go back to correct them.</p>
        <table class="summary-table">
            <tr>
                <th>Name</th>
                <td><?php echo htmlspecialchars($data['name'] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
            </tr>
            <tr>
                <th>Email</th>
                <td><?php echo htmlspecialchars($data['email'] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
            </tr>
            <tr>
                <th>Age</th>
                <td><?php echo htmlspecialchars((string)($data['age'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></td>
            </tr>
        </table>

        <a href="javascript:history.back()" class="btn">← Go Back to Register</a>

    <?php else: ?>
        <div class="success-box">
            <h3>✔ Registration Successful!</h3>
            <p>The student record has been thoroughly validated and accepted by the server.</p>
        </div>

        <h3>Confirmation Summary</h3>
        <table class="summary-table">
            <tr>
                <th>Student Name</th>
                <td><?php echo htmlspecialchars(trim($data['name']), ENT_QUOTES, 'UTF-8'); ?></td>
            </tr>
            <tr>
                <th>Email Address</th>
                <td><?php echo htmlspecialchars(trim($data['email']), ENT_QUOTES, 'UTF-8'); ?></td>
            </tr>
            <tr>
                <th>Age</th>
                <td><?php echo htmlspecialchars((string)$data['age'], ENT_QUOTES, 'UTF-8'); ?> Years Old</td>
            </tr>
        </table>

        <p><a href="register.php" class="btn">Register Another Student</a></p>
    <?php endif; ?>
</body>

</html>