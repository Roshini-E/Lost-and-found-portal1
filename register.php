<?php include 'config.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register | Lost & Found</title>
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
        <h3 class="form-title">Create Account</h3>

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

            <button class="btn-submit">Register</button>
        </form>

        <p class="form-links">
            Already have an account? <a href="login.php">Sign In</a>
        </p>

        <?php
        if ($_POST) {
            $u = $_POST['username'];
            $p = $_POST['password'];

            if(mysqli_query($conn, "INSERT INTO users (username, password) VALUES ('$u','$p')")) {
                echo "<div style='margin-top: 1rem; color: #15803d; background: #dcfce7; padding: 0.8rem; border-radius: 8px; font-size:0.9rem; font-weight: 500;'>Registered successfully! You can now sign in.</div>";
            } else {
                echo "<div style='margin-top: 1rem; color: #dc2626; background: #fee2e2; padding: 0.8rem; border-radius: 8px; font-size:0.9rem; font-weight: 500;'>Failed to register.</div>";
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