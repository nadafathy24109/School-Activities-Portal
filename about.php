<?php
require_once 'config.php';
$pageTitle = 'About';
require 'includes/header.php';
?>
<section class="page-hero">
    <div class="container"><span class="eyebrow">ABOUT THE PORTAL</span>
        <h1>One campus. <span>Many stories.</span></h1>
        <p>CampusConnect brings school updates and student activities together in one simple place.</p>
    </div>
</section>
<section class="section-pad">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <div class="about-illustration"><i class="bi bi-mortarboard-fill"></i><span>LEARN</span><span>CREATE</span><span>CONNECT</span></div>
            </div>
            <div class="col-lg-6"><span class="eyebrow">OUR PURPOSE</span>
                <h2 class="display-6 fw-bold mb-3">Helping students stay connected to campus life.</h2>
                <p class="text-secondary lh-lg">The School Activities Portal is a dynamic website designed to share school news, events and activities. Visitors can browse published posts, explore categories and read full activity details.</p>
                <p class="text-secondary lh-lg">The administration area helps an authorized administrator manage categories and posts through a simple content management system.</p><a href="activities.php" class="btn btn-primary rounded-pill px-4 mt-2">Explore activities</a>
            </div>
        </div>
    </div>
</section>
<?php require 'includes/footer.php'; ?>