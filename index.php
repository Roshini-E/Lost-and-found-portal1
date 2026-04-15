<?php 
include 'config.php';

// Pagination and Filtering logic
$limit = 6;
$page = $_GET['page'] ?? 1;
$start = ($page - 1) * $limit;

$search = $_GET['search'] ?? '';
$type = $_GET['type'] ?? '';

// Statistics
$statRes = mysqli_query($conn, "SELECT COUNT(*) as total, 
    SUM(CASE WHEN category='lost' THEN 1 ELSE 0 END) as lost,
    SUM(CASE WHEN category='found' THEN 1 ELSE 0 END) as found 
    FROM items");
$stats = mysqli_fetch_assoc($statRes);
$total_items = (int)$stats['total'];
$total_lost = (int)$stats['lost'];
$total_found = (int)$stats['found'];

$query = "SELECT * FROM items WHERE 1";
if ($search != '') {
    $query .= " AND title LIKE '%$search%'";
}
if ($type != '') {
    $query .= " AND category='$type'";
}
$query .= " ORDER BY id DESC LIMIT $start, $limit";
$result = mysqli_query($conn, $query);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lost & Found Portal</title>

    <!-- Custom CSS -->
    <link rel="stylesheet" href="style.css">
    
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body>

    <!-- Header -->
    <header class="app-header">
        <div class="logo-section">
            <div class="logo-icon">
                <i data-lucide="compass" style="color: white; width: 24px; height: 24px;"></i>
            </div>
            <div class="logo-text">
                <h1>Lost & Found Portal</h1>
                <p>Help reconnect people with their belongings</p>
            </div>
        </div>
        
        <?php if(isset($_SESSION['user_id'])) { ?>
            <div style="display: flex; gap: 10px;">
                <a href="add.php" class="btn-post">
                    <i data-lucide="plus" style="width: 18px; height: 18px;"></i> Post New Item
                </a>
                <a href="logout.php" class="btn-post" style="color: #d32f2f;">Logout</a>
            </div>
        <?php } else { ?>
            <div style="display: flex; gap: 10px;">
                <a href="login.php" class="btn-post">Login</a>
                <a href="register.php" class="btn-post">Register</a>
            </div>
        <?php } ?>
    </header>

    <div class="container">
        
        <!-- Statistics -->
        <div class="stats-row">
            <div class="stat-item">
                <h2 class="stat-total"><?php echo $total_items; ?></h2>
                <p>Total Items</p>
            </div>
            <div class="stat-item">
                <h2 class="stat-lost"><?php echo $total_lost; ?></h2>
                <p>Lost</p>
            </div>
            <div class="stat-item">
                <h2 class="stat-found"><?php echo $total_found; ?></h2>
                <p>Found</p>
            </div>
        </div>

        <!-- Search -->
        <div class="search-container">
            <form method="GET">
                <div class="search-bar">
                    <input type="text" name="search" placeholder="Search items by title, description, or location..." value="<?php echo htmlspecialchars($search); ?>">
                    <i data-lucide="search"></i>
                </div>
            </form>
            <div class="search-subtext">
                <i data-lucide="sparkles" style="width: 16px; height: 16px;"></i>
                Help your community by reporting lost or found items
            </div>
        </div>

        <!-- Filters -->
        <div class="filters">
            <a href="index.php" class="filter-btn <?php echo ($type == '') ? 'active fb-all' : ''; ?>">
                All (<?php echo $total_items; ?>)
            </a>
            <a href="index.php?type=lost" class="filter-btn <?php echo ($type == 'lost') ? 'active fb-lost' : ''; ?>">
                <span class="dot dot-lost"></span> Lost (<?php echo $total_lost; ?>)
            </a>
            <a href="index.php?type=found" class="filter-btn <?php echo ($type == 'found') ? 'active fb-found' : ''; ?>">
                <span class="dot dot-found"></span> Found (<?php echo $total_found; ?>)
            </a>
        </div>

        <!-- Cards Grid -->
        <div class="grid">
            <?php while($row = mysqli_fetch_assoc($result)) { 
                $cat = strtolower($row['category']);
                // Default to yellow pet card if not lost or found
                if($cat !== 'lost' && $cat !== 'found') { $cat = 'pet'; }
                
                $statusColor = ($row['status'] == 'Open') ? '#1bc5bd' : '#718096';
                
                // Real Date logic
                $rawDate = $row['item_date'] ?? null;
                if(!empty($rawDate)) {
                    $modalDateFormatted = date("l, F j, Y", strtotime($rawDate));
                    $modalTimeFormatted = date("h:i A", strtotime($rawDate));
                    $cardDate = date("M j, Y", strtotime($rawDate));
                } else {
                    $modalDateFormatted = "Unknown Date";
                    $modalTimeFormatted = "Unknown Time";
                    $cardDate = "Unknown Date";
                }

                $locFallback = (!empty($row['location'])) ? $row['location'] : "Unknown Location";
                
                // JSON payload for modal
                $itemData = htmlspecialchars(json_encode([
                    'title' => $row['title'],
                    'category' => $cat,
                    'status' => $row['status'],
                    'description' => $row['description'],
                    'location' => $locFallback,
                    'contact' => !empty($row['contact']) ? $row['contact'] : 'Not provided',
                    'date' => $modalDateFormatted,
                    'time' => $modalTimeFormatted,
                    'image' => $row['image'] ? "uploads/".$row['image'] : ""
                ]), ENT_QUOTES, 'UTF-8');
            ?>
            <div class="item-card card-category-<?php echo $cat; ?>" onclick="openModal(this)" data-item='<?php echo $itemData; ?>'>
                <div class="card-top">
                    <div class="card-tags">
                        <span class="tag tag-main">
                            <?php if($cat == 'lost'){ ?>
                                <i data-lucide="arrow-up" style="width:12px; height:12px;"></i> LOST
                            <?php } else { ?>
                                <i data-lucide="arrow-down" style="width:12px; height:12px;"></i> FOUND
                            <?php } ?>
                        </span>
                        <span class="tag tag-status">
                            <span class="dot" style="background: <?php echo $statusColor; ?>; width: 6px; height: 6px;"></span>
                            <?php echo $row['status']; ?>
                        </span>
                    </div>
                    <h3><?php echo htmlspecialchars($row['title']); ?></h3>
                </div>
                <div class="card-bottom">
                    <h4><?php echo htmlspecialchars($row['title']); ?></h4>
                    <p class="desc"><?php echo htmlspecialchars($row['description']); ?></p>
                    
                    <div class="meta-info">
                        <div class="meta-item">
                            <i data-lucide="map-pin" style="width:14px; height:14px;"></i>
                            <?php echo htmlspecialchars($locFallback); ?>
                        </div>
                        <div class="meta-item">
                            <i data-lucide="calendar" style="width:14px; height:14px;"></i>
                            <?php echo $cardDate; ?>
                        </div>
                    </div>

                    <?php if(isset($_SESSION['user_id']) && $_SESSION['user_id'] == $row['user_id']) { ?>
                        <div class="card-actions" onclick="event.stopPropagation()">
                            <?php if($row['status'] != 'Returned') { ?>
                                <a href="received.php?id=<?php echo $row['id']; ?>" class="btn-small btn-edit" style="background:#15803d; color:white; border-color:#15803d;" onclick="return confirm('Mark this item as Received/Returned?')">Mark Received</a>
                            <?php } ?>
                            <a href="edit.php?id=<?php echo $row['id']; ?>" class="btn-small btn-edit">Edit</a>
                            <a href="delete.php?id=<?php echo $row['id']; ?>" class="btn-small btn-del" onclick="return confirm('Delete item?')">Delete</a>
                        </div>
                    <?php } ?>
                </div>
            </div>
            <?php } ?>
        </div>

        <!-- Pagination -->
        <div class="pagination">
            <a href="?page=1" class="page-btn <?php echo ($page == 1) ? 'active' : ''; ?>">1</a>
            <a href="?page=2" class="page-btn <?php echo ($page == 2) ? 'active' : ''; ?>">2</a>
            <a href="?page=3" class="page-btn <?php echo ($page == 3) ? 'active' : ''; ?>">3</a>
        </div>

    </div>

    <!-- Modal Overlay -->
    <div class="modal-overlay" id="itemModal" onclick="closeModalOnBg(event)">
        <div class="modal-content">
            <div id="modalHeaderBg" class="modal-header-bg modal-header-found">
                <button class="modal-close" onclick="closeModal()"><i data-lucide="x"></i></button>
                <div class="card-tags" style="margin-bottom: 0;">
                    <span class="tag tag-main" id="modalTagMain" style="background: var(--badge-found);">
                        <i id="modalTagIcon" data-lucide="arrow-down" style="width:12px; height:12px;"></i> <span id="modalCatText">FOUND</span>
                    </span>
                    <span class="tag tag-status">
                        <span class="dot" style="background: #1bc5bd; width: 6px; height: 6px;"></span>
                        <span id="modalStatusText">Open</span>
                    </span>
                </div>
                <h2 class="modal-header-title" id="modalHeaderTitle">Found Umbrella</h2>
            </div>
            
            <div class="modal-body">
                <h3 class="modal-main-title" id="modalTitle">Blue Umbrella</h3>
                
                <div class="modal-meta">
                    <div class="meta-item"><i data-lucide="calendar" style="width:16px; height:16px;"></i> <span id="modalDate">Tuesday, December 9, 2025</span></div>
                    <div class="meta-item"><i data-lucide="clock" style="width:16px; height:16px;"></i> <span id="modalTime">07:45 PM</span></div>
                </div>

                <div class="section-title">Description</div>
                <div class="modal-box" id="modalDesc">
                    Found a blue folding umbrella on the 3rd floor...
                </div>

                <div class="section-title">Location</div>
                <div class="modal-box box-location">
                    <i data-lucide="map-pin" style="width:18px; height:18px;"></i>
                    <span id="modalLoc">City Mall, 3rd Floor</span>
                </div>

                <div class="section-title">Contact Information</div>
                <div class="modal-box box-contact">
                    <i data-lucide="user" style="width:18px; height:18px;"></i>
                    <span id="modalContact">Not provided</span>
                </div>

                <div id="modalImageContainer" class="modal-image" style="display: none;">
                    <img id="modalImgSrc" src="" alt="Item Image">
                </div>
            </div>
        </div>
    </div>

    <script>
        // Initialize Icons
        lucide.createIcons();

        // Modal Logic
        const modal = document.getElementById('itemModal');
        
        function openModal(cardElement) {
            const data = JSON.parse(cardElement.getAttribute('data-item'));
            
            // Header Styles & Titles
            const isLost = data.category === 'lost';
            document.getElementById('modalHeaderBg').className = "modal-header-bg " + (isLost ? "modal-header-lost" : "modal-header-found");
            document.getElementById('modalHeaderTitle').innerText = (isLost ? "Lost " : "Found ") + data.title;
            
            // Tags
            document.getElementById('modalTagMain').style.background = isLost ? 'var(--badge-lost)' : 'var(--badge-found)';
            document.getElementById('modalCatText').innerText = isLost ? 'LOST' : 'FOUND';
            document.getElementById('modalStatusText').innerText = data.status;
            
            // Body Content
            document.getElementById('modalTitle').innerText = data.title;
            document.getElementById('modalDate').innerText = data.date;
            document.getElementById('modalTime').innerText = data.time || 'Unknown Time';
            document.getElementById('modalDesc').innerText = data.description || "No description provided.";
            document.getElementById('modalLoc').innerText = data.location;
            document.getElementById('modalContact').innerText = data.contact;

            // Handle Image
            const imgContainer = document.getElementById('modalImageContainer');
            const imgSrc = document.getElementById('modalImgSrc');
            if(data.image) {
                imgSrc.src = data.image;
                imgContainer.style.display = "block";
            } else {
                imgContainer.style.display = "none";
            }

            modal.classList.add('open');
            document.body.style.overflow = "hidden"; // Prevent background scroll
            lucide.createIcons(); // Re-trigger for injected icons if needed
        }

        function closeModal() {
            modal.classList.remove('open');
            document.body.style.overflow = "";
        }

        function closeModalOnBg(e) {
            if(e.target === modal) {
                closeModal();
            }
        }
    </script>
</body>
</html>