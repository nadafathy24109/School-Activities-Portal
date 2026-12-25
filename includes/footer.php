<?php if (!empty($adminLayout)): ?>
    </div>
    <footer class="admin-footer">CampusConnect Admin <span>•</span> School Activities Portal</footer>
  </main>
</div>
<?php else: ?>
<footer class="site-footer">
  <div class="container py-5"><div class="row g-4 align-items-center">
    <div class="col-md-7"><a class="brand brand-footer" href="index.php"><span class="brand-mark"><i class="bi bi-mortarboard-fill"></i></span><span>Campus<span class="brand-light">Connect</span><small>SCHOOL ACTIVITIES PORTAL</small></span></a><p class="footer-note mt-3 mb-0">A place to discover what is happening, get involved and celebrate our school community.</p></div>
    <div class="col-md-5 text-md-end"><a href="index.php">Home</a><a href="activities.php">Activities</a><a href="about.php">About</a><p class="copyright mt-4 mb-0">© <?= date('Y') ?> CampusConnect.By Nada Fathy.</p></div>
  </div></div>
</footer>
<?php endif; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= $assetPrefix ?? (!empty($adminLayout) ? '../' : '') ?>assets/js/app.js"></script>
</body>
</html>
