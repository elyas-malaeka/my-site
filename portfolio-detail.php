<?php 
include 'include/db.php';

// دریافت ID از URL
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// بررسی معتبر بودن ID
if ($id <= 0) {
    header('Location: portfolio.php');
    exit;
}

// دریافت پروژه با ID
$project = getPortfolioById($id);

// اگر پروژه پیدا نشد
if (!$project) {
    echo "<div style='background:#fee;color:#c33;padding:40px;text-align:center;font-family:tahoma;direction:rtl;'>
          <h2>⚠️ پروژه پیدا نشد</h2>
          <p>پروژه با شناسه $id یافت نشد یا منتشر نشده است.</p>
          <p><a href='portfolio.php' style='color:#667eea;'>بازگشت به پورتفولیو</a></p>
          </div>";
    exit;
}

include 'include/head.php';

// Get related projects
$relatedProjects = getPortfolioItems($project['category'], 3);

// Category names
$categoryNames = [
    'web-development' => 'توسعه وب',
    'ui-design' => 'طراحی UI/UX',
    'graphic-design' => 'طراحی گرافیک',
    'wordpress' => 'وردپرس',
    'php-development' => 'برنامه‌نویسی PHP'
];
?>
<style>
/* Portfolio Detail Page */

/* Back Button */
.back-button {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  color: var(--light-black);
  text-decoration: none;
  font-size: 14px;
  font-weight: 600;
  margin-bottom: 32px;
  transition: all 0.3s ease;
}

.back-button:hover {
  color: var(--primary);
  gap: 12px;
}

.back-button svg {
  width: 16px;
  height: 16px;
  stroke: currentColor;
}

/* Project Header */
.project-header {
  margin-bottom: 40px;
}

.project-category {
  font-size: 14px;
  font-weight: 600;
  color: var(--primary);
  margin-bottom: 16px;
  display: inline-block;
  background: rgba(102, 126, 234, 0.1);
  padding: 6px 16px;
  border-radius: 8px;
}

.project-header h1 {
  font-size: 36px;
  font-weight: 700;
  color: var(--black);
  margin-bottom: 16px;
  line-height: 1.3;
}

.project-meta {
  display: flex;
  gap: 24px;
  flex-wrap: wrap;
  margin-bottom: 24px;
}

.meta-item {
  display: flex;
  align-items: center;
  gap: 8px;
  font-size: 14px;
  color: var(--light-black);
}

.meta-item svg {
  width: 18px;
  height: 18px;
  stroke: var(--primary);
}

.meta-item strong {
  color: var(--black);
  font-weight: 600;
}

.project-description {
  font-size: 16px;
  line-height: 1.8;
  color: var(--light-black);
  margin-bottom: 32px;
}

/* Featured Image */
.project-featured-image {
  width: 100%;
  height: 450px;
  border-radius: 16px;
  overflow: hidden;
  margin-bottom: 40px;
  background: linear-gradient(135deg, #667eea, #764ba2);
  display: flex;
  align-items: center;
  justify-content: center;
}

.project-featured-image img {
  width: 100%;
  height: 100%;
  object-fit: cover;
}

/* Project Info Grid */
.project-info-grid {
  display: grid;
  grid-template-columns: 2fr 1fr;
  gap: 32px;
  margin-bottom: 48px;
}

/* Project Content */
.project-content {
  background: var(--background);
  padding: 32px;
  border-radius: 16px;
}

.project-content h2 {
  font-size: 24px;
  font-weight: 700;
  color: var(--black);
  margin-bottom: 20px;
}

.project-content p {
  font-size: 15px;
  line-height: 1.8;
  color: var(--light-black);
  margin-bottom: 16px;
}

/* Project Sidebar */
.project-sidebar {
  display: flex;
  flex-direction: column;
  gap: 24px;
}

.sidebar-card {
  background: var(--background);
  padding: 24px;
  border-radius: 16px;
}

.sidebar-card h3 {
  font-size: 16px;
  font-weight: 700;
  color: var(--black);
  margin-bottom: 16px;
  display: flex;
  align-items: center;
  gap: 8px;
}

.sidebar-card h3 svg {
  width: 20px;
  height: 20px;
  stroke: var(--primary);
}

.info-item {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 12px 0;
  border-bottom: 1px solid var(--border);
}

.info-item:last-child {
  border-bottom: none;
}

.info-label {
  font-size: 14px;
  color: var(--light-black);
}

.info-value {
  font-size: 14px;
  font-weight: 600;
  color: var(--black);
}

/* Technologies */
.tech-grid {
  display: grid;
  grid-template-columns: repeat(2, 1fr);
  gap: 10px;
}

.tech-item {
  background: var(--white);
  padding: 10px 14px;
  border-radius: 8px;
  font-size: 13px;
  font-weight: 600;
  color: var(--black);
  text-align: center;
}

/* Project Link Button */
.project-link-btn {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 10px;
  background: linear-gradient(135deg, #667eea, #764ba2);
  color: white;
  padding: 16px 24px;
  border-radius: 12px;
  text-decoration: none;
  font-weight: 600;
  font-size: 15px;
  transition: all 0.3s ease;
  margin-top: 16px;
}

.project-link-btn:hover {
  transform: translateY(-2px);
  box-shadow: 0 8px 24px rgba(102, 126, 234, 0.3);
  color: white;
}

.project-link-btn svg {
  width: 18px;
  height: 18px;
  stroke: white;
}

/* Related Projects */
.related-section {
  margin-top: 64px;
  padding-top: 48px;
  border-top: 2px solid var(--border);
}

.related-section h2 {
  font-size: 28px;
  font-weight: 700;
  color: var(--black);
  margin-bottom: 32px;
}

.related-grid {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 24px;
}

.related-item {
  background: var(--background);
  border-radius: 12px;
  overflow: hidden;
  transition: all 0.3s ease;
  text-decoration: none;
  display: block;
}

.related-item:hover {
  transform: translateY(-4px);
  box-shadow: 0 8px 24px rgba(102, 126, 234, 0.12);
}

.related-image {
  width: 100%;
  height: 180px;
  overflow: hidden;
  background: linear-gradient(135deg, #667eea, #764ba2);
}

.related-image img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  transition: transform 0.3s ease;
}

.related-item:hover .related-image img {
  transform: scale(1.08);
}

.related-content {
  padding: 20px;
}

.related-content h3 {
  font-size: 16px;
  font-weight: 600;
  color: var(--black);
  margin-bottom: 8px;
}

.related-content p {
  font-size: 13px;
  color: var(--light-black);
  line-height: 1.6;
}

/* Dark Mode */
.dark-theme .project-header h1,
.dark-theme .project-content h2,
.dark-theme .sidebar-card h3,
.dark-theme .meta-item strong,
.dark-theme .info-value,
.dark-theme .tech-item,
.dark-theme .related-section h2,
.dark-theme .related-content h3 {
  color: var(--dark-theme-white);
}

.dark-theme .project-description,
.dark-theme .project-content p,
.dark-theme .meta-item,
.dark-theme .info-label,
.dark-theme .related-content p {
  color: var(--dark-theme-light-white);
}

.dark-theme .project-content,
.dark-theme .sidebar-card,
.dark-theme .related-item {
  background: var(--dark-theme-black);
}

.dark-theme .tech-item {
  background: var(--dark-theme-bg);
}

.dark-theme .info-item {
  border-color: var(--dark-theme-border);
}

/* Responsive */
@media (max-width: 1024px) {
  .project-info-grid {
    grid-template-columns: 1fr;
  }
  
  .related-grid {
    grid-template-columns: repeat(2, 1fr);
  }
}

@media (max-width: 768px) {
  .project-header h1 {
    font-size: 28px;
  }
  
  .project-featured-image {
    height: 280px;
  }
  
  .project-content {
    padding: 24px;
  }
  
  .tech-grid {
    grid-template-columns: 1fr;
  }
  
  .related-grid {
    grid-template-columns: 1fr;
  }
}
</style>

<body>
  <div id="page-content">
    <?php include 'include/menu.php'; ?>

    <main>
      <section class="content-box-area mt-4">
        <div class="container">
          <div class="row g-4">
            <?php include 'include/main-card.php'; ?>
            
            <div class="col-xl-8">
              <div class="card content-box-card">
                <div class="card-body">
                  
                  <!-- Back Button -->
                  <a href="portfolio.php" class="back-button">
                    <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2">
                      <path d="M10 12l-6-6 6-6"/>
                    </svg>
                    بازگشت به پورتفولیو
                  </a>

                  <!-- Project Header -->
                  <div class="project-header">
                    <span class="project-category">
                      <?php 
                        $catDisplay = isset($categoryNames[$project['category']]) ? $categoryNames[$project['category']] : $project['category'];
                        echo htmlspecialchars($catDisplay); 
                      ?>
                    </span>
                    
                    <h1><?php echo htmlspecialchars($project['title']); ?></h1>
                    
                    <div class="project-meta">
                      <?php if ($project['client']): ?>
                        <div class="meta-item">
                          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                            <circle cx="9" cy="7" r="4"/>
                            <path d="M23 21v-2a4 4 0 0 0-3-3.87"/>
                            <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                          </svg>
                          <strong>کلاینت:</strong> <?php echo htmlspecialchars($project['client']); ?>
                        </div>
                      <?php endif; ?>
                      
                      <?php if ($project['project_date']): ?>
                        <div class="meta-item">
                          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
                            <line x1="16" y1="2" x2="16" y2="6"/>
                            <line x1="8" y1="2" x2="8" y2="6"/>
                            <line x1="3" y1="10" x2="21" y2="10"/>
                          </svg>
                          <strong>تاریخ:</strong> 
                          <?php 
                            $date = new DateTime($project['project_date']);
                            echo $date->format('F Y');
                          ?>
                        </div>
                      <?php endif; ?>
                      
                      <div class="meta-item">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                          <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                          <circle cx="12" cy="12" r="3"/>
                        </svg>
                        <strong>بازدید:</strong> <?php echo number_format($project['views']); ?>
                      </div>
                    </div>
                    
                    <p class="project-description"><?php echo nl2br(htmlspecialchars($project['description'])); ?></p>
                  </div>

                  <!-- Featured Image -->
                  <div class="project-featured-image">
                    <?php
                      $imagePath = 'assets/img/portfolio/' . $project['image'];
                      if (file_exists($imagePath)):
                    ?>
                      <img src="<?php echo $imagePath; ?>" alt="<?php echo htmlspecialchars($project['title']); ?>">
                    <?php else: ?>
                      <div style="width:100%;height:100%;display:flex;align-items:center;justify-content:center;background:linear-gradient(135deg, #667eea, #764ba2);color:white;font-size:96px;">
                        🎨
                      </div>
                    <?php endif; ?>
                  </div>

                  <!-- Project Info Grid -->
                  <div class="project-info-grid">
                    
                    <!-- Main Content -->
                    <div class="project-content">
                      <h2>درباره پروژه</h2>
                      <p>
                        این پروژه با هدف ارائه راه‌حلی کاربردی و مدرن طراحی و توسعه داده شده است. 
                        تمرکز اصلی در این پروژه بر روی تجربه کاربری بهینه، طراحی زیبا و کدنویسی تمیز بوده است.
                      </p>
                      <p>
                        از مرحله طراحی اولیه تا پیاده‌سازی نهایی، تمام جزئیات با دقت مورد توجه قرار گرفته 
                        تا محصولی باکیفیت و قابل اعتماد تحویل داده شود.
                      </p>
                    </div>

                    <!-- Sidebar -->
                    <div class="project-sidebar">
                      
                      <!-- Project Details -->
                      <div class="sidebar-card">
                        <h3>
                          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="12" cy="12" r="10"/>
                            <polyline points="12 6 12 12 16 14"/>
                          </svg>
                          جزئیات پروژه
                        </h3>
                        <div class="info-item">
                          <span class="info-label">دسته‌بندی</span>
                          <span class="info-value"><?php echo $catDisplay; ?></span>
                        </div>
                        <?php if ($project['client']): ?>
                          <div class="info-item">
                            <span class="info-label">کلاینت</span>
                            <span class="info-value"><?php echo htmlspecialchars($project['client']); ?></span>
                          </div>
                        <?php endif; ?>
                        <div class="info-item">
                          <span class="info-label">وضعیت</span>
                          <span class="info-value">تکمیل شده</span>
                        </div>
                      </div>

                      <!-- Technologies -->
                      <?php if ($project['technologies']): ?>
                        <div class="sidebar-card">
                          <h3>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                              <polygon points="12 2 2 7 12 12 22 7 12 2"/>
                              <polyline points="2 17 12 22 22 17"/>
                              <polyline points="2 12 12 17 22 12"/>
                            </svg>
                            تکنولوژی‌ها
                          </h3>
                          <div class="tech-grid">
                            <?php
                              $techs = explode(',', $project['technologies']);
                              foreach ($techs as $tech):
                            ?>
                              <div class="tech-item"><?php echo trim(htmlspecialchars($tech)); ?></div>
                            <?php endforeach; ?>
                          </div>
                        </div>
                      <?php endif; ?>

                      <!-- Project Link -->
                      <?php if ($project['project_url']): ?>
                        <div class="sidebar-card">
                          <a href="<?php echo htmlspecialchars($project['project_url']); ?>" 
                             target="_blank" 
                             class="project-link-btn">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                              <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/>
                              <polyline points="15 3 21 3 21 9"/>
                              <line x1="10" y1="14" x2="21" y2="3"/>
                            </svg>
                            مشاهده پروژه آنلاین
                          </a>
                        </div>
                      <?php endif; ?>

                    </div>
                  </div>

                  <!-- Related Projects -->
                  <?php if (count($relatedProjects) > 1): ?>
                    <div class="related-section">
                      <h2>پروژه‌های مرتبط</h2>
                      <div class="related-grid">
                        <?php 
                          $count = 0;
                          foreach ($relatedProjects as $related): 
                            if ($related['slug'] === $project['slug']) continue;
                            if ($count >= 3) break;
                            $count++;
                        ?>
                          <a href="portfolio-detail.php?id=<?php echo $related['id']; ?>" class="related-item">
                            <div class="related-image">
                              <?php
                                $relatedImage = 'assets/img/portfolio/' . $related['image'];
                                if (file_exists($relatedImage)):
                              ?>
                                <img src="<?php echo $relatedImage; ?>" alt="<?php echo htmlspecialchars($related['title']); ?>">
                              <?php else: ?>
                                <div style="width:100%;height:100%;display:flex;align-items:center;justify-content:center;background:linear-gradient(135deg, #667eea, #764ba2);color:white;font-size:48px;">
                                  🎨
                                </div>
                              <?php endif; ?>
                            </div>
                            <div class="related-content">
                              <h3><?php echo htmlspecialchars($related['title']); ?></h3>
                              <p><?php echo htmlspecialchars(mb_substr($related['description'], 0, 80)) . '...'; ?></p>
                            </div>
                          </a>
                        <?php endforeach; ?>
                      </div>
                    </div>
                  <?php endif; ?>

                </div>
              </div>
            </div>
          </div>
        </div>
      </section>

      <div class="background-shapes">
        <div class="shape-1 common-shape">
          <img src="assets/img/bg/banner-shape-1.png" alt="shape">
        </div>
        <div class="shape-2 common-shape">
          <img src="assets/img/bg/banner-shape-1.png" alt="shape">
        </div>
      </div>
    </main>

    <?php include 'include/footer.php'; ?>
  </div>

  <script src="assets/js/vendor/jquery-3.6.0.min.js"></script>
  <script src="assets/js/bootstrap.bundle.min.js"></script>
  <script src="assets/js/jquery.magnific-popup.min.js"></script>
  <script src="assets/js/ajax-form.js"></script>
  <script src="assets/js/clipboard.min.js"></script>
  <script src="assets/js/slick.min.js"></script>
  <script src="assets/js/script.js"></script>
</body>
</html>
<?php $conn->close(); ?>