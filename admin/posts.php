<?php
require_once '../config.php';
$adminLayout = true;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete') {
    verify_csrf();
    $id = (int)($_POST['id'] ?? 0);
    $stmt = $pdo->prepare("DELETE FROM posts WHERE id=?");
    $stmt->execute([$id]);
    set_flash('success', 'Activity deleted successfully.');
    redirect('posts.php');
}
$pageTitle = 'Activities';
$pageHeading = 'Activities';
$q = trim($_GET['q'] ?? '');
$sql = "SELECT p.*,c.name category_name FROM posts p JOIN categories c ON c.id=p.category_id";
$params = [];
if ($q !== '') {
    $sql .= " WHERE p.title LIKE ? OR c.name LIKE ?";
    $params = ["%$q%", "%$q%"];
}
$sql .= " ORDER BY p.created_at DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$posts = $stmt->fetchAll();
require '../includes/header.php';
?>
<div class="panel-card">
    <div class="panel-heading flex-wrap">
        <div>
            <h3>All activities</h3>
            <p>Create, update, publish or remove school posts.</p>
        </div><a href="post_form.php" class="btn btn-primary rounded-pill px-4"><i class="bi bi-plus-lg me-2"></i>Add activity</a>
    </div>
    <form class="admin-search mb-3" method="get"><i class="bi bi-search"></i><input name="q" value="<?= e($q) ?>" placeholder="Search by title or category"><button class="btn btn-outline-primary rounded-pill px-3">Search</button></form>
    <div class="table-responsive">
        <table class="table admin-table align-middle">
            <thead>
                <tr>
                    <th>Activity</th>
                    <th>Category</th>
                    <th>Status</th>
                    <th>Created</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($posts as $p): ?><tr>
                        <td>
                            <div class="post-cell"><?php if ($p['image']): ?><img src="../<?= e($p['image']) ?>" alt=""><?php else: ?><span class="post-thumb"><i class="bi bi-image"></i></span><?php endif; ?><b><?= e($p['title']) ?></b></div>
                        </td>
                        <td><?= e($p['category_name']) ?></td>
                        <td><span class="status-badge <?= $p['status'] ?>"><?= ucfirst($p['status']) ?></span></td>
                        <td><?= date('M j, Y', strtotime($p['created_at'])) ?></td>
                        <td class="text-end"><a class="table-action" title="Edit" href="post_form.php?id=<?= (int)$p['id'] ?>"><i class="bi bi-pencil"></i></a>
                            <form method="post" class="d-inline" onsubmit="return confirm('Delete this activity permanently?')"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$p['id'] ?>"><button class="table-action danger" title="Delete"><i class="bi bi-trash"></i></button></form>
                        </td>
                    </tr><?php endforeach; ?>
                <?php if (!$posts): ?><tr>
                        <td colspan="5" class="text-center text-muted py-5">No activities match your search.</td>
                    </tr><?php endif; ?>
            </tbody>
        </table>
    </div>
    <div class="table-foot"><?= count($posts) ?> activity record(s)</div>
</div>
<?php require '../includes/footer.php'; ?>