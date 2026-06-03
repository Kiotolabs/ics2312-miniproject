<?php
session_start();

// Include the FormValidator class
require_once __DIR__ . '/../src/FormValidator.php';

// Clear previous session data
unset($_SESSION['form_errors']);
unset($_SESSION['form_data']);
unset($_SESSION['form_success']);

// Check if form was submitted
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: register.php');
    exit;
}

// Get form data
$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$age = isset($_POST['age']) ? (int)$_POST['age'] : 0;

// Store for repopulating form
$_SESSION['form_data'] = [
    'name' => $name,
    'email' => $email,
    'age' => $age
];

// Validate using FormValidator
$validator = new FormValidator();
$errors = $validator->validateAll([
    'name' => $name,
    'email' => $email,
    'age' => $age
]);

// If there are errors, redirect back to form
if (!empty($errors)) {
    $_SESSION['form_errors'] = $errors;
    header('Location: register.php');
    exit;
}

// Store validated data in session for display
$_SESSION['validated_data'] = [
    'name' => $name,
    'email' => $email,
    'age' => $age
];
$_SESSION['form_success'] = true;

// Redirect back to form (which will redirect to confirmation)
header('Location: register.php');
exit;
