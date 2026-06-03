<?php
// Start session to store form data between submissions
session_start();

// Clear any existing session data for fresh form
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    unset($_SESSION['form_errors']);
    unset($_SESSION['form_data']);
    unset($_SESSION['form_success']);
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Registration | ICS/ECE 2312</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #1B4F8A 0%, #2E8B57 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .container {
            max-width: 500px;
            width: 100%;
        }

        .card {
            background: white;
            border-radius: 22px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
            overflow: hidden;
        }

        .card-header {
            background: linear-gradient(135deg, #1B4F8A, #2E8B57);
            color: white;
            padding: 30px;
            text-align: center;
        }

        .card-header h1 {
            font-size: 1.8rem;
            margin-bottom: 8px;
        }

        .card-header p {
            opacity: 0.9;
            font-size: 0.95rem;
        }

        .card-body {
            padding: 30px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #163047;
        }

        input {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #d6dce5;
            border-radius: 10px;
            font-size: 1rem;
            transition: all 0.3s ease;
        }

        input:focus {
            outline: none;
            border-color: #2E8B57;
            box-shadow: 0 0 0 3px rgba(46, 139, 87, 0.1);
        }

        input.error {
            border-color: #8f1d1d;
        }

        .error-message {
            color: #8f1d1d;
            font-size: 0.85rem;
            margin-top: 5px;
            display: block;
        }

        .success-message {
            background: #e9f8ef;
            color: #2E8B57;
            padding: 12px 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            border-left: 4px solid #2E8B57;
        }

        button {
            width: 100%;
            padding: 12px;
            background: linear-gradient(135deg, #1B4F8A, #2E8B57);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(27, 79, 138, 0.3);
        }

        .footer {
            text-align: center;
            padding: 20px 30px;
            background: #f6f8fb;
            color: #4a6072;
            font-size: 0.85rem;
            border-top: 1px solid #d6dce5;
        }

        .field-icon {
            display: inline-block;
            margin-right: 5px;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="card">
            <div class="card-header">
                <h1> Student Registration</h1>
                <p>ICS/ECE 2312 Structured Programming</p>
            </div>

            <div class="card-body">
                <?php if (isset($_SESSION['form_success']) && $_SESSION['form_success'] === true): ?>
                    <div class="success-message">
                        Registration successful! Redirecting to confirmation...
                    </div>
                    <script>
                        setTimeout(function() {
                            window.location.href = 'process.php';
                        }, 1500);
                    </script>
                <?php endif; ?>

                <form method="POST" action="process.php">
                    <div class="form-group">
                        <label>
                            <span class="field-icon">👤</span> Full Name
                        </label>
                        <input
                            type="text"
                            name="name"
                            id="name"
                            value="<?php echo htmlspecialchars($_SESSION['form_data']['name'] ?? ''); ?>"
                            class="<?php echo isset($_SESSION['form_errors']['name']) ? 'error' : ''; ?>"
                            placeholder="Enter your full name">
                        <?php if (isset($_SESSION['form_errors']['name'])): ?>
                            <span class="error-message">⚠️⚠️⚠️ <?php echo htmlspecialchars($_SESSION['form_errors']['name']); ?></span>
                        <?php endif; ?>
                    </div>

                    <div class="form-group">
                        <label>
                            <span class="field-icon">📧</span> Email Address
                        </label>
                        <input
                            type="email"
                            name="email"
                            id="email"
                            value="<?php echo htmlspecialchars($_SESSION['form_data']['email'] ?? ''); ?>"
                            class="<?php echo isset($_SESSION['form_errors']['email']) ? 'error' : ''; ?>"
                            placeholder="you@example.com">
                        <?php if (isset($_SESSION['form_errors']['email'])): ?>
                            <span class="error-message">⚠️ <?php echo htmlspecialchars($_SESSION['form_errors']['email']); ?></span>
                        <?php endif; ?>
                    </div>

                    <div class="form-group">
                        <label>
                            <span class="field-icon"></span> Age
                        </label>
                        <input
                            type="number"
                            name="age"
                            id="age"
                            value="<?php echo htmlspecialchars($_SESSION['form_data']['age'] ?? ''); ?>"
                            class="<?php echo isset($_SESSION['form_errors']['age']) ? 'error' : ''; ?>"
                            placeholder="18-100"
                            min="18"
                            max="100">
                        <?php if (isset($_SESSION['form_errors']['age'])): ?>
                            <span class="error-message">⚠️ <?php echo htmlspecialchars($_SESSION['form_errors']['age']); ?></span>
                        <?php endif; ?>
                    </div>

                    <button type="submit">
                        Register Now
                    </button>
                </form>
            </div>

            <div class="footer">
                <p>JKUAT | ECE Year 3 Semester 2 | Lecturer: Maxwell Ouma</p>
            </div>
        </div>
    </div>
</body>

</html>