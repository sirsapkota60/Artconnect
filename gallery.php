<?php
// Gallery page
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Include database connection
require_once 'db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

// Add the timeAgo function
function timeAgo($datetime) {
    $timestamp = strtotime($datetime);
    $difference = time() - $timestamp;
    
    if ($difference < 60) {
        return "just now";
    }
    
    $periods = array(
        31536000 => 'year',
        2592000 => 'month',
        86400 => 'day',
        3600 => 'hour',
        60 => 'minute'
    );
    
    foreach ($periods as $seconds => $label) {
        $interval = floor($difference / $seconds);
        if ($interval > 0) {
            $plural = ($interval > 1) ? 's' : '';
            return $interval . ' ' . $label . $plural . ' ago';
        }
    }
    
    return "just now";
}

// Add these functions after your timeAgo function
function isLikedByUser($pdo, $artworkId, $userId) {
    $stmt = $pdo->prepare("SELECT 1 FROM likes WHERE artwork_id = ? AND user_id = ?");
    $stmt->execute([$artworkId, $userId]);
    return $stmt->fetchColumn() !== false;
}

function getArtworkComments($pdo, $artworkId) {
    $stmt = $pdo->prepare("
        SELECT comments.*, users.username 
        FROM comments 
        JOIN users ON comments.user_id = users.id 
        WHERE artwork_id = ? 
        ORDER BY comments.created_at DESC
    ");
    $stmt->execute([$artworkId]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Enhanced filtering options
$filters = [
    'date_range' => isset($_GET['date_range']) ? $_GET['date_range'] : '',
    'min_likes' => isset($_GET['min_likes']) ? (int)$_GET['min_likes'] : 0,
    'category' => isset($_GET['category']) ? $_GET['category'] : '',
    'tags' => isset($_GET['tags']) ? $_GET['tags'] : '',
];

// Enhanced sorting options
$sortOptions = [
    'date_desc' => 'Newest First',
    'date_asc' => 'Oldest First',
    'likes_desc' => 'Most Popular',
    'title_asc' => 'Title A-Z',
    'title_desc' => 'Title Z-A'
];

// Fetch available categories
$categoryStmt = $pdo->query("SELECT DISTINCT category FROM artworks WHERE category IS NOT NULL");
$categories = $categoryStmt->fetchAll(PDO::FETCH_COLUMN);

// Pagination setup
$page = $_GET['page'] ?? 1;
$limit = 12;
$offset = ($page - 1) * $limit;

$search = $_GET['search'] ?? '';
$category = $_GET['category'] ?? '';

$query = "SELECT * FROM artworks WHERE 1=1";
$params = [];

if ($search) {
    $query .= " AND (title LIKE ? OR description LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

if ($category) {
    $query .= " AND category = ?";
    $params[] = $category;
}

$query .= " ORDER BY created_at DESC";
$query .= " LIMIT $limit OFFSET $offset";
$stmt = $pdo->prepare($query);
$stmt->execute($params);
$artworks = $stmt->fetchAll();

// Fetch total count for pagination
$totalCountStmt = $pdo->prepare("SELECT COUNT(*) FROM artworks WHERE 1=1");
$totalCountStmt->execute($params);
$totalCount = $totalCountStmt->fetchColumn();
$totalPages = ceil($totalCount / $limit);

// Fetch artwork details and comments
$artworkId = $_GET['id'];
$artworkStmt = $pdo->prepare("SELECT * FROM artworks WHERE id = ?");
$artworkStmt->execute([$artworkId]);
$artwork = $artworkStmt->fetch(PDO::FETCH_ASSOC);

$commentsStmt = $pdo->prepare("SELECT * FROM comments WHERE post_id = ? AND type = 'artwork' ORDER BY created_at DESC");
$commentsStmt->execute([$artworkId]);
$comments = $commentsStmt->fetchAll(PDO::FETCH_ASSOC);

require 'header.php';
?>

<div class="container mt-4">
    <h2 class="text-center mb-4">Artwork Gallery</h2>
    <div class="row">
        <?php foreach ($artworks as $artwork): ?>
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm artwork-card">
                    <img src="<?php echo htmlspecialchars($artwork['image_path']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($artwork['title']); ?>">
                    <div class="card-body">
                        <h5 class="card-title"><?php echo htmlspecialchars($artwork['title']); ?></h5>
                        <p class="card-text"><?php echo htmlspecialchars($artwork['description']); ?></p>
                        <a href="gallery.php?id=<?php echo $artwork['id']; ?>" class="btn btn-primary">View Details</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<div class="container-fluid mt-4">
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-body">
                    <form method="get" action="gallery.php" class="form-inline justify-content-center">
                        <div class="input-group w-50">
                            <input type="text" name="search" class="form-control" 
                                   placeholder="Search artworks..." 
                                   value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
                            <select name="sort" class="form-control">
                                <option value="">Sort by</option>
                                <option value="date_desc" <?php echo isset($_GET['sort']) && $_GET['sort'] === 'date_desc' ? 'selected' : ''; ?>>Newest</option>
                                <option value="likes_desc" <?php echo isset($_GET['sort']) && $_GET['sort'] === 'likes_desc' ? 'selected' : ''; ?>>Most Popular</option>
                            </select>
                            <div class="input-group-append">
                                <button type="submit" class="btn btn-primary">Search</button>
                                <a href="gallery.php" class="btn btn-secondary">Reset</a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <form method="get" class="form-inline mb-4">
        <input type="text" name="search" class="form-control mr-2" placeholder="Search artworks" value="<?php echo htmlspecialchars($_GET['search'] ?? ''); ?>">
        <select name="category" class="form-control mr-2">
            <option value="">All Categories</option>
            <!-- Populate categories dynamically -->
            <?php foreach ($categories as $category): ?>
                <option value="<?php echo htmlspecialchars($category); ?>" <?php echo (isset($_GET['category']) && $_GET['category'] == $category) ? 'selected' : ''; ?>>
                    <?php echo htmlspecialchars($category); ?>
                </option>
            <?php endforeach; ?>
        </select>
        <button type="submit" class="btn btn-primary">Filter</button>
    </form>

    <nav>
        <ul class="pagination">
            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <li class="page-item <?php echo ($i == $page) ? 'active' : ''; ?>">
                    <a class="page-link" href="?page=<?php echo $i; ?>&search=<?php echo urlencode($search); ?>&category=<?php echo urlencode($category); ?>"><?php echo $i; ?></a>
                </li>
            <?php endfor; ?>
        </ul>
    </nav>
</div>

<div class="modal fade" id="artworkModal" tabindex="-1" role="dialog" aria-labelledby="artworkModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="artworkModalLabel">Artwork Details</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <!-- Artwork details will be loaded here via JavaScript -->
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        var artworkLinks = document.querySelectorAll('.artwork-link');
        
        artworkLinks.forEach(function(link) {
            link.addEventListener('click', function(event) {
                event.preventDefault();
                var artworkId = this.getAttribute('data-id');
                
                // Fetch artwork details via AJAX
                fetch('get_artwork_details.php?id=' + artworkId)
                    .then(response => response.text())
                    .then(data => {
                        document.querySelector('#artworkModal .modal-body').innerHTML = data;
                        $('#artworkModal').modal('show');
                    });
            });
        });
    });
</script>

<?php require 'footer.php'; ?> 