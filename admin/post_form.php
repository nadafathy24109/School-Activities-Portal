<?php
require_once '../config.php';
$adminLayout = true;
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT) ?: 0;
$post = ['title' => '', 'excerpt' => '', 'content' => '', 'category_id' => '', 'status' => 'published', 'image' => ''];
if ($id) {
    $s = $pdo->prepare("SELECT * FROM posts WHERE id=?");
    $s->execute([$id]);
    $found = $s->fetch();
    if (!$found) {
        set_flash('danger', 'Activity not found.');
        redirect('posts.php');
    }
    $post = $found;
}
$categories = $pdo->query("SELECT * FROM categories ORDER BY name")->fetchAll();
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $title = trim($_POST['title'] ?? '');
    $excerpt = trim($_POST['excerpt'] ?? '');
    $content = trim($_POST['content'] ?? '');
    $categoryId = (int)($_POST['category_id'] ?? 0);
    $status = $_POST['status'] ?? 'draft';
    $image = trim($_POST['image'] ?? '');
    if ($title === '') $errors[] = 'Title is required.';
    if ($content === '') $errors[] = 'Content is required.';
    if (!in_array($status, ['published', 'draft'], true)) $errors[] = 'Choose a valid status.';
    $validCat = $pdo->prepare("SELECT COUNT(*) FROM categories WHERE id=?");
    $validCat->execute([$categoryId]);
    if (!$validCat->fetchColumn()) $errors[] = 'Choose a valid category.';
    if ($image !== '' && !preg_match('~^(https?://|assets/images/)~i', $image)) $errors[] = 'Image must be a web URL or a path inside assets/images/.';
    if (!$errors) {
        if ($id) {
            $s = $pdo->prepare("UPDATE posts SET title=?,excerpt=?,content=?,category_id=?,status=?,image=? WHERE id=?");
            $s->execute([$title, $excerpt, $content, $categoryId, $status, $image ?: null, $id]);
            set_flash('success', 'Activity updated successfully.');
        } else {
            $s = $pdo->prepare("INSERT INTO posts(title,excerpt,content,category_id,status,image) VALUES(?,?,?,?,?,?)");
            $s->execute([$title, $excerpt, $content, $categoryId, $status, $image ?: null]);
            set_flash('success', 'New activity created successfully.');
        }
        redirect('posts.php');
    }
    $post = array_merge($post, ['title' => $title, 'excerpt' => $excerpt, 'content' => $content, 'category_id' => $categoryId, 'status' => $status, 'image' => $image]);
}
$pageTitle = $id ? 'Edit activity' : 'Add activity';
$pageHeading = $pageTitle;
require '../includes/header.php';
?>
<div class="form-panel">
    <div class="panel-heading">
        <div>
            <h3><?= $id ? 'Update activity details' : 'Create a new activity' ?></h3>
            <p>Complete the information below and save your changes.</p>
        </div><a href="posts.php" class="btn btn-light rounded-pill"><i class="bi bi-arrow-left me-1"></i> Back</a>
    </div>
    <?php if ($errors): ?><div class="alert alert-danger"><b>Please fix the following:</b>
            <ul class="mb-0"><?php foreach ($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?></ul>
        </div><?php endif; ?>
    <form method="post"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
        <div class="row g-3">
            <div class="col-lg-8"><label class="form-label">Activity title *</label><input class="form-control" name="title" maxlength="180" value="<?= e($post['title']) ?>" required placeholder="e.g. Annual Science Fair"><label class="form-label mt-3">Short description</label><textarea class="form-control" name="excerpt" rows="2" maxlength="300" placeholder="A short introduction for the activity card..."><?= e($post['excerpt']) ?></textarea><label class="form-label mt-3">Full content *</label><textarea class="form-control content-area" name="content" rows="10" required placeholder="Write the full activity details..."><?= e($post['content']) ?></textarea></div>
            <div class="col-lg-4">
                <div class="form-side-card"><label class="form-label">Category *</label><select class="form-select" name="category_id" required>
                        <option value="">Choose category</option><?php foreach ($categories as $c): ?><option value="<?= (int)$c['id'] ?>" <?= (int)$post['category_id'] === (int)$c['id'] ? 'selected' : '' ?>><?= e($c['name']) ?></option><?php endforeach; ?>
                    </select><label class="form-label mt-3">Publication status</label><select class="form-select" name="status">
                        <option value="published" <?= $post['status'] === 'published' ? 'selected' : '' ?>>Published</option>
                        <option value="draft" <?= $post['status'] === 'draft' ? 'selected' : '' ?>>Draft</option>
                    </select><label class="form-label mt-3">Image URL or local path</label><input class="form-control" name="image" value="<?= e($post['image']) ?>" placeholder="https://... or assets/images/..."><small class="form-hint">Optional. Use a public image URL or a file stored inside assets/images/.</small>
                    <div class="form-actions"><button class="btn btn-primary rounded-pill w-100"><?= $id ? 'Save changes' : 'Create activity' ?> <i class="bi bi-check2 ms-1"></i></button><a href="posts.php" class="btn btn-light rounded-pill w-100 mt-2">Cancel</a></div>
                </div>
            </div>
        </div>
    </form>
</div>
<?php require '../includes/footer.php'; ?>