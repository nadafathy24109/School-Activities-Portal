<?php
require_once 'config.php';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$stmt = $pdo->prepare("SELECT p.*,c.name AS category_name FROM posts p JOIN categories c ON c.id=p.category_id WHERE p.id=? AND p.status='published'");
$stmt->execute([$id]);
$post = $stmt->fetch();
if (!$post) {
    http_response_code(404);
    $pageTitle = 'Not found';
    require 'includes/header.php';
    echo '<div class="container section-pad text-center"><h1>Activity not found</h1><a href="activities.php">Back to activities</a></div>';
    require 'includes/footer.php';
    exit;
}
$pageTitle = $post['title'];
require 'includes/header.php';
?>
<section class="detail-hero">
    <div class="container"><a href="activities.php" class="back-link"><i class="bi bi-arrow-left"></i> All activities</a>
        <div class="detail-heading"><span class="category-pill static-pill"><?= e($post['category_name']) ?></span>
            <h1><?= e($post['title']) ?></h1>
            <div class="meta-line light-meta"><span><i class="bi bi-calendar3"></i> <?= date('F j, Y', strtotime($post['created_at'])) ?></span><span><i class="bi bi-book"></i> School update</span></div>
        </div>
    </div>
</section>
<article class="container article-wrap">
    <div class="article-cover"><?php if ($post['image']): ?><img src="<?= e($post['image']) ?>" alt="<?= e($post['title']) ?>"><?php else: ?><div class="image-placeholder"><i class="bi bi-stars"></i><span>CAMPUS MOMENTS</span></div><?php endif; ?></div>
    <div class="article-content">
        <p class="article-lead"><?= e($post['excerpt'] ?: mb_strimwidth(strip_tags($post['content']), 0, 170, '…')) ?></p>
        <div class="article-text"><?= nl2br(e($post['content'])) ?></div>
        <div class="article-bottom"><span>Shared by CampusConnect</span><a href="activities.php" class="text-link">Discover more <i class="bi bi-arrow-right"></i></a></div>
    </div>
</article>
<?php require 'includes/footer.php'; ?>