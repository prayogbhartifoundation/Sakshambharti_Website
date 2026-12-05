<?php
// backend/gallery.php
error_reporting(E_ALL);
ini_set('display_errors', 1);
require_once 'includes/header.php';
require_once 'config/db.php';

$upload_dir = '../frontend/assets/images/';

// Handle Add/Update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'add') {
        $title = $_POST['title'] ?? '';
        $category = $_POST['category'] ?? 'General';
        
        // Handle File Upload
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $filename = time() . '_' . basename($_FILES['image']['name']);
            $target = $upload_dir . $filename;
            if (move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
                $stmt = $pdo->prepare("INSERT INTO gallery (title, category, image_path) VALUES (?, ?, ?)");
                $stmt->execute([$title, $category, 'assets/images/' . $filename]);
                $_SESSION['msg'] = "Photo added successfully!";
            } else {
                $_SESSION['error'] = "Failed to upload image.";
            }
        } else {
            $_SESSION['error'] = "Please select a valid image.";
        }
    } elseif ($action === 'delete') {
        $id = $_POST['id'] ?? 0;
        // fetch image path to delete file
        $stmt = $pdo->prepare("SELECT image_path FROM gallery WHERE id = ?");
        $stmt->execute([$id]);
        $photo = $stmt->fetch();
        if ($photo) {
            $file_path = '../frontend/' . $photo['image_path'];
            if (file_exists($file_path)) unlink($file_path);
            
            $stmt = $pdo->prepare("DELETE FROM gallery WHERE id = ?");
            $stmt->execute([$id]);
            $_SESSION['msg'] = "Photo deleted successfully!";
        }
    }
    echo '<script>window.location.href="gallery.php";</script>';
    exit;
}

// Fetch Gallery
$stmt = $pdo->query("SELECT * FROM gallery ORDER BY created_at DESC");
$photos = $stmt->fetchAll();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold text-dark mb-0">Manage Gallery</h2>
    <button class="btn btn-primary rounded-pill px-4" data-bs-toggle="modal" data-bs-target="#addPhotoModal">
        <i class="fas fa-plus me-2"></i>Add New Photo
    </button>
</div>

<?php if (isset($_SESSION['msg'])): ?>
    <div class="alert alert-success alert-dismissible fade show rounded-4">
        <?= $_SESSION['msg'] ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php unset($_SESSION['msg']); ?>
<?php endif; ?>
<?php if (isset($_SESSION['error'])): ?>
    <div class="alert alert-danger alert-dismissible fade show rounded-4">
        <?= $_SESSION['error'] ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php unset($_SESSION['error']); ?>
<?php endif; ?>

<div class="card border-0 shadow-sm rounded-4 overflow-hidden">
    <div class="card-body p-4">
        <div class="row g-4">
            <?php foreach ($photos as $photo): ?>
                <div class="col-md-4 col-lg-3">
                    <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden position-relative">
                        <img src="../frontend/<?= htmlspecialchars($photo['image_path']) ?>" class="card-img-top object-fit-cover" style="height: 200px;" alt="Gallery Image">
                        <div class="card-body p-3">
                            <span class="badge bg-primary bg-opacity-10 text-primary mb-2"><?= htmlspecialchars($photo['category'] ?? 'General') ?></span>
                            <h6 class="card-title fw-bold text-truncate mb-0"><?= htmlspecialchars($photo['title'] ?: 'Untitled') ?></h6>
                            <p class="text-muted small mb-0 mt-1"><?= date('M d, Y', strtotime($photo['created_at'])) ?></p>
                        </div>
                        <form method="post" class="position-absolute top-0 end-0 p-2" onsubmit="return confirm('Are you sure you want to delete this photo?');">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id" value="<?= $photo['id'] ?>">
                            <button type="submit" class="btn btn-sm btn-danger rounded-circle shadow-sm" style="width:32px; height:32px; padding:0;">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>
            
            <?php if (empty($photos)): ?>
                <div class="col-12 text-center py-5">
                    <i class="fas fa-images fa-4x text-muted opacity-25 mb-3"></i>
                    <h5 class="text-muted">No photos found.</h5>
                    <p class="text-muted small">Upload your first photo using the button above.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Add Photo Modal -->
<div class="modal fade" id="addPhotoModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow">
            <form method="post" enctype="multipart/form-data">
                <input type="hidden" name="action" value="add">
                <div class="modal-header border-bottom-0 pb-0 pt-4 px-4">
                    <h5 class="modal-title fw-bold">Add New Photo</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Photo Title / Caption</label>
                        <input type="text" name="title" class="form-control rounded-3" placeholder="E.g., Students at Job Fair" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Category (Folder)</label>
                        <input type="text" name="category" class="form-control rounded-3" placeholder="E.g., IT Training, General, Events" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Upload Image</label>
                        <input type="file" name="image" class="form-control rounded-3" accept="image/*" required>
                    </div>
                </div>
                <div class="modal-footer border-top-0 pt-0 px-4 pb-4">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4">Upload Photo</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
