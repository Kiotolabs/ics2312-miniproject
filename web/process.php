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
    // 1. Call the validator on the submitted POST data
    $errors = $validator->validateAll($data);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Processing Result</title>
</head>
<body>
    <?php if (!$submitted): ?>
        <h1>Form Processing</h1>
        <p>No form data has been submitted yet. Go back to <a href="register.php">register.php</a>.</p>
        
    <?php elseif (!empty($errors)): ?>
        <h1>Registration Errors</h1>
        <p>There were issues with your submission. Please fix the following errors:</p>
        <ul>
            <?php foreach ($errors as $field => $error): ?>
                <li>
                    <strong><?php echo htmlspecialchars(ucfirst($field), ENT_QUOTES, 'UTF-8'); ?>:</strong> 
                    <?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?>
                </li>
            <?php endforeach; ?>
        </ul>
        <p><a href="register.php">Go back to the form</a></p>
        
    <?php else: ?>
        <h1>Registration Successful</h1>
        <p>Name: <?php echo htmlspecialchars((string) ($data['name'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></p>
        <p>Email: <?php echo htmlspecialchars((string) ($data['email'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></p>
        <p>Age: <?php echo htmlspecialchars((string) ($data['age'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></p>
    <?php endif; ?>
</body>
</html>