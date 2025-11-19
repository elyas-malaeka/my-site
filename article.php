<?php 
// Error reporting برای دیدن خطاها
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'include/db.php';

// دریافت ID
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id <= 0) {
    die("<div style='padding:100px;text-align:center;font-family:tahoma;'>
         <h2>⚠️ شناسه پست معتبر نیست</h2>
         <p><a href='blog.php'>بازگشت به بلاگ</a></p>
         </div>");
}

// دریافت پست
$post = getBlogById($id);

if (!$post) {
    die("<div style='padding:100px;text-align:center;font-family:tahoma;'>
         <h2>⚠️ پست یافت نشد</h2>
         <p>پست با شناسه $id وجود ندارد یا منتشر نشده است.</p>
         <p><a href='blog.php'>بازگشت به بلاگ</a></p>
         </div>");
}

// پست‌های مرتبط
$relatedPosts = getBlogPosts($post['category'], 3);

include 'include/head.php'; 
?>
<style>
/* Blog Detail Page */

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

.post-header {
  margin-bottom: 32px;
}

.post-category {
  font-size: 14px;
  font-weight: 600;
  color: var(--primary);
  margin-bottom: 16px;
  display: inline-block;
  background: rgba(102, 126, 234, 0.1);
  padding: 6px 16px;
  border-radius: 8px;
}

.post-header h1 {
  font-size: 36px;
  font-weight: 700;
  color: var(--black);
  margin-bottom: 20px;
  line-height: 1.3;
}

.post-meta {
  display: flex;
  align-items: center;
  gap: 24px;
  flex-wrap: wrap;
  padding-bottom: 24px;
  border-bottom: 2px solid var(--border);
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

.post-featured-image {
  width: 100%;
  height: 450px;
  border-radius: 16px;
  overflow: hidden;
  margin: 32px 0;
  background: linear-gradient(135deg, #667eea, #764ba2);
}

.post-featured-image img {
  width: 100%;
  height: 100%;
  object-fit: cover;
}

.post-content {
  font-size: 17px;
  line-height: 1.9;
  color: var(--light-black);
  margin-bottom: 48px;
}

.post-content p {
  margin-bottom: 20px;
}

.post-tags {
  display: flex;
  flex-wrap: wrap;
  gap: 10px;
  padding: 24px 0;
  border-top: 2px solid var(--border);
  margin-bottom: 48px;
}

.tag-item {
  background: var(--background);
  padding: 8px 16px;
  border-radius: 8px;
  font-size: 14px;
  font-weight: 500;
  color: var(--black);
  text-decoration: none;
  transition: all 0.3s ease;
}

.tag-item:hover {
  background: var(--primary);
  color: white;
}

.related-section {
  margin-top: 56px;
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
.dark-theme .post-header h1,
.dark-theme .related-section h2,
.dark-theme .related-content h3,
.dark-theme .tag-item {
  color: var(--dark-theme-white);
}

.dark-theme .post-content,
.dark-theme .meta-item,
.dark-theme .related-content p {
  color: var(--dark-theme-light-white);
}

.dark-theme .related-item,
.dark-theme .tag-item {
  background: var(--dark-theme-black);
}

.dark-theme .post-meta,
.dark-theme .post-tags,
.dark-theme .related-section {
  border-color: var(--dark-theme-border);
}

/* Responsive */
@media (max-width: 1024px) {
  .related-grid {
    grid-template-columns: repeat(2, 1fr);
  }
}

@media (max-width: 768px) {
  .post-header h1 {
    font-size: 28px;
  }
  
  .post-featured-image {
    height: 280px;
  }
  
  .post-content {
    font-size: 16px;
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
                  <a href="blog.php" class="back-button">
                    <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2">
                      <path d="M10 12l-6-6 6-6"/>
                    </svg>
                    بازگشت به بلاگ
                  </a>

                  <!-- Post Header -->
                  <div class="post-header">
                    <span class="post-category"><?php echo htmlspecialchars($post['category']); ?></span>
                    <h1><?php echo htmlspecialchars($post['title']); ?></h1>
                    
                    <div class="post-meta">
                      <div class="meta-item">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                          <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                          <circle cx="9" cy="7" r="4"/>
                        </svg>
                        <?php echo htmlspecialchars($post['author']); ?>
                      </div>
                      
                      <div class="meta-item">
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
                      </div>
                      
                      <div class="meta-item">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                          <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                          <circle cx="12" cy="12" r="3"/>
                        </svg>
                        <?php echo number_format($post['views']); ?> بازدید
                      </div>
                    </div>
                  </div>

                  <!-- Featured Image -->
                  <div class="post-featured-image">
                    <img src="assets/img/blog/<?php echo htmlspecialchars($post['image']); ?>" 
                         alt="<?php echo htmlspecialchars($post['title']); ?>"
                         style="width:100%;height:100%;object-fit:cover;">
                  </div>

                  <!-- Post Content -->
                  <div class="post-content">
                    <?php echo $post['content']; ?>
                  </div>

                  <!-- Tags -->
                  <?php if ($post['tags']): ?>
                    <div class="post-tags">
                      <?php
                        $tags = explode(',', $post['tags']);
                        foreach ($tags as $tag):
                      ?>
                        <span class="tag-item">#<?php echo trim(htmlspecialchars($tag)); ?></span>
                      <?php endforeach; ?>
                    </div>
                  <?php endif; ?>

                  <!-- Related Posts -->
                  <?php if (count($relatedPosts) > 1): ?>
                    <div class="related-section">
                      <h2>مقالات مرتبط</h2>
                      <div class="related-grid">
                        <?php 
                          $count = 0;
                          foreach ($relatedPosts as $related): 
                            if ($related['id'] === $post['id']) continue;
                            if ($count >= 3) break;
                            $count++;
                        ?>
                          <a href="blog-detail.php?id=<?php echo $related['id']; ?>" class="related-item">
                            <div class="related-image">
                              <img src="assets/img/blog/<?php echo htmlspecialchars($related['image']); ?>" 
                                   alt="<?php echo htmlspecialchars($related['title']); ?>"
                                   style="width:100%;height:100%;object-fit:cover;">
                            </div>
                            <div class="related-content">
                              <h3><?php echo htmlspecialchars($related['title']); ?></h3>
                              <p><?php echo htmlspecialchars(mb_substr($related['excerpt'], 0, 80)) . '...'; ?></p>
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