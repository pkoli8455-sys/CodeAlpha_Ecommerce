<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'config.php';

$message = "";

if(isset($_POST['login'])) {

    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = $conn->query($sql);

    if($result && $result->num_rows > 0) {

        $row = $result->fetch_assoc();

        if($password == $row['password']) {

            $_SESSION['user_id'] = $row['id'];   // ✅ FIX
            $_SESSION['user_email'] = $row['email'];

            header("Location: index.php");
            exit();

        } else {
            $message = "Wrong Password!";
        }

    } else {
        $message = "User not found!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container d-flex justify-content-center align-items-center vh-100">
    
    <div class="card p-4 shadow" style="width: 400px;">
        
        <h3 class="text-center mb-3">Login</h3>

        <!-- ✅ MESSAGE FIX -->
        <?php if(!empty($message)) { ?>
            <div class="alert alert-danger"><?php echo $message; ?></div>
        <?php } ?>

        <form method="POST">

            <div class="mb-3">
                <label>Email</label>
                <input type="email" name="email" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>

            <button name="login" class="btn btn-success w-100">Login</button>

            <p class="text-center mt-3">
                Don't have an account? <a href="register.php">Register</a>
            </p>

        </form>
    </div>

</div>

</body>
</html>