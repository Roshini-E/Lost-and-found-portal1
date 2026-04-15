<?php
include 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$id = $_GET['id'];

// Get item
$result = mysqli_query($conn, "SELECT * FROM items WHERE id='$id'");
$row = mysqli_fetch_assoc($result);

// Check ownership
if ($_SESSION['user_id'] != $row['user_id']) {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Item | Lost & Found</title>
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
        <h3 class="form-title" style="font-size: 1.8rem; margin-bottom: 1.5rem;">Update Item</h3>

        <form method="POST" enctype="multipart/form-data">

            <div class="input-group">
                <input type="text" name="title" value="<?php echo htmlspecialchars($row['title']); ?>" required>
            </div>

            <div class="input-group">
                <textarea name="desc"><?php echo htmlspecialchars($row['description']); ?></textarea>
            </div>

            <div class="input-group" style="display: flex; gap: 1rem;">
                <div style="flex: 1;">
                    <select name="category" required>
                        <option value="lost" <?php if($row['category']=="lost") echo "selected"; ?>>Lost Item</option>
                        <option value="found" <?php if($row['category']=="found") echo "selected"; ?>>Found Item</option>
                    </select>
                </div>
                <div style="flex: 1;">
                    <select name="status">
                        <option value="Open" <?php if($row['status']=="Open") echo "selected"; ?>>Open</option>
                        <option value="Found" <?php if($row['status']=="Found") echo "selected"; ?>>Found</option>
                        <option value="Returned" <?php if($row['status']=="Returned") echo "selected"; ?>>Returned</option>
                    </select>
                </div>
            </div>

            <div class="input-group">
                <input type="text" name="location" value="<?php echo htmlspecialchars($row['location']); ?>" placeholder="Location">
                <div class="input-icon"><i data-lucide="map-pin" style="width: 18px; height: 18px;"></i></div>
            </div>

            <div class="input-group">
                <input type="datetime-local" name="item_date" value="<?php echo htmlspecialchars($row['item_date'] ?? ''); ?>" required>
                <div class="input-icon"><i data-lucide="calendar" style="width: 18px; height: 18px;"></i></div>
            </div>

            <div class="input-group">
                <input type="text" name="contact" value="<?php echo htmlspecialchars($row['contact']); ?>" placeholder="Contact Info">
                <div class="input-icon"><i data-lucide="phone" style="width: 18px; height: 18px;"></i></div>
            </div>

            <div class="input-group">
                <label style="display: block; text-align: left; font-size: 0.85rem; color: var(--text-muted); margin-bottom: 6px; font-weight: 600;">Update Image (Optional)</label>
                <input type="file" name="image" style="padding: 0.8rem 1rem; cursor: pointer;">
            </div>

            <button class="btn-submit">Save Changes</button>
        </form>

        <?php
        if ($_SERVER['REQUEST_METHOD'] == "POST") {

            $title = mysqli_real_escape_string($conn, $_POST['title']);
            $desc = mysqli_real_escape_string($conn, $_POST['desc']);
            $cat = mysqli_real_escape_string($conn, $_POST['category']);
            $loc = mysqli_real_escape_string($conn, $_POST['location']);
            $item_date = mysqli_real_escape_string($conn, $_POST['item_date']);
            $contact = mysqli_real_escape_string($conn, $_POST['contact']);
            $status = mysqli_real_escape_string($conn, $_POST['status']);

            $img = $_FILES['image']['name'];

            if ($img != "") {
                move_uploaded_file($_FILES['image']['tmp_name'], "uploads/".$img);
                $imgQuery = ", image='$img'";
            } else {
                $imgQuery = "";
            }

            $sql = "UPDATE items SET 
                    title='$title',
                    description='$desc',
                    category='$cat',
                    location='$loc',
                    item_date='$item_date',
                    contact='$contact',
                    status='$status'
                    $imgQuery
                    WHERE id='$id'";

            if(mysqli_query($conn, $sql)) {
                echo "<div style='margin-top: 1rem; color: #15803d; background: #dcfce7; padding: 0.8rem; border-radius: 8px; font-size:0.9rem; font-weight: 500;'>Updated Successfully! Redirecting...</div>";
                echo "<script>setTimeout(() => { window.location.href='index.php'; }, 1500);</script>";
            } else {
                echo "<div style='margin-top: 1rem; color: #dc2626; background: #fee2e2; padding: 0.8rem; border-radius: 8px; font-size:0.9rem; font-weight: 500;'>Failed to update.</div>";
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