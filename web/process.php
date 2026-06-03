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
$data = [
    'name' => $_POST['name'] ?? '',
    'email' => $_POST['email'] ?? '',
    'age' => $_POST['age'] ?? '',
];
$errors = [];
$submitted = $_SERVER['REQUEST_METHOD'] === 'POST';
$success = false;

if ($submitted) {
    $errors = $validator->validateAll($data);
    $success = empty($errors);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Processing Stub</title>
</head>
<body>
    <h1>Form Processing</h1>

    <?php if (!$submitted): ?>
        <p>No form data has been submitted yet. Go back to <a href="register.php">register.php</a>.</p>
    <?php elseif ($success): ?>
        <h2>Registration Successful</h2>
        <p>Your submission has been accepted. Here is the confirmed student information:</p>

        <ul>
            <li><strong>Name:</strong> <?php echo htmlspecialchars($data['name'], ENT_QUOTES, 'UTF-8'); ?></li>
            <li><strong>Email:</strong> <?php echo htmlspecialchars($data['email'], ENT_QUOTES, 'UTF-8'); ?></li>
            <li><strong>Age:</strong> <?php echo htmlspecialchars($data['age'], ENT_QUOTES, 'UTF-8'); ?></li>
        </ul>

        <p><a href="register.php">Register another student</a></p>
    <?php else: ?>
        <h2>There were validation errors</h2>
        <p>Please fix the highlighted fields and resubmit the form.</p>

        <form action="process.php" method="post">
            <div>
                <label for="name">Name</label>
                <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($data['name'], ENT_QUOTES, 'UTF-8'); ?>">
                <?php if (isset($errors['name'])): ?>
                    <p><?php echo htmlspecialchars($errors['name'], ENT_QUOTES, 'UTF-8'); ?></p>
                <?php endif; ?>
            </div>

            <div>
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($data['email'], ENT_QUOTES, 'UTF-8'); ?>">
                <?php if (isset($errors['email'])): ?>
                    <p><?php echo htmlspecialchars($errors['email'], ENT_QUOTES, 'UTF-8'); ?></p>
                <?php endif; ?>
            </div>

            <div>
                <label for="age">Age</label>
                <input type="number" id="age" name="age" value="<?php echo htmlspecialchars($data['age'], ENT_QUOTES, 'UTF-8'); ?>">
                <?php if (isset($errors['age'])): ?>
                    <p><?php echo htmlspecialchars($errors['age'], ENT_QUOTES, 'UTF-8'); ?></p>
                <?php endif; ?>
            </div>

            <button type="submit">Submit</button>
        </form>
    <?php endif; ?>
</body>
</html>
