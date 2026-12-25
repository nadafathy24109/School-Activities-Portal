<?php
require_once 'config.php';
$pageTitle = 'Home';
$categories = $pdo->query("SELECT c.*, COUNT(p.id) AS post_count FROM categories c LEFT JOIN posts p ON p.category_id=c.id GROUP BY c.id ORDER BY c.name")->fetchAll();
$posts = $pdo->query("SELECT p.*, c.name AS category_name FROM posts p JOIN categories c ON c.id=p.category_id WHERE p.status='published' ORDER BY p.created_at DESC LIMIT 6")->fetchAll();
$total = (int)$pdo->query("SELECT COUNT(*) FROM posts WHERE status='published'")->fetchColumn();
require 'includes/header.php';
?>
<section class="hero-section">
  <div class="hero-orb orb-one"></div>
  <div class="hero-orb orb-two"></div>
  <div class="container position-relative">
    <div class="row align-items-center min-vh-hero">
      <div class="col-lg-7 py-5">
        <span class="hero-kicker"><i class="bi bi-stars me-2"></i>YOUR SCHOOL, YOUR MOMENTS</span>
        <h1>Make every school day <span>count.</span></h1>
        <p class="hero-copy">Discover events, explore student activities and be part of the moments that bring our school community together.</p>
        <div class="d-flex flex-wrap gap-3 mt-4"><a href="activities.php" class="btn btn-light btn-lg rounded-pill px-4">Explore activities <i class="bi bi-arrow-right ms-2"></i></a><a href="#latest" class="btn btn-outline-light btn-lg rounded-pill px-4">What's new</a></div>
        <div class="hero-proof mt-5">
          <div class="proof-avatars"><span>✦</span><span>✧</span><span>●</span></div>
          <div><b><?= $total ?>+ published posts</b><small>News and activities from our campus</small></div>
        </div>
      </div>
      <div class="col-lg-5 d-none d-lg-block">
        <div class="hero-art">
          <div class="art-card art-card-main">
            <div class="art-icon"><i class="bi bi-lightbulb-fill"></i></div><span class="art-tag">IDEAS IN ACTION</span>
            <h3>Learn. Create.<br>Connect.</h3>
            <p>Every interest has a place here.</p>
            <div class="art-lines"><i></i><i></i><i></i></div>
          </div>
          <div class="floating-note note-top"><i class="bi bi-calendar2-check"></i><span><b>Stay in the loop</b><small>Never miss an event</small></span></div>
          <div class="floating-note note-bottom"><i class="bi bi-people-fill"></i><span><b>Get involved</b><small>Find your community</small></span></div>
          <div class="art-spark spark-a">✦</div>
          <div class="art-spark spark-b">✧</div>
        </div>
      </div>
    </div>
  </div>
</section>
<section class="quick-stats">
  <div class="container">
    <div class="row g-3">
      <div class="col-6 col-md-3">
        <div class="stat-mini"><i class="bi bi-calendar2-week"></i>
          <div><b><?= $total ?></b><small>Published posts</small></div>
        </div>
      </div>
      <div class="col-6 col-md-3">
        <div class="stat-mini"><i class="bi bi-tags"></i>
          <div><b><?= count($categories) ?></b><small>Categories</small></div>
        </div>
      </div>
      <div class="col-6 col-md-3">
        <div class="stat-mini"><i class="bi bi-lightning-charge"></i>
          <div><b>Active</b><small>School community</small></div>
        </div>
      </div>
      <div class="col-6 col-md-3">
        <div class="stat-mini"><i class="bi bi-heart"></i>
          <div><b>All welcome</b><small>Every student</small></div>
        </div>
      </div>
    </div>
  </div>
</section>
<section class="section-pad" id="latest">
  <div class="container">
    <div class="section-heading">
      <div><span class="eyebrow">CAMPUS HIGHLIGHTS</span>
        <h2>What's happening <span>around school?</span></h2>
        <p>Fresh updates, events and opportunities picked for you.</p>
      </div><a class="text-link" href="activities.php">View all activities <i class="bi bi-arrow-up-right"></i></a>
    </div>
    <div class="row g-4">
      <?php foreach ($posts as $post): ?>
        <div class="col-md-6 col-lg-4">
          <article class="activity-card h-100">
            <a class="activity-image" href="activity.php?id=<?= (int)$post['id'] ?>">
              <?php if (!empty($post['image'])): ?><img src="<?= e($post['image']) ?>" alt="<?= e($post['title']) ?>"><?php else: ?><div class="image-placeholder"><i class="bi bi-stars"></i><span>CAMPUS MOMENTS</span></div><?php endif; ?>
              <span class="category-pill"><?= e($post['category_name']) ?></span>
            </a>
            <div class="activity-body">
              <div class="meta-line"><span><i class="bi bi-calendar3"></i> <?= date('M j, Y', strtotime($post['created_at'])) ?></span><span><i class="bi bi-clock"></i> 3 min read</span></div>
              <h3><a href="activity.php?id=<?= (int)$post['id'] ?>"><?= e($post['title']) ?></a></h3>
              <p><?= e(mb_strimwidth(strip_tags($post['content']), 0, 112, '…')) ?></p><a class="card-link" href="activity.php?id=<?= (int)$post['id'] ?>">Read story <i class="bi bi-arrow-right"></i></a>
            </div>
          </article>
        </div>
      <?php endforeach; ?>
      <?php if (!$posts): ?><div class="col-12">
          <div class="empty-state"><i class="bi bi-journal-richtext"></i>
            <h3>New stories are on the way</h3>
            <p>Check back soon for school activities and updates.</p>
          </div>
        </div><?php endif; ?>
    </div>
  </div>
</section>
<section class="category-section section-pad">
  <div class="container">
    <div class="section-heading">
      <div><span class="eyebrow">FIND YOUR INTEREST</span>
        <h2>Explore by <span>category</span></h2>
        <p>There is always something happening on campus.</p>
      </div>
    </div>
    <div class="row g-3">
      <?php $icons = ['bi-trophy' => '#fff0d8', 'bi-palette' => '#f0eaff', 'bi-cpu' => '#e4f4ff', 'bi-megaphone' => '#e6f7ef', 'bi-music-note-beamed' => '#ffe9ef'];
      $i = 0;
      foreach ($categories as $cat): $icon = array_keys($icons)[$i % count($icons)];
        $bg = array_values($icons)[$i % count($icons)];
        $i++; ?>
        <div class="col-6 col-lg-3"><a class="category-tile" href="activities.php?category=<?= (int)$cat['id'] ?>"><span class="category-icon" style="background:<?= $bg ?>"><i class="bi <?= $icon ?>"></i></span><span><b><?= e($cat['name']) ?></b><small><?= (int)$cat['post_count'] ?> posts</small></span><i class="bi bi-arrow-up-right ms-auto"></i></a></div>
      <?php endforeach; ?>
      <?php if (!$categories): ?><div class="col-12 text-muted">Categories will appear here once added by the administrator.</div><?php endif; ?>
    </div>
  </div>
</section>
<section class="join-banner">
  <div class="container">
    <div class="join-inner">
      <div><span class="eyebrow text-white-50">BE PART OF IT</span>
        <h2>Your next great school memory starts here.</h2>
        <p>Explore what's coming up and find something that inspires you.</p>
      </div><a href="activities.php" class="btn btn-light rounded-pill px-4">Explore now <i class="bi bi-arrow-right ms-2"></i></a>
    </div>
  </div>
</section>
<?php require 'includes/footer.php'; ?>