<?php
require_once '../includes/auth.php';
requireAdmin();

$db = getDB();
$message = '';
$error = '';

function uploadDigitalFile($field, $current = '') {
    if (!isset($_FILES[$field]) || $_FILES[$field]['error'] === UPLOAD_ERR_NO_FILE) return $current;
    if ($_FILES[$field]['error'] !== UPLOAD_ERR_OK) throw new RuntimeException('Digital file upload failed.');
    $allowed = ['pdf','zip','rar','doc','docx','mp3','mp4','txt','xlsx','xls','ppt','pptx'];
    $ext = strtolower(pathinfo($_FILES[$field]['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, $allowed, true)) throw new RuntimeException('Invalid digital file type. Allowed: ' . implode(', ', $allowed));
    $dir = __DIR__ . '/../downloads';
    if (!is_dir($dir)) mkdir($dir, 0775, true);
    $name = time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
    if (!move_uploaded_file($_FILES[$field]['tmp_name'], $dir . '/' . $name)) throw new RuntimeException('Failed to save digital file.');
    if ($current && file_exists($dir . '/' . $current)) @unlink($dir . '/' . $current);
    return $name;
}

function uploadProductImage($field, $current = '') {
    if (!isset($_FILES[$field]) || $_FILES[$field]['error'] === UPLOAD_ERR_NO_FILE) return $current;
    if ($_FILES[$field]['error'] !== UPLOAD_ERR_OK) throw new RuntimeException('Product image upload failed.');
    $allowed = ['jpg','jpeg','png','webp','gif'];
    $ext = strtolower(pathinfo($_FILES[$field]['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, $allowed, true)) throw new RuntimeException('Invalid image type. Allowed: ' . implode(', ', $allowed));
    if (!@getimagesize($_FILES[$field]['tmp_name'])) throw new RuntimeException('Uploaded image is not a valid image file.');
    if ($_FILES[$field]['size'] > 5 * 1024 * 1024) throw new RuntimeException('Product image must be 5MB or smaller.');
    $dir = __DIR__ . '/../uploads';
    if (!is_dir($dir)) mkdir($dir, 0775, true);
    $name = 'product_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
    if (!move_uploaded_file($_FILES[$field]['tmp_name'], $dir . '/' . $name)) throw new RuntimeException('Failed to save product image.');
    if ($current && file_exists($dir . '/' . $current)) @unlink($dir . '/' . $current);
    return $name;
}

if (isset($_GET['delete'])) {
    if (!verifyCsrf($_GET['csrf_token'] ?? '')) { http_response_code(403); include __DIR__ . '/../403.php'; exit; }
    $id = (int)$_GET['delete'];
    $stmt = $db->prepare("SELECT file_path, screenshot FROM products WHERE id = ?");
    $stmt->execute([$id]);
    $product = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($product) {
        if ($product['file_path'] && file_exists(__DIR__ . '/../downloads/' . $product['file_path'])) @unlink(__DIR__ . '/../downloads/' . $product['file_path']);
        if ($product['screenshot'] && file_exists(__DIR__ . '/../uploads/' . $product['screenshot'])) @unlink(__DIR__ . '/../uploads/' . $product['screenshot']);
        $stmt = $db->prepare("DELETE FROM products WHERE id = ?");
        $deleted = $stmt->execute([$id]);
        if ($deleted) logAudit('product_deleted', 'product', $id, $product, null);
        $message = $deleted ? 'Product deleted successfully.' : 'Failed to delete product.';
    }
    header('Location: products.php?msg=' . urlencode($message));
    exit;
}

if (isset($_POST['save'])) {
    requirePostCsrf();
    $saveId = (int)($_POST['product_id'] ?? 0);
    $existing = null;
    if ($saveId) {
        $stmt = $db->prepare("SELECT * FROM products WHERE id = ?");
        $stmt->execute([$saveId]);
        $existing = $stmt->fetch(PDO::FETCH_ASSOC);
    }
    try {
        $title = trim($_POST['title'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $price = (float)($_POST['price'] ?? 0);
        $newCategory = trim($_POST['new_category'] ?? '');
        $category_id = $newCategory !== '' ? ensureCategory($newCategory) : (int)($_POST['category_id'] ?? 0);
        $featured = isset($_POST['featured']) ? 1 : 0;
        $status = in_array($_POST['status'] ?? 'active', ['active','inactive'], true) ? $_POST['status'] : 'active';
        $rating = min(5, max(0, (float)($_POST['rating'] ?? ($existing['rating'] ?? 4.5))));
        $reviews = max(0, (int)($_POST['reviews_count'] ?? ($existing['reviews_count'] ?? 0)));
        $tags = trim($_POST['tags'] ?? ($existing['tags'] ?? ''));
        if ($title === '' || $description === '' || $price <= 0 || !$category_id) throw new RuntimeException('Title, description, category and valid price are required.');
        $file_path = uploadDigitalFile('digital_file', $existing['file_path'] ?? '');
        if (!$file_path && !$existing) {
            $file_path = slugify($title) . '-demo.txt';
            file_put_contents(__DIR__ . '/../downloads/' . $file_path, 'Demo download package for ' . $title);
        }
        $screenshot = uploadProductImage('screenshot', $existing['screenshot'] ?? '');
        if ($saveId && $existing) {
            $stmt = $db->prepare("UPDATE products SET title=?, description=?, price=?, category_id=?, file_path=?, screenshot=?, featured=?, status=?, rating=?, reviews_count=?, tags=? WHERE id=?");
            $stmt->execute([$title,$description,$price,$category_id,$file_path,$screenshot,$featured,$status,$rating,$reviews,$tags,$saveId]);
            logAudit('product_updated', 'product', $saveId, $existing, ['title'=>$title,'status'=>$status]);
            $message = 'Product updated successfully.';
        } else {
            $stmt = $db->prepare("INSERT INTO products (title, description, price, category_id, file_path, screenshot, featured, status, rating, reviews_count, tags) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$title,$description,$price,$category_id,$file_path,$screenshot,$featured,$status,$rating,$reviews,$tags]);
            $newId = (int)$db->lastInsertId();
            logAudit('product_created', 'product', $newId, null, ['title'=>$title,'category_id'=>$category_id]);
            createNotification('New product launched', $title . ' is now available.', 'product_launch', null, 'all', 'product-detail.php?id=' . $newId);
            $message = 'Product added successfully.';
        }
    } catch (Throwable $e) {
        $error = $e->getMessage();
    }
    header('Location: products.php?msg=' . urlencode($message) . '&err=' . urlencode($error));
    exit;
}

if (isset($_GET['msg'])) $message = htmlspecialchars($_GET['msg']);
if (isset($_GET['err'])) $error = htmlspecialchars($_GET['err']);
$products = $db->query("SELECT p.*, c.name AS category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id ORDER BY p.created_at DESC")->fetchAll(PDO::FETCH_ASSOC);
$categories = getCategoriesWithProductCounts();
?>
<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Manage Products - TP7 Digital Admin</title><link href="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/6.4.0/mdb.min.css" rel="stylesheet"><link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css"><link rel="stylesheet" href="../assets/css/style.min.css?v=enterprise3"></head>
<body class="light-mode"><div class="container-fluid"><div class="row"><div class="col-md-3 col-lg-2 d-md-block bg-light sidebar collapse" style="min-height:100vh;"><div class="position-sticky pt-3"><h5 class="text-center py-3">TP7 Digital Admin</h5><ul class="nav flex-column"><li class="nav-item"><a class="nav-link" href="index.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li><li class="nav-item"><a class="nav-link active" href="products.php"><i class="fas fa-box"></i> Products</a></li><li class="nav-item"><a class="nav-link" href="orders.php"><i class="fas fa-shopping-cart"></i> Orders</a></li><li class="nav-item"><a class="nav-link" href="users.php"><i class="fas fa-users"></i> Users</a></li><li class="nav-item"><a class="nav-link" href="coupons.php"><i class="fas fa-tag"></i> Coupons</a></li><li class="nav-item"><a class="nav-link" href="reports.php"><i class="fas fa-chart-line"></i> Reports</a></li><li class="nav-item"><a class="nav-link" href="support.php"><i class="fas fa-headset"></i> Support</a></li><li class="nav-item"><a class="nav-link" href="settings.php"><i class="fas fa-cog"></i> Settings</a></li><li class="nav-item"><a class="nav-link" href="../logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li></ul></div></div>
<div class="col-md-9 ms-sm-auto col-lg-10 px-md-4"><div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom"><h1 class="h2">Manage Products</h1><div class="d-flex gap-2"><button id="themeToggleDesktop" class="btn btn-sm btn-outline-secondary"><i class="fas fa-moon"></i> Theme</button><button class="btn btn-primary" data-mdb-toggle="modal" data-mdb-target="#productModal" onclick="clearForm()"><i class="fas fa-plus"></i> Add Product</button></div></div>
<?php if ($message): ?><div class="alert alert-success"><?php echo $message; ?></div><?php endif; ?><?php if ($error): ?><div class="alert alert-danger"><?php echo $error; ?></div><?php endif; ?>
<div class="card"><div class="card-body"><div class="table-responsive"><table class="table table-hover align-middle"><thead><tr><th>ID</th><th>Image</th><th>Title</th><th>Category</th><th>Price</th><th>Rating</th><th>Featured</th><th>Status</th><th>Actions</th></tr></thead><tbody><?php foreach ($products as $p): ?><tr><td><?php echo $p['id']; ?></td><td><?php $img=productImageUrl($p); if ($img): ?><img src="<?php echo htmlspecialchars($img); ?>" width="58" height="58" class="rounded" style="object-fit:cover;" alt=""><?php else: ?><i class="fas fa-file-alt fa-2x text-muted"></i><?php endif; ?></td><td><strong><?php echo htmlspecialchars($p['title']); ?></strong><br><small class="text-muted"><?php echo htmlspecialchars($p['tags'] ?? ''); ?></small></td><td><?php echo htmlspecialchars($p['category_name'] ?? 'Uncategorized'); ?></td><td><?php echo formatPrice($p['price']); ?></td><td><?php echo number_format((float)$p['rating'], 1); ?> <i class="fas fa-star text-warning"></i></td><td><?php echo $p['featured'] ? '<span class="badge bg-success">Yes</span>' : '<span class="badge bg-secondary">No</span>'; ?></td><td><?php echo $p['status'] === 'active' ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-danger">Inactive</span>'; ?></td><td><button class="btn btn-sm btn-primary" onclick="editProduct(<?php echo htmlspecialchars(json_encode($p), ENT_QUOTES, 'UTF-8'); ?>)"><i class="fas fa-edit"></i></button> <a href="?delete=<?php echo $p['id']; ?>&csrf_token=<?php echo e(csrfToken()); ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this product?')"><i class="fas fa-trash"></i></a></td></tr><?php endforeach; ?></tbody></table></div></div></div></div></div></div>
<div class="modal fade" id="productModal" tabindex="-1"><div class="modal-dialog modal-lg"><div class="modal-content"><div class="modal-header"><h5 class="modal-title" id="modalTitle">Add Product</h5><button type="button" class="btn-close" data-mdb-dismiss="modal"></button></div><form method="POST" enctype="multipart/form-data"><div class="modal-body"><?php echo csrfField(); ?><input type="hidden" name="save" value="1"><input type="hidden" id="product_id" name="product_id" value="0"><div class="mb-3"><label class="form-label">Title</label><input type="text" name="title" id="title" class="form-control" required></div><div class="mb-3"><label class="form-label">Description</label><textarea name="description" id="description" class="form-control" rows="4" required></textarea></div><div class="row"><div class="col-md-6 mb-3"><label class="form-label">Price</label><input type="number" step="0.01" name="price" id="price" class="form-control" required></div><div class="col-md-6 mb-3"><label class="form-label">Category</label><select name="category_id" id="category_id" class="form-select"><option value="">Select Category</option><?php foreach ($categories as $cat): ?><option value="<?php echo $cat['id']; ?>"><?php echo htmlspecialchars($cat['name']) . ' (' . (int)$cat['product_count'] . ')'; ?></option><?php endforeach; ?></select><input type="text" name="new_category" id="new_category" class="form-control mt-2" placeholder="Or create new category, e.g. Tools"></div></div><div class="row"><div class="col-md-6 mb-3"><label class="form-label">Rating</label><input type="number" step="0.1" min="0" max="5" name="rating" id="rating" class="form-control" value="4.5"></div><div class="col-md-6 mb-3"><label class="form-label">Reviews Count</label><input type="number" min="0" name="reviews_count" id="reviews_count" class="form-control" value="0"></div></div><div class="mb-3"><label class="form-label">Tags</label><input type="text" name="tags" id="tags" class="form-control" placeholder="templates, tools, productivity"></div><div class="mb-3"><label class="form-label">Digital File</label><input type="file" name="digital_file" class="form-control" accept=".zip,.pdf,.rar,.doc,.docx,.mp3,.mp4,.txt,.xls,.xlsx,.ppt,.pptx"><small class="text-muted">Leave empty to keep existing file. New products get a demo file if none is uploaded.</small></div><div class="mb-3"><label class="form-label">Product Image</label><input type="file" name="screenshot" id="screenshotInput" class="form-control" accept=".jpg,.jpeg,.png,.webp,.gif,image/*"><img id="imagePreview" class="mt-3 rounded d-none" style="width:180px;height:110px;object-fit:cover;" alt="Preview"></div><div class="row"><div class="col-md-6 mb-3"><div class="form-check"><input type="checkbox" name="featured" id="featured" class="form-check-input" value="1"><label class="form-check-label">Featured Product</label></div></div><div class="col-md-6 mb-3"><label class="form-label">Status</label><select name="status" id="status" class="form-select"><option value="active">Active</option><option value="inactive">Inactive</option></select></div></div></div><div class="modal-footer"><button type="button" class="btn btn-secondary" data-mdb-dismiss="modal">Cancel</button><button type="submit" class="btn btn-primary">Save Product</button></div></form></div></div></div>
<script src="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/6.4.0/mdb.min.js"></script><script src="../assets/js/main.min.js?v=enterprise3"></script><script>
function clearForm(){document.getElementById('modalTitle').innerText='Add Product';['product_id','title','description','price','new_category','tags'].forEach(id=>document.getElementById(id).value=id==='product_id'?'0':'');document.getElementById('category_id').value='';document.getElementById('rating').value='4.5';document.getElementById('reviews_count').value='0';document.getElementById('featured').checked=false;document.getElementById('status').value='active';document.getElementById('imagePreview').classList.add('d-none');}
function editProduct(product){document.getElementById('modalTitle').innerText='Edit Product';document.getElementById('product_id').value=product.id;document.getElementById('title').value=product.title;document.getElementById('description').value=product.description;document.getElementById('price').value=product.price;document.getElementById('category_id').value=product.category_id||'';document.getElementById('new_category').value='';document.getElementById('rating').value=product.rating||4.5;document.getElementById('reviews_count').value=product.reviews_count||0;document.getElementById('tags').value=product.tags||'';document.getElementById('featured').checked=product.featured==1;document.getElementById('status').value=product.status;new mdb.Modal(document.getElementById('productModal')).show();}
document.getElementById('screenshotInput').addEventListener('change',function(){const img=document.getElementById('imagePreview');const file=this.files[0];if(!file){img.classList.add('d-none');return;}img.src=URL.createObjectURL(file);img.classList.remove('d-none');});
</script></body></html>
