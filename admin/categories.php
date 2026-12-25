<?php
require_once '../config.php';
$adminLayout = true;
$errors = [];
$editing = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = $_POST['action'] ?? '';
    if ($action === 'save') {
        $id = (int)($_POST['id'] ?? 0);
        $name = trim($_POST['name'] ?? '');
        $description = trim($_POST['description'] ?? '');
        if ($name === '') $errors[] = 'Category name is required.';
        if (!$errors) {
            if ($id) {
                $s = $pdo->prepare("UPDATE categories SET name=?,description=? WHERE id=?");
                $s->execute([$name, $description, $id]);
                set_flash('success', 'Category updated.');
            } else {
                $s = $pdo->prepare("INSERT INTO categories(name,description) VALUES(?,?)");
                $s->execute([$name, $description]);
                set_flash('success', 'Category added.');
            }
            redirect('categories.php');
        }
    } elseif ($action === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        $count = $pdo->prepare("SELECT COUNT(*) FROM posts WHERE category_id=?");
        $count->execute([$id]);
        if ($count->fetchColumn() > 0) {
            set_flash('warning', 'This category contains posts. Move or delete those posts before deleting the category.');
        } else {
            $s = $pdo->prepare("DELETE FROM categories WHERE id=?");
            $s->execute([$id]);
            set_flash('success', 'Category deleted.');
        }
        redirect('categories.php');
    }
}
if (isset($_GET['edit'])) {
    $s = $pdo->prepare("SELECT * FROM categories WHERE id=?");
    $s->execute([(int)$_GET['edit']]);
    $editing = $s->fetch();
}
$categories = $pdo->query("SELECT c.*,COUNT(p.id) post_count FROM categories c LEFT JOIN posts p ON p.category_id=c.id GROUP BY c.id ORDER BY c.name")->fetchAll();
$pageTitle = 'Categories';
$pageHeading = 'Categories';
require '../includes/header.php';
?>
<div class="row g-4">
    <div class="col-lg-5">
        <div class="form-panel">
            <div class="panel-heading">
                <div>
                    <h3><?= $editing ? 'Edit category' : 'Add category' ?></h3>
                    <p>Organize your school content.</p>
                </div>
            </div><?php if ($errors): ?><div class="alert alert-danger"><?php foreach ($errors as $error) echo e($error) . '<br>'; ?></div><?php endif; ?><form method="post"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="save"><input type="hidden" name="id" value="<?= (int)($editing['id'] ?? 0) ?>"><label class="form-label">Category name *</label><input class="form-control mb-3" name="name" required maxlength="80" value="<?= e($editing['name'] ?? ($_POST['name'] ?? '')) ?>" placeholder="e.g. Sports"><label class="form-label">Description</label><textarea class="form-control" name="description" rows="4" placeholder="Short category description..."><?= e($editing['description'] ?? ($_POST['description'] ?? '')) ?></textarea><button class="btn btn-primary rounded-pill w-100 mt-4"><?= $editing ? 'Update category' : 'Add category' ?> <i class="bi bi-check2 ms-1"></i></button><?php if ($editing): ?><a href="categories.php" class="btn btn-light rounded-pill w-100 mt-2">Cancel edit</a><?php endif; ?></form>
        </div>
    </div>
    <div class="col-lg-7">
        <div class="panel-card">
            <div class="panel-heading">
                <div>
                    <h3>All categories</h3>
                    <p><?= count($categories) ?> category record(s)</p>
                </div>
            </div>
            <div class="category-admin-list"><?php foreach ($categories as $c): ?><div class="category-admin-item"><span class="category-admin-icon"><i class="bi bi-tag"></i></span>
                        <div class="flex-grow-1"><b><?= e($c['name']) ?></b><small><?= e($c['description'] ?? '') ?></small><span class="category-count"><?= (int)$c['post_count'] ?> posts</span></div><a class="table-action" href="categories.php?edit=<?= (int)$c['id'] ?>" title="Edit"><i class="bi bi-pencil"></i></a>
                        <form method="post" onsubmit="return confirm('Delete this category?')"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$c['id'] ?>"><button class="table-action danger" title="Delete"><i class="bi bi-trash"></i></button></form>
                    </div><?php endforeach; ?></div>
        </div>
    </div>
</div>
<?php require '../includes/footer.php'; ?>