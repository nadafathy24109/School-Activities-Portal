<?php
require_once 'config.php';
$pageTitle = 'Activities';
$categories = $pdo->query("SELECT * FROM categories ORDER BY name")->fetchAll();
$search = trim($_GET['q'] ?? '');
$categoryId = filter_input(INPUT_GET, 'category', FILTER_VALIDATE_INT) ?: 0;
$sql = "SELECT p.*, c.name AS category_name FROM posts p JOIN categories c ON c.id=p.category_id WHERE p.status='published'";
$params = [];
if ($search !== '') { $sql .= " AND (p.title LIKE ? OR p.content LIKE ?)"; $params[]="%$search%"; $params[]="%$search%"; }
if ($categoryId > 0) { $sql .= " AND p.category_id=?"; $params[]=$categoryId; }
$sql .= " ORDER BY p.created_at DESC";
$stmt=$pdo->prepare($sql); $stmt->execute($params); $posts=$stmt->fetchAll();
require 'includes/header.php';
?>
<section class="page-hero"><div class="container"><span class="eyebrow">EXPLORE CAMPUS LIFE</span><h1>All <span>activities</span></h1><p>Find the events, stories and opportunities that interest you.</p></div></section>
<section class="section-pad"><div class="container">
<form class="filter-bar mb-4" method="get"><div class="search-box"><i class="bi bi-search"></i><input type="search" name="q" value="<?= e($search) ?>" placeholder="Search activities and news..."></div><select name="category" class="form-select"><option value="0">All categories</option><?php foreach($categories as $c): ?><option value="<?= (int)$c['id'] ?>" <?= $categoryId===(int)$c['id']?'selected':'' ?>><?= e($c['name']) ?></option><?php endforeach; ?></select><button class="btn btn-primary rounded-pill px-4">Search</button></form>
<div class="d-flex justify-content-between align-items-center mb-4"><p class="text-muted mb-0"><?= count($posts) ?> result(s) found</p><?php if($search || $categoryId): ?><a href="activities.php" class="text-link">Clear filters</a><?php endif; ?></div>
<div class="row g-4">
<?php foreach($posts as $post): ?><div class="col-md-6 col-lg-4"><article class="activity-card h-100"><a class="activity-image" href="activity.php?id=<?= (int)$post['id'] ?>"><?php if($post['image']): ?><img src="<?= e($post['image']) ?>" alt="<?= e($post['title']) ?>"><?php else: ?><div class="image-placeholder"><i class="bi bi-stars"></i><span>CAMPUS MOMENTS</span></div><?php endif; ?><span class="category-pill"><?= e($post['category_name']) ?></span></a><div class="activity-body"><div class="meta-line"><span><i class="bi bi-calendar3"></i> <?= date('M j, Y',strtotime($post['created_at'])) ?></span></div><h3><a href="activity.php?id=<?= (int)$post['id'] ?>"><?= e($post['title']) ?></a></h3><p><?= e(mb_strimwidth(strip_tags($post['content']),0,120,'…')) ?></p><a class="card-link" href="activity.php?id=<?= (int)$post['id'] ?>">Read story <i class="bi bi-arrow-right"></i></a></div></article></div><?php endforeach; ?>
<?php if(!$posts): ?><div class="col-12"><div class="empty-state"><i class="bi bi-search"></i><h3>No activities found</h3><p>Try another keyword or category.</p><a href="activities.php" class="btn btn-outline-primary rounded-pill">Show all activities</a></div></div><?php endif; ?>
</div></div></section>
<?php require 'includes/footer.php'; ?>
