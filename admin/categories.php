<?php
$page_title = 'Manage Categories';
include __DIR__ . '/../includes/db.php';
include __DIR__ . '/../includes/admin_check.php';
include __DIR__ . '/_sidebar.php';

$flash = '';
$flash_type = 'success';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['_action'] ?? '') === 'save') {
    $id   = (int)($_POST['category_id'] ?? 0);
    $name = trim($_POST['category_name'] ?? '');
    if ($name === '') {
        $flash = "Category name is required."; $flash_type = 'error';
    } elseif ($id > 0) {
        $stmt = $conn->prepare("UPDATE categories SET category_name=? WHERE category_id=?");
        $stmt->bind_param("si", $name, $id);
        $stmt->execute();
        $flash = "Category updated.";
    } else {
        $stmt = $conn->prepare("INSERT INTO categories (category_name) VALUES (?)");
        $stmt->bind_param("s", $name);
        if ($stmt->execute()) { $flash = "Category added."; }
        else { $flash = "Category already exists."; $flash_type = 'error'; }
    }
}

if (($_GET['action'] ?? '') === 'delete' && isset($_GET['id'])) {
    $id   = (int)$_GET['id'];
    $stmt = $conn->prepare("DELETE FROM categories WHERE category_id = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) { $flash = "Category deleted."; }
    else { $flash = "Could not delete (products may still reference it)."; $flash_type = 'error'; }
}

$editing = null;
if (($_GET['action'] ?? '') === 'edit' && isset($_GET['id'])) {
    $id   = (int)$_GET['id'];
    $stmt = $conn->prepare("SELECT * FROM categories WHERE category_id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $editing = $stmt->get_result()->fetch_assoc();
}

$cats = $conn->query("SELECT c.*, COUNT(p.product_id) AS product_count FROM categories c LEFT JOIN products p ON p.category_id=c.category_id GROUP BY c.category_id ORDER BY c.category_name");

include __DIR__ . '/../includes/header.php';
?>

<div class="container">
<div class="admin-shell">
    <?= admin_sidebar('categories') ?>

    <div>
        <div class="section-head" style="margin-top:0">
            <h1 style="margin:0">Categories</h1>
        </div>

        <?php if ($flash): ?>
            <div class="alert alert-<?= $flash_type === 'error' ? 'error' : 'success' ?>"><?= e($flash) ?></div>
        <?php endif; ?>

        <div class="panel">
            <h3><?= $editing ? 'Edit category' : 'Add category' ?></h3>
            <form method="POST">
                <input type="hidden" name="_action" value="save">
                <input type="hidden" name="category_id" value="<?= (int)($editing['category_id'] ?? 0) ?>">
                <div class="field">
                    <label>Name</label>
                    <input class="input no-icon" name="category_name" required value="<?= e($editing['category_name'] ?? '') ?>">
                </div>
                <button class="btn btn-gold" type="submit"><?= $editing ? 'Update' : 'Add' ?></button>
                <?php if ($editing): ?><a class="btn btn-ghost" href="categories.php">Cancel</a><?php endif; ?>
            </form>
        </div>

        <div class="panel">
            <h3>All categories</h3>
            <div class="table-wrap" style="border:none">
                <table class="data">
                    <thead><tr><th>#</th><th>Name</th><th>Products</th><th></th></tr></thead>
                    <tbody>
                        <?php while($c = $cats->fetch_assoc()): ?>
                            <tr>
                                <td><?= (int)$c['category_id'] ?></td>
                                <td><?= e($c['category_name']) ?></td>
                                <td><?= (int)$c['product_count'] ?></td>
                                <td>
                                    <a class="btn btn-ghost btn-sm" href="?action=edit&id=<?= (int)$c['category_id'] ?>"><i class="fa-solid fa-pen"></i></a>
                                    <a class="btn btn-danger btn-sm" href="?action=delete&id=<?= (int)$c['category_id'] ?>" onclick="return confirm('Delete this category?')"><i class="fa-solid fa-trash"></i></a>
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
