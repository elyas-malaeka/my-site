<?php 
include 'include/db.php';
include 'include/head.php'; 

// Get filter
$filter = isset($_GET['category']) ? $_GET['category'] : null;
$blogPosts = getBlogPosts($filter);
$categories = getBlogCategories();
?>
<style>
/* Blog Page - Dynamic & Modern */

/* Hero Section */
.blog-hero {
  margin-bottom: 48px;
}

.blog-hero h1 {
  font-size: 40px;
  font-weight: 700;
  color: var(--black);
  margin-bottom: 16px;
  line-height: 1.2;
}

.blog-hero h1 span {
  background: linear-gradient(135deg, #667eea, #764ba2);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  background-clip: text;
}

.blog-hero p {
  font-size: 18px;
  color: var(--light-black);
  line-height: 1.7;
  max-width: 650px;
}

/* Filter Tabs */
.blog-filters {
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

/* Blog Grid */
.blog-grid {
  display: grid;
  grid-template-columns: 1fr;
  gap: 28px;
  margin-bottom: 56px;
}

.blog-item {
  background: var(--background);
  border-radius: 16px;
  overflow: hidden;
  transition: all 0.3s ease;
  border: 2px solid transparent;
  display: grid;
  grid-template-columns: 300px 1fr;
  text-decoration: none;
  color: inherit;
}

.blog-item:hover {
  transform: translateY(-4px);
  box-shadow: 0 12px 32px rgba(102, 126, 234, 0.15);
  border-color: rgba(102, 126, 234, 0.2);
}

.blog-image {
  width: 100%;
  height: 100%;
  min-height: 250px;
  overflow: hidden;
  position: relative;
  background: linear-gradient(135deg, #667eea, #764ba2);
}

.blog-image img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  transition: all 0.4s ease;
}

.blog-item:hover .blog-image img {
  transform: scale(1.1);
  opacity: 0.9;
}

.blog-content {
  padding: 32px;
  display: flex;
  flex-direction: column;
  justify-content: space-between;
}

.blog-meta {
  display: flex;
  align-items: center;
  gap: 16px;
  margin-bottom: 16px;
  flex-wrap: wrap;
}

.blog-category {
  font-size: 13px;
  font-weight: 600;
  color: var(--primary);
  display: inline-block;
  background: rgba(102, 126, 234, 0.1);
  padding: 4px 12px;
  border-radius: 6px;
}

.blog-date {
  font-size: 13px;
  color: var(--light-black);
  display: flex;
  align-items: center;
  gap: 6px;
}

.blog-date svg {
  width: 14px;
  height: 14px;
  stroke: var(--light-black);
}

.blog-views {
  font-size: 13px;
  color: var(--light-black);
  display: flex;
  align-items: center;
  gap: 6px;
}

.blog-views svg {
  width: 14px;
  height: 14px;
  stroke: var(--light-black);
}

.blog-item h3 {
  font-size: 22px;
  font-weight: 700;
  color: var(--black);
  margin-bottom: 12px;
  line-height: 1.3;
}

.blog-excerpt {
  font-size: 15px;
  color: var(--light-black);
  line-height: 1.7;
  margin-bottom: 20px;
}

.blog-footer {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding-top: 20px;
  border-top: 1px solid var(--border);
}

.blog-author {
  display: flex;
  align-items: center;
  gap: 10px;
}

.author-avatar {
  width: 36px;
  height: 36px;
  background: var(--primary);
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  color: white;
  font-weight: 600;
  font-size: 14px;
}

.author-name {
  font-size: 14px;
  font-weight: 600;
  color: var(--black);
}

.blog-tags {
  display: flex;
  flex-wrap: wrap;
  gap: 6px;
}

.tag-item {
  font-size: 11px;
  padding: 4px 10px;
  background: var(--white);
  border-radius: 6px;
  color: var(--light-black);
  font-weight: 500;
}

.blog-link {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  font-size: 14px;
  font-weight: 600;
  color: var(--primary);
  text-decoration: none;
  transition: gap 0.3s ease;
}

.blog-link:hover {
  gap: 10px;
}

.blog-link svg {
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
.dark-theme .blog-hero h1,
.dark-theme .blog-item h3,
.dark-theme .author-name,
.dark-theme .empty-state h3 {
  color: var(--dark-theme-white);
}

.dark-theme .blog-hero p,
.dark-theme .blog-excerpt,
.dark-theme .blog-date,
.dark-theme .blog-views,
.dark-theme .empty-state p {
  color: var(--dark-theme-light-white);
}

.dark-theme .blog-item,
.dark-theme .filter-btn {
  background: var(--dark-theme-black);
}

.dark-theme .filter-btn {
  color: var(--dark-theme-white);
}

.dark-theme .tag-item {
  background: var(--dark-theme-bg);
  color: var(--dark-theme-light-white);
}

.dark-theme .blog-footer {
  border-color: var(--dark-theme-border);
}

.dark-theme .blog-date svg,
.dark-theme .blog-views svg {
  stroke: var(--dark-theme-light-white);
}

/* Responsive */
@media (max-width: 768px) {
  .blog-hero h1 {
    font-size: 28px;
  }

  .blog-item {
    grid-template-columns: 1fr;
  }

  .blog-image {
    height: 200px;
    min-height: auto;
  }

  .blog-content {
    padding: 24px;
  }

  .blog-filters {
    gap: 8px;
  }

  .filter-btn {
    padding: 10px 18px;
    font-size: 14px;
  }

  .blog-footer {
    flex-direction: column;
    align-items: flex-start;
    gap: 12px;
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
                  <div class="blog-hero">
                    <h1>وبلاگ و <span>مقالات</span></h1>
                    <p>تجربیات، یادگیری‌ها و دانسته‌هایم را در حوزه برنامه‌نویسی و طراحی با شما به اشتراک می‌گذارم.</p>
                  </div>

                  <!-- Filter Tabs -->
                  <div class="blog-filters">
                    <a href="blog.php" class="filter-btn <?php echo !$filter ? 'active' : ''; ?>">
                      همه مقالات
                    </a>
                    <?php foreach ($categories as $cat): 
                      $isActive = ($filter === $cat['category']) ? 'active' : '';
                    ?>
                      <a href="blog.php?category=<?php echo urlencode($cat['category']); ?>" 
                         class="filter-btn <?php echo $isActive; ?>">
                        <?php echo htmlspecialchars($cat['category']); ?>
                      </a>
                    <?php endforeach; ?>
                  </div>

                  <!-- Blog Grid -->
                  <?php if (count($blogPosts) > 0): ?>
                    <div class="blog-grid">
                      <?php foreach ($blogPosts as $post): ?>
                        <a href="article.php?id=<?php echo $post['id']; ?>" class="blog-item">
                          <div class="blog-image">
                            <img src="assets/img/blog/<?php echo htmlspecialchars($post['image']); ?>" 
                                 alt="<?php echo htmlspecialchars($post['title']); ?>"
                                 style="width:100%;height:100%;object-fit:cover;">
                          </div>
                          
                          <div class="blog-content">
                            <div>
                              <div class="blog-meta">
                                <span class="blog-category">
                                  <?php echo htmlspecialchars($post['category']); ?>
                                </span>
                                
                                <span class="blog-date">
                                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
                                    <line x1="16" y1="2" x2="16" y2="6"/>
                                    <line x1="8" y1="2" x2="8" y2="6"/>
                                    <line x1="3" y1="10" x2="21" y2="10"/>
                                  </svg>
                                  <?php 
                                    if ($post['published_at']) {
                                      $date = new DateTime($post['published_at']);
                                      echo $date->format('d F Y');
                                    }
                                  ?>
                                </span>
                                
                                <span class="blog-views">
                                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                                    <circle cx="12" cy="12" r="3"/>
                                  </svg>
                                  <?php echo number_format($post['views']); ?>
                                </span>
                              </div>
                              
                              <h3><?php echo htmlspecialchars($post['title']); ?></h3>
                              <p class="blog-excerpt"><?php echo htmlspecialchars($post['excerpt']); ?></p>
                            </div>
                            
                            <div class="blog-footer">
                              <div class="blog-author">
                                <div class="author-avatar">
                                  <?php echo mb_substr($post['author'], 0, 1); ?>
                                </div>
                                <span class="author-name"><?php echo htmlspecialchars($post['author']); ?></span>
                              </div>
                              
                              <?php if ($post['tags']): ?>
                                <div class="blog-tags">
                                  <?php
                                    $tags = explode(',', $post['tags']);
                                    $displayTags = array_slice($tags, 0, 3);
                                    foreach ($displayTags as $tag):
                                  ?>
                                    <span class="tag-item">#<?php echo trim(htmlspecialchars($tag)); ?></span>
                                  <?php endforeach; ?>
                                </div>
                              <?php endif; ?>
                            </div>
                          </div>
                        </a>
                      <?php endforeach; ?>
                    </div>
                  <?php else: ?>
                    <div class="empty-state">
                      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                        <polyline points="14 2 14 8 20 8"/>
                        <line x1="16" y1="13" x2="8" y2="13"/>
                        <line x1="16" y1="17" x2="8" y2="17"/>
                        <polyline points="10 9 9 9 8 9"/>
                      </svg>
                      <h3>مقاله‌ای یافت نشد</h3>
                      <p>در این دسته‌بندی مقاله‌ای وجود ندارد. به زودی محتوای جدید منتشر می‌شود.</p>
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