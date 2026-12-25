<?php
require_once '../config.php';
$adminLayout = true;
$pageTitle = 'Dashboard';
$pageHeading = 'Dashboard';
$stats = [
    'posts' => (int)$pdo->query("SELECT COUNT(*) FROM posts")->fetchColumn(),
    'published' => (int)$pdo->query("SELECT COUNT(*) FROM posts WHERE status='published'")->fetchColumn(),
    'drafts' => (int)$pdo->query("SELECT COUNT(*) FROM posts WHERE status='draft'")->fetchColumn(),
    'categories' => (int)$pdo->query("SELECT COUNT(*) FROM categories")->fetchColumn()
];
$recent = $pdo->query("SELECT p.id,p.title,p.status,p.created_at,c.name category_name FROM posts p JOIN categories c ON c.id=p.category_id ORDER BY p.created_at DESC LIMIT 6")->fetchAll();
require '../includes/header.php';
?>
<div class="welcome-strip">
    <div><span class="eyebrow">YOUR SCHOOL WORKSPACE</span>
        <h2>Welcome to your dashboard <span>✦</span></h2>
        <p>Manage school activities, organize categories and keep your school community updated.</p>
    </div><a href="post_form.php" class="btn btn-primary rounded-pill px-4"><i class="bi bi-plus-lg me-2"></i>Add new activity</a>
</div>
<div class="row g-3 mb-4">
    <?php $cards = [['Total posts', $stats['posts'], 'bi-file-earmark-text', 'blue'], ['Published', $stats['published'], 'bi-check-circle', 'green'], ['Drafts', $stats['drafts'], 'bi-pencil-square', 'orange'], ['Categories', $stats['categories'], 'bi-tags', 'purple']];
    foreach ($cards as $card): ?>
        <div class="col-6 col-xl-3">
            <div class="dashboard-stat"><span class="dash-icon <?= $card[3] ?>"><i class="bi <?= $card[2] ?>"></i></span>
                <div><small><?= $card[0] ?></small><strong><?= $card[1] ?></strong><span class="stat-caption">Across the portal</span></div>
            </div>
        </div>
    <?php endforeach; ?>
</div>
<div class="row g-4">
    <div class="col-xl-8">
        <div class="panel-card">
            <div class="panel-heading">
                <div>
                    <h3>Recent activities</h3>
                    <p>A quick look at the latest school updates</p>
                </div><a href="posts.php" class="text-link">View all <i class="bi bi-arrow-right"></i></a>
            </div>
            <div class="table-responsive">
                <table class="table admin-table align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Activity</th>
                            <th>Category</th>
                            <th>Date</th>
                            <th>Status</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody><?php foreach ($recent as $r): ?><tr>
                                <td><b><?= e($r['title']) ?></b></td>
                                <td><?= e($r['category_name']) ?></td>
                                <td><?= date('M j, Y', strtotime($r['created_at'])) ?></td>
                                <td><span class="status-badge <?= $r['status'] ?>"><?= ucfirst($r['status']) ?></span></td>
                                <td><a class="table-action" href="post_form.php?id=<?= (int)$r['id'] ?>"><i class="bi bi-pencil"></i></a></td>
                            </tr><?php endforeach; ?><?php if (!$recent): ?><tr>
                                <td colspan="5" class="text-center text-muted py-4">No activities yet. Add your first post.</td>
                            </tr><?php endif; ?></tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-xl-4">
        <div class="panel-card shortcuts">
            <div class="panel-heading">
                <div>
                    <h3>Quick actions</h3>
                    <p>Common tasks</p>
                </div>
            </div><a href="post_form.php"><span class="shortcut-icon blue"><i class="bi bi-plus-circle"></i></span><span><b>Create activity</b><small>Add a new school post</small></span><i class="bi bi-chevron-right ms-auto"></i></a><a href="posts.php"><span class="shortcut-icon green"><i class="bi bi-card-list"></i></span><span><b>Manage activities</b><small>Edit or delete posts</small></span><i class="bi bi-chevron-right ms-auto"></i></a><a href="categories.php"><span class="shortcut-icon purple"><i class="bi bi-tags"></i></span><span><b>Manage categories</b><small>Add or update categories</small></span><i class="bi bi-chevron-right ms-auto"></i></a>
        </div>
    </div>
</div>
<?php require '../includes/footer.php'; ?>