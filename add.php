<?php 
include 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Report Item | Lost & Found</title>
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
    <div class="form-card" style="max-width: 600px;">
        <h3 class="form-title" style="font-size: 1.8rem; margin-bottom: 1.5rem;">Report an Item</h3>

        <form method="POST" enctype="multipart/form-data">

            <div class="input-group">
                <input type="text" name="title" placeholder="What is the item? (e.g. Blue Umbrella)" required>
            </div>

            <div class="input-group">
                <textarea name="desc" placeholder="Provide a detailed description of the item..."></textarea>
            </div>

            <div class="input-group" style="display: flex; gap: 1rem;">
                <div style="flex: 1;">
                    <select name="category" required>
                        <option value="" disabled selected>Category (Lost/Found)</option>
                        <option value="lost">Lost Item</option>
                        <option value="found">Found Item</option>
                    </select>
                </div>
            </div>

            <div class="input-group">
                <input type="text" name="location" placeholder="Where was it lost or found?">
                <div class="input-icon"><i data-lucide="map-pin" style="width: 18px; height: 18px;"></i></div>
            </div>

            <div class="input-group">
                <input type="datetime-local" name="item_date" required>
                <div class="input-icon"><i data-lucide="calendar" style="width: 18px; height: 18px;"></i></div>
            </div>

            <div class="input-group">
                <input type="text" name="contact" placeholder="Contact Information (Optional)">
                <div class="input-icon"><i data-lucide="phone" style="width: 18px; height: 18px;"></i></div>
            </div>

            <div class="input-group">
                <label style="display: block; text-align: left; font-size: 0.85rem; color: var(--text-muted); margin-bottom: 6px; font-weight: 600;">Upload an Image</label>
                <input type="file" name="image" style="padding: 0.8rem 1rem; cursor: pointer;">
            </div>

            <button class="btn-submit">Submit Report</button>
        </form>

        <?php
        if ($_SERVER['REQUEST_METHOD'] == "POST") {

            $title = mysqli_real_escape_string($conn, $_POST['title']);
            $desc = mysqli_real_escape_string($conn, $_POST['desc']);
            $cat = mysqli_real_escape_string($conn, $_POST['category']);
            $loc = mysqli_real_escape_string($conn, $_POST['location']);
            $item_date = mysqli_real_escape_string($conn, $_POST['item_date']);
            $contact = mysqli_real_escape_string($conn, $_POST['contact']);

            $img = $_FILES['image']['name'];
            if($img) {
                move_uploaded_file($_FILES['image']['tmp_name'], "uploads/".$img);
            }

            $user_id = $_SESSION['user_id'];

            $sql = "INSERT INTO items (title, description, category, location, item_date, contact, image, status, user_id)
                    VALUES ('$title','$desc','$cat','$loc','$item_date','$contact','$img','Open','$user_id')";

            if(mysqli_query($conn, $sql)) {
                echo "<div style='margin-top: 1rem; color: #15803d; background: #dcfce7; padding: 0.8rem; border-radius: 8px; font-size:0.9rem; font-weight: 500;'>Item reported successfully! Redirecting...</div>";
                echo "<script>setTimeout(() => { window.location.href='index.php'; }, 1500);</script>";
            } else {
                echo "<div style='margin-top: 1rem; color: #dc2626; background: #fee2e2; padding: 0.8rem; border-radius: 8px; font-size:0.9rem; font-weight: 500;'>Failed to save report.</div>";
            }
        }
        ?>

    </div>
</div>

<script>
lucide.createIcons();
</script>

</body>
</html>