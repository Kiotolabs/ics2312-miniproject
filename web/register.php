<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Registration</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 640px;
            margin: 2rem auto;
            padding: 0 1rem;
            line-height: 1.6;
            color: #222;
        }
        h1 {
            margin-bottom: 0.5rem;
        }
        form {
            display: grid;
            gap: 1rem;
            padding: 1.25rem;
            border: 1px solid #ddd;
            border-radius: 10px;
            background: #fefefe;
        }
        label {
            display: block;
            font-weight: 700;
            margin-bottom: 0.35rem;
        }
        input {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid #bbb;
            border-radius: 6px;
            box-sizing: border-box;
        }
        input:focus {
            outline: none;
            border-color: #007acc;
            box-shadow: 0 0 0 3px rgba(0, 122, 204, 0.12);
        }
        .hint {
            margin: 0.25rem 0 0;
            color: #555;
            font-size: 0.95rem;
        }
        button {
            width: max-content;
            padding: 0.8rem 1.2rem;
            color: #fff;
            background: #007acc;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 1rem;
        }
        button:hover {
            background: #005fa3;
        }
        .description {
            margin-bottom: 1rem;
            color: #444;
        }
    </style>
</head>
<body>
    <h1>Student Registration</h1>
    <p class="description">Please fill in the form below to register a student. The submission is processed securely by <code>process.php</code>.</p>

    <form action="process.php" method="post" novalidate>
        <div>
            <label for="name">Name</label>
            <input type="text" id="name" name="name" required aria-required="true" placeholder="Grace Wanjiku">
            <p class="hint">Allowed characters: letters, spaces, apostrophes, and hyphens.</p>
        </div>

        <div>
            <label for="email">Email</label>
            <input type="email" id="email" name="email" required aria-required="true" placeholder="grace@example.com">
            <p class="hint">Enter a valid student email address.</p>
        </div>

        <div>
            <label for="age">Age</label>
            <input type="number" id="age" name="age" required aria-required="true" min="18" max="100" placeholder="21">
            <p class="hint">Enter an age between 18 and 100.</p>
        </div>

        <button type="submit">Submit Registration</button>
    </form>
</body>
</html>
