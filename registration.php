<?php
$name = $email = "";
$errors = [];
$success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $password = $_POST["password"];
    $confirm_password = $_POST["confirm_password"];

    if (empty($name)) {
        $errors['name'] = "Name is required.";
    }

    if (empty($email)) {
        $errors['email'] = "Email is required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = "Invalid email format.";
    }

    if (empty($password)) {
        $errors['password'] = "Password is required.";
    } elseif (strlen($password) < 6) {
        $errors['password'] = "Password must be at least 6 characters long.";
    } elseif (!preg_match('/[!@#$%^&*]/', $password)) {
        $errors['password'] = "Password must contain at least one special character (!@#$%^&*).";
    }

    if ($confirm_password !== $password) {
        $errors['confirm'] = "Passwords do not match.";
    }

    if (empty($errors)) {

        $file = "users.json";
        $json_data = file_get_contents($file);

        if ($json_data === false) {
            $errors['file'] = "Error reading user data file.";
        } else {

            $users = json_decode($json_data, true);

            if (!is_array($users)) {
                $users = [];
            }

            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            $new_user = [
                "name" => $name,
                "email" => $email,
                "password" => $hashed_password
            ];

            $users[] = $new_user;

            $encoded_data = json_encode($users, JSON_PRETTY_PRINT);

            if (file_put_contents($file, $encoded_data) === false) {
                $errors['file'] = "Error writing to user data file.";
            } else {
                $success = "Registration successful!";
                $name = $email = "";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Registration</title>

    <style>
        body {
            font-family: Arial;
            padding: 30px;
            background: #f9f9f9;
        }

        .form-container {
            width: 350px;
            background: #ffffff;
            padding: 20px;
            margin: auto;
            border-radius: 8px;
            box-shadow: 0 0 10px #ccc;
        }

        input[type=text], input[type=email], input[type=password] {
            width: 95%;
            padding: 10px;
            margin-bottom: 10px;
            border-radius: 6px;
            border: 1px solid #ccc;
        }

        .error {
            color: red;
            font-size: 14px;
            margin-bottom: 5px;
        }

        .success {
            background: #d4edda;
            padding: 10px;
            border-radius: 5px;
            color: #155724;
            margin-bottom: 15px;
        }

        button {
            padding: 10px 20px;
            background: dodgerblue;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        button:hover {
            background: #1e6fc2;
        }
    </style>

</head>
<body>

<div class="form-container">
    <h2>User Registration</h2>

    <?php if (!empty($success)) { ?>
        <div class="success"><?php echo $success; ?></div>
    <?php } ?>

    <form method="post">

        <label>Name:</label><br>
        <input type="text" name="name" value="<?php echo $name; ?>">
        <div class="error"><?php echo $errors['name'] ?? ""; ?></div>

        <label>Email:</label><br>
        <input type="email" name="email" value="<?php echo $email; ?>">
        <div class="error"><?php echo $errors['email'] ?? ""; ?></div>

        <label>Password:</label><br>
        <input type="password" name="password">
        <div class="error"><?php echo $errors['password'] ?? ""; ?></div>

        <label>Confirm Password:</label><br>
        <input type="password" name="confirm_password">
        <div class="error"><?php echo $errors['confirm'] ?? ""; ?></div>

        <button type="submit">Register</button>

    </form>
</div>

</body>
</html>
