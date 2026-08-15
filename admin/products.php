<?php
$page_title = 'Manage Products';
include __DIR__ . '/../includes/db.php';
include __DIR__ . '/../includes/admin_check.php';
include __DIR__ . '/_sidebar.php';

// ---- Handle form submit (create/update) -----------------
$flash = '';
$flash_type = 'success';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['_action'] ?? '') === 'save') {
    $id          = (int)($_POST['product_id'] ?? 0);
    $name        = trim($_POST['name'] ?? '');
    $brand       = trim($_POST['brand'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $price       = (float)($_POST['price'] ?? 0);
    $stock       = (int)($_POST['stock'] ?? 0);
    $image_url   = trim($_POST['image_url'] ?? '');
    $category_id = (int)($_POST['category_id'] ?? 0);

    if ($name === '' || $price <= 0) {
        $flash = "Name and a positive price are required."; $flash_type = 'error';
    } elseif ($id > 0) {
        $stmt = $conn->prepare("UPDATE products SET name=?, brand=?, description=?, price=?, stock=?, image_url=?, category_id=? WHERE product_id=?");
        $stmt->bind_param("sssdisii", $name, $brand, $description, $price, $stock, $image_url, $category_id, $id);
        $stmt->execute();
        $flash = "Product updated.";
    } else {
        $stmt = $conn->prepare("INSERT INTO products (name, brand, description, price, stock, image_url, category_id) VALUES (?,?,?,?,?,?,?)");
        $stmt->bind_param("sssdisi", $name, $brand, $description, $price, $stock, $image_url, $category_id);
        $stmt->execute();
        $flash = "Product added.";
    }
}

// ---- Handle delete -----------------
if (($_GET['action'] ?? '') === 'delete' && isset($_GET['id'])) {
    $id   = (int)$_GET['id'];
    $stmt = $conn->prepare("DELETE FROM products WHERE product_id = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) { $flash = "Product deleted."; }
    else { $flash = "Could not delete (it may belong to existing orders)."; $flash_type = 'error'; }
}

// ---- Edit mode -----------------
$editing = null;
if (($_GET['action'] ?? '') === 'edit' && isset($_GET['id'])) {
    $id   = (int)$_GET['id'];
    $stmt = $conn->prepare("SELECT * FROM products WHERE product_id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $editing = $stmt->get_result()->fetch_assoc();
}

// ---- Lists -----------------
$products = $conn->query("SELECT p.*, c.category_name FROM products p LEFT JOIN categories c USING(category_id) ORDER BY p.product_id DESC");
$cats     = $conn->query("SELECT * FROM categories ORDER BY category_name");

include __DIR__ . '/../includes/header.php';
?>

<div class="container">
<div class="admin-shell">
    <?= admin_sidebar('products') ?>

    <div>
        <div class="section-head" style="margin-top:0">
            <h1 style="margin:0">Products</h1>
            <p class="muted">Manage the Q Scents catalogue.</p>
        </div>

        <?php if ($flash): ?>
            <div class="alert alert-<?= $flash_type === 'error' ? 'error' : 'success' ?>"><?= e($flash) ?></div>
        <?php endif; ?>

        <div class="panel">
            <h3><?= $editing ? 'Edit product' : 'Add a new product' ?></h3>
            <form method="POST">
                <input type="hidden" name="_action" value="save">
                <input type="hidden" name="product_id" value="<?= (int)($editing['product_id'] ?? 0) ?>">

                <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(220px, 1fr)); gap:14px;">
                    <div class="field">
                        <label>Name</label>
                        <input class="input no-icon" name="name" required value="<?= e($editing['name'] ?? '') ?>">
                    </div>
                    <div class="field">
                        <label>Brand</label>
                        <input class="input no-icon" name="brand" value="<?= e($editing['brand'] ?? 'Q Scents') ?>">
                    </div>
                    <div class="field">
                        <label>Price (Rs.)</label>
                        <input class="input no-icon" type="number" step="0.01" name="price" required value="<?= e($editing['price'] ?? '') ?>">
                    </div>
                    <div class="field">
                        <label>Stock</label>
                        <input class="input no-icon" type="number" name="stock" required value="<?= e($editing['stock'] ?? 10) ?>">
                    </div>
                    <div class="field">
                        <label>Category</label>
                        <select class="input" name="category_id" required>
                            <?php while($c = $cats->fetch_assoc()): ?>
                                <option value="<?= (int)$c['category_id'] ?>" <?= (($editing['category_id'] ?? 0) == $c['category_id']) ? 'selected' : '' ?>>
                                    <?= e($c['category_name']) ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="field">
                        <label>Image URL</label>
                        <input class="input no-icon" name="image_url" placeholder="https://…" value="<?= e($editing['image_url'] ?? '') ?>">
                    </div>
                </div>
                <div class="field">
                    <label>Description</label>
                    <textarea class="input" name="description" placeholder="Notes, character, vibe…"><?= e($editing['description'] ?? '') ?></textarea>
                </div>

                <div style="display:flex; gap:10px;">
                    <button class="btn btn-gold" type="submit"><?= $editing ? 'Update product' : 'Add product' ?></button>
                    <?php if ($editing): ?>
                        <a class="btn btn-ghost" href="products.php">Cancel</a>
                    <?php endif; ?>
                </div>
            </form>
        </div>

        <div class="panel">
            <h3>All products</h3>
            <div class="table-wrap" style="border:none">
                <table class="data">
                    <thead>
                        <tr><th>#</th><th>Name</th><th>Brand</th><th>Category</th><th>Price</th><th>Stock</th><th></th></tr>
                    </thead>
                    <tbody>
                        <?php while($p = $products->fetch_assoc()): ?>
                            <tr>
                                <td><?= (int)$p['product_id'] ?></td>
                                <td><?= e($p['name']) ?></td>
                                <td><?= e($p['brand']) ?></td>
                                <td><?= e($p['category_name'] ?? '—') ?></td>
                                <td>Rs. <?= number_format($p['price'], 0) ?></td>
                                <td>
                                    <span class="<?= ((int)$p['stock'] <= 5) ? '' : '' ?>" style="color:<?= ((int)$p['stock'] <= 5) ? '#ff6b6b' : '#ddd' ?>">
                                        <?= (int)$p['stock'] ?>
                                    </span>
                                </td>
                                <td>
                                    <a class="btn btn-ghost btn-sm" href="?action=edit&id=<?= (int)$p['product_id'] ?>"><i class="fa-solid fa-pen"></i></a>
                                    <a class="btn btn-danger btn-sm" href="?action=delete&id=<?= (int)$p['product_id'] ?>" onclick="return confirm('Delete this product?')"><i class="fa-solid fa-trash"></i></a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
