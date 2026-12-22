<?php

include "db.php";
session_start();




$errors = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {



    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    if (empty($email) || empty($password)) {
        $errors[] = "All fields are required.";
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email.";
    }

    if (strlen($password) < 6) {
        $errors[] = "Password must be at least 6 characters.";
    }

    if (count($errors) == 0) {
        $safeEmail = mysqli_real_escape_string($conn, $email);
        $sql = "SELECT * FROM login WHERE username = '$safeEmail'";
        $result = mysqli_query($conn, $sql);

        // Admin accounts are saved in the admin table
        $adminSql = "SELECT password FROM admin WHERE email = '$safeEmail'";
        $admin = mysqli_fetch_assoc(mysqli_query($conn, $adminSql));

        if (mysqli_num_rows($result) == 1 || $admin) {
            $user = mysqli_fetch_assoc($result);
            $isAdmin = $admin && password_verify($password, $admin["password"]);

            if ($isAdmin || ($user && password_verify($password, $user["password"]))) {
                // Save the role in the session
                session_regenerate_id(true);
                unset($_SESSION["dm_id"]);
                $_SESSION["role"] = "customer";

                $dmSql = "SELECT dm_id FROM delivery_man WHERE email = '$safeEmail'";
                $dm = mysqli_fetch_assoc(mysqli_query($conn, $dmSql));

                if ($isAdmin) {
                    $_SESSION["role"] = "admin";
                } elseif ($dm) {
                    $_SESSION["role"] = "delivery_man";
                    $_SESSION["dm_id"] = $dm["dm_id"];
                }

                // header("Location: index.html?login=success");
                echo "success";
                exit();
            } else {
                $errors[] = "Wrong password.";
            }
        } else {
            $errors[] = "No account found with this email.";
        }
    }

    // foreach ($errors as $error) {
    //     echo "<p>$error</p>";
    // }
    if (count($errors) > 0) {
    // header("Location: signin.html?error=" . urlencode($errors[0]));
    echo $errors[0];
    exit();
}
}

?>