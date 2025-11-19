<?php 
include 'include/db.php';
include 'include/head.php'; 

// Get filter
$filter = isset($_GET['category']) ? cleanInput($_GET['category']) : null;
$portfolioItems = getPortfolioItems($filter);
$categories = getPortfolioCategories();

// Category names mapping
$categoryNames = [
    'web-development' => 'توسعه وب',
    'ui-design' => 'طراحی UI/UX',
    'graphic-design' => 'طراحی گرافیک',
    'wordpress' => 'وردپرس',
    'php-development' => 'برنامه‌نویسی PHP'
];
?>
<style>
/* Portfolio Page - Dynamic & Modern */

/* Hero Section */
.portfolio-hero {
  margin-bottom: 48px;
}

.portfolio-hero h1 {
  font-size: 40px;
  font-weight: 700;
  color: var(--black);
  margin-bottom: 16px;
  line-height: 1.2;
}

.portfolio-hero h1 span {
  background: linear-gradient(135deg, #667eea, #764ba2);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  background-clip: text;
}

.portfolio-hero p {
  font-size: 18px;
  color: var(--light-black);
  line-height: 1.7;
  max-width: 650px;
}

/* Filter Tabs */
.portfolio-filters {
  display: flex;
  gap: 12px;
  margin-bottom: 40px;
  flex-wrap: wrap;
}

.filter-btn {
  padding: 12px 24px;
  background: var(--background);
  border: 2px solid transparent;
  border-radius: 10px;
  font-size: 15px;
  font-weight: 600;
  color: var(--black);
  cursor: pointer;
  transition: all 0.3s ease;
  text-decoration: none;
}

.filter-btn:hover {
  border-color: var(--primary);
  color: var(--primary);
  transform: translateY(-2px);
}

.filter-btn.active {
  background: var(--primary);
  color: white;
  border-color: var(--primary);
}

/* Portfolio Grid */
.portfolio-grid {
  display: grid;
  grid-template-columns: repeat(2, 1fr);
  gap: 24px;
  margin-bottom: 56px;
}

.portfolio-item {
  background: var(--background);
  border-radius: 16px;
  overflow: hidden;
  transition: all 0.3s ease;
  border: 2px solid transparent;
  text-decoration: none;
  display: block;
}

.portfolio-item:hover {
  transform: translateY(-8px);
  box-shadow: 0 12px 32px rgba(102, 126, 234, 0.15);
  border-color: rgba(102, 126, 234, 0.2);
}

.portfolio-image {
  width: 100%;
  height: 260px;
  overflow: hidden;
  position: relative;
  background: linear-gradient(135deg, #667eea, #764ba2);
  display: flex;
  align-items: center;
  justify-content: center;
}

.portfolio-image img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  transition: all 0.4s ease;
}

.portfolio-item:hover .portfolio-image img {
  transform: scale(1.08);
}

.portfolio-overlay {
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background: rgba(102, 126, 234, 0.9);
  display: flex;
  align-items: center;
  justify-content: center;
  opacity: 0;
  transition: opacity 0.3s ease;
}

.portfolio-item:hover .portfolio-overlay {
  opacity: 1;
}

.view-project-btn {
  background: white;
  color: var(--primary);
  padding: 12px 24px;
  border-radius: 8px;
  font-weight: 600;
  font-size: 14px;
  display: flex;
  align-items: center;
  gap: 8px;
}

.view-project-btn svg {
  width: 16px;
  height: 16px;
  stroke: var(--primary);
}

.portfolio-badge {
  position: absolute;
  top: 16px;
  right: 16px;
  background: rgba(255, 255, 255, 0.95);
  padding: 6px 14px;
  border-radius: 8px;
  font-size: 12px;
  font-weight: 600;
  color: var(--primary);
  backdrop-filter: blur(10px);
  z-index: 2;
}

.portfolio-content {
  padding: 24px;
}

.portfolio-category {
  font-size: 13px;
  font-weight: 600;
  color: var(--primary);
  margin-bottom: 10px;
  display: inline-block;
  background: rgba(102, 126, 234, 0.1);
  padding: 4px 12px;
  border-radius: 6px;
}

.portfolio-item h3 {
  font-size: 20px;
  font-weight: 700;
  color: var(--black);
  margin-bottom: 10px;
}

.portfolio-item p {
  font-size: 14px;
  color: var(--light-black);
  line-height: 1.7;
  margin-bottom: 16px;
}

.portfolio-technologies {
  display: flex;
  flex-wrap: wrap;
  gap: 8px;
  margin-bottom: 16px;
}

.tech-tag {
  font-size: 12px;
  padding: 4px 10px;
  background: var(--white);
  border-radius: 6px;
  color: var(--light-black);
  font-weight: 500;
}

.portfolio-footer {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding-top: 16px;
  border-top: 1px solid var(--border);
}

.portfolio-date {
  font-size: 13px;
  color: var(--light-black);
}

.portfolio-link {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  font-size: 14px;
  font-weight: 600;
  color: var(--primary);
  text-decoration: none;
  transition: gap 0.3s ease;
}

.portfolio-link:hover {
  gap: 10px;
}

.portfolio-link svg {
  width: 16px;
  height: 16px;
  stroke: var(--primary);
}

/* Empty State */
.empty-state {
  text-align: center;
  padding: 80px 20px;
}

.empty-state svg {
  width: 120px;
  height: 120px;
  stroke: var(--light-black);
  margin-bottom: 24px;
  opacity: 0.5;
}

.empty-state h3 {
  font-size: 24px;
  font-weight: 600;
  color: var(--black);
  margin-bottom: 12px;
}

.empty-state p {
  font-size: 16px;
  color: var(--light-black);
}

/* Dark Mode */
.dark-theme .portfolio-hero h1,
.dark-theme .portfolio-item h3,
.dark-theme .empty-state h3 {
  color: var(--dark-theme-white);
}

.dark-theme .portfolio-hero p,
.dark-theme .portfolio-item p,
.dark-theme .portfolio-date,
.dark-theme .empty-state p {
  color: var(--dark-theme-light-white);
}

.dark-theme .portfolio-item,
.dark-theme .filter-btn {
  background: var(--dark-theme-black);
}

.dark-theme .filter-btn {
  color: var(--dark-theme-white);
}

.dark-theme .tech-tag {
  background: var(--dark-theme-bg);
  color: var(--dark-theme-light-white);
}

.dark-theme .portfolio-footer {
  border-color: var(--dark-theme-border);
}

.dark-theme .portfolio-badge {
  background: rgba(30, 41, 59, 0.95);
  color: var(--primary);
}

/* Responsive */
@media (max-width: 768px) {
  .portfolio-hero h1 {
    font-size: 28px;
  }

  .portfolio-grid {
    grid-template-columns: 1fr;
    gap: 20px;
  }

  .portfolio-filters {
    gap: 8px;
  }

  .filter-btn {
    padding: 10px 18px;
    font-size: 14px;
  }

  .portfolio-image {
    height: 220px;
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
                  
                  <!-- Hero Section -->
                  <div class="portfolio-hero">
                    <h1>نمونه کارهای <span>من</span></h1>
                    <p>مجموعه‌ای از پروژه‌های واقعی که با تلاش و علاقه انجام داده‌ام. از طراحی UI/UX گرفته تا توسعه کامل وب.</p>
                  </div>

                  <!-- Filter Tabs -->
                  <div class="portfolio-filters">
                    <a href="portfolio.php" class="filter-btn <?php echo !$filter ? 'active' : ''; ?>">
                      همه پروژه‌ها
                    </a>
                    <?php
                    $categoryNames = [
                      'web-development' => 'توسعه وب',
                      'ui-design' => 'طراحی UI/UX',
                      'graphic-design' => 'طراحی گرافیک',
                      'wordpress' => 'وردپرس'
                    ];
                    
                    foreach ($categories as $cat):
                      $catName = isset($categoryNames[$cat['category']]) ? $categoryNames[$cat['category']] : $cat['category'];
                      $isActive = ($filter === $cat['category']) ? 'active' : '';
                    ?>
                      <a href="portfolio.php?category=<?php echo $cat['category']; ?>" class="filter-btn <?php echo $isActive; ?>">
                        <?php echo $catName; ?>
                      </a>
                    <?php endforeach; ?>
                  </div>

                  <!-- Portfolio Grid -->
                  <?php if (count($portfolioItems) > 0): ?>
                    <div class="portfolio-grid">
                      <?php foreach ($portfolioItems as $item): ?>
                      <a href="portfolio-detail.php?id=<?php echo $item['id']; ?>" class="portfolio-item">
                          <div class="portfolio-image">
                            <?php
                              $imagePath = 'assets/img/portfolio/' . $item['image'];
                              if (file_exists($imagePath)):
                            ?>
                              <img src="<?php echo $imagePath; ?>" 
                                   alt="<?php echo htmlspecialchars($item['title']); ?>">
                            <?php else: ?>
                              <img src="assets/img/portfolio/default.jpg" 
                                   alt="<?php echo htmlspecialchars($item['title']); ?>">
                            <?php endif; ?>
                            
                            <?php if ($item['client']): ?>
                              <div class="portfolio-badge"><?php echo htmlspecialchars($item['client']); ?></div>
                            <?php endif; ?>
                            
                            <div class="portfolio-overlay">
                              <div class="view-project-btn">
                                مشاهده جزئیات
                                <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2">
                                  <path d="M6 12l6-6m0 0H6m6 0v6"/>
                                </svg>
                              </div>
                            </div>
                          </div>
                          
                          <div class="portfolio-content">
                            <span class="portfolio-category">
                              <?php 
                                $catDisplay = isset($categoryNames[$item['category']]) ? $categoryNames[$item['category']] : $item['category'];
                                echo htmlspecialchars($catDisplay); 
                              ?>
                            </span>
                            
                            <h3><?php echo htmlspecialchars($item['title']); ?></h3>
                            <p><?php echo htmlspecialchars(mb_substr($item['description'], 0, 100)) . '...'; ?></p>
                            
                            <?php if ($item['technologies']): ?>
                              <div class="portfolio-technologies">
                                <?php
                                  $techs = explode(',', $item['technologies']);
                                  $displayTechs = array_slice($techs, 0, 4);
                                  foreach ($displayTechs as $tech):
                                ?>
                                  <span class="tech-tag"><?php echo trim(htmlspecialchars($tech)); ?></span>
                                <?php endforeach; ?>
                                <?php if (count($techs) > 4): ?>
                                  <span class="tech-tag">+<?php echo count($techs) - 4; ?></span>
                                <?php endif; ?>
                              </div>
                            <?php endif; ?>
                            
                            <div class="portfolio-footer">
                              <span class="portfolio-date">
                                <?php 
                                  if ($item['project_date']) {
                                    $date = new DateTime($item['project_date']);
                                    echo $date->format('Y');
                                  } else {
                                    echo 'پروژه شخصی';
                                  }
                                ?>
                              </span>
                              
                              <span class="portfolio-link">
                                مشاهده بیشتر
                                <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2">
                                  <path d="M6 12l6-6m0 0H6m6 0v6"/>
                                </svg>
                              </span>
                            </div>
                          </div>
                        </a>
                      <?php endforeach; ?>
                    </div>
                  <?php else: ?>
                    <div class="empty-state">
                      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <rect x="3" y="3" width="18" height="18" rx="2" ry="2"/>
                        <circle cx="8.5" cy="8.5" r="1.5"/>
                        <polyline points="21 15 16 10 5 21"/>
                      </svg>
                      <h3>پروژه‌ای یافت نشد</h3>
                      <p>در این دسته‌بندی پروژه‌ای وجود ندارد. سایر دسته‌بندی‌ها را بررسی کنید.</p>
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