<?php include 'config.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login | Lost & Found</title>
    <link rel="stylesheet" href="style.css">
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body>

<div class="container" style="max-width: 800px;">
    <div class="btn-back-wrap" style="margin-top: 2rem;">
        <a href="index.php" class="btn-back"><i data-lucide="arrow-left" style="width: 18px; height: 18px;"></i> Back to Portal</a>
    </div>
</div>

<div class="form-wrapper" style="min-height: auto; padding-top: 0;">
    <div class="form-card">
        <h3 class="form-title">Welcome Back</h3>

        <form method="POST">
            <div class="input-group">
                <input type="text" name="username" placeholder="Username" required>
            </div>

            <div class="input-group">
                <input type="password" id="password" name="password" placeholder="Password" required>
                <button type="button" class="input-icon" onclick="togglePassword()" style="outline: none;">
                    <i data-lucide="eye" id="eyeIcon" style="width: 20px; height: 20px;"></i>
                </button>
            </div>

            <button class="btn-submit">Sign In</button>
        </form>

        <p class="form-links">
            New user? <a href="register.php">Create an account</a>
        </p>

        <?php
        if ($_POST) {
            $u = $_POST['username'];
            $p = $_POST['password'];

            $res = mysqli_query($conn, "SELECT * FROM users WHERE username='$u' AND password='$p'");

            if (mysqli_num_rows($res)) {
                $row = mysqli_fetch_assoc($res);
                $_SESSION['user_id'] = $row['id'];
                header("Location: index.php");
            } else {
                echo "<div style='margin-top: 1rem; color: #dc2626; background: #fee2e2; padding: 0.8rem; border-radius: 8px; font-size:0.9rem; font-weight: 500;'>Invalid username or password</div>";
            }
        }
        ?>
    </div>
</div>

<script>
lucide.createIcons();
function togglePassword() {
    var x = document.getElementById("password");
    var icon = document.getElementById("eyeIcon");
    if (x.type === "password") {
        x.type = "text";
        icon.setAttribute("data-lucide", "eye-off");
    } else {
        x.type = "password";
        icon.setAttribute("data-lucide", "eye");
    }
    lucide.createIcons();
}
</script>

</body>
</html>