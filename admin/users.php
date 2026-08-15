<?php
$page_title = 'Manage Users';
include __DIR__ . '/../includes/db.php';
include __DIR__ . '/../includes/admin_check.php';
include __DIR__ . '/_sidebar.php';

$flash = '';
$flash_type = 'success';

// Toggle role
if (($_GET['action'] ?? '') === 'role' && isset($_GET['id'])) {
    $id   = (int)$_GET['id'];
    $new  = ($_GET['to'] ?? '') === 'admin' ? 'admin' : 'customer';
    if ($id === (int)$_SESSION['user_id']) {
        $flash = "You cannot change your own role."; $flash_type = 'error';
    } else {
        $stmt = $conn->prepare("UPDATE users SET role=? WHERE user_id=?");
        $stmt->bind_param("si", $new, $id);
        $stmt->execute();
        $flash = "Role updated.";
    }
}

if (($_GET['action'] ?? '') === 'delete' && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    if ($id === (int)$_SESSION['user_id']) {
        $flash = "You cannot delete your own account here."; $flash_type = 'error';
    } else {
        $stmt = $conn->prepare("DELETE FROM users WHERE user_id=?");
        $stmt->bind_param("i", $id);
        if ($stmt->execute()) $flash = "User deleted.";
        else { $flash = "Could not delete user."; $flash_type='error'; }
    }
}

$users = $conn->query("SELECT * FROM users ORDER BY user_id DESC");

include __DIR__ . '/../includes/header.php';
?>

<div class="container">
<div class="admin-shell">
    <?= admin_sidebar('users') ?>
    <div>
        <div class="section-head" style="margin-top:0"><h1 style="margin:0">Users</h1></div>

        <?php if ($flash): ?><div class="alert alert-<?= $flash_type==='error'?'error':'success' ?>"><?= e($flash) ?></div><?php endif; ?>

        <div class="panel">
            <div class="table-wrap" style="border:none">
                <table class="data">
                    <thead><tr><th>#</th><th>Username</th><th>Email</th><th>Contact</th><th>Gender</th><th>Role</th><th>Joined</th><th></th></tr></thead>
                    <tbody>
                        <?php while($u = $users->fetch_assoc()): ?>
                            <tr>
                                <td><?= (int)$u['user_id'] ?></td>
                                <td><?= e($u['username']) ?></td>
                                <td><?= e($u['email']) ?></td>
                                <td><?= e($u['contact']) ?></td>
                                <td><?= e($u['gender']) ?></td>
                                <td>
                                    <span class="pill <?= $u['role']==='admin' ? 'pill-shipped' : 'pill-pending' ?>"><?= e($u['role']) ?></span>
                                </td>
                                <td><?= e(date('d M Y', strtotime($u['created_at']))) ?></td>
                                <td>
                                    <?php if ($u['role'] === 'customer'): ?>
                                        <a class="btn btn-ghost btn-sm" href="?action=role&id=<?= (int)$u['user_id'] ?>&to=admin" onclick="return confirm('Make this user an admin?')">Make admin</a>
                                    <?php else: ?>
                                        <a class="btn btn-ghost btn-sm" href="?action=role&id=<?= (int)$u['user_id'] ?>&to=customer" onclick="return confirm('Demote to customer?')">Demote</a>
                                    <?php endif; ?>
                                    <a class="btn btn-danger btn-sm" href="?action=delete&id=<?= (int)$u['user_id'] ?>" onclick="return confirm('Delete this user and ALL their orders?')"><i class="fa-solid fa-trash"></i></a>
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
