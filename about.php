<?php include 'include/head.php'; ?>
<link href="assets/css/about-custom.css" rel="stylesheet">
<style>
  /* About Page - Premium Design */

/* Hero Section */
.content-box-card .top-info {
  margin-bottom: 48px;
  gap: 24px;
}

.content-box-card .top-info .main-title {
  font-size: 40px;
  font-weight: 700;
  line-height: 1.2em;
  margin-bottom: 16px;
}

.content-box-card .top-info p {
  font-size: 18px;
  line-height: 1.6em;
  color: var(--light-black);
  max-width: 600px;
}

/* Stats Grid */
.stats-grid {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 24px;
  margin-bottom: 48px;
}

.stat-item {
  text-align: center;
  padding: 24px;
  background: var(--background);
  border-radius: 12px;
  transition: all 0.3s ease;
}

.stat-item:hover {
  transform: translateY(-4px);
  box-shadow: 0 8px 24px rgba(71, 112, 255, 0.15);
}

.stat-number {
  font-size: 48px;
  font-weight: 800;
  color: var(--primary);
  line-height: 1;
  margin-bottom: 8px;
}

.stat-label {
  font-size: 14px;
  color: var(--light-black);
  margin: 0;
}

/* About Intro */
.about-intro {
  padding: 32px;
  background: var(--background);
  border-radius: 12px;
  margin-bottom: 48px;
  border-left: 4px solid var(--primary);
}

.about-intro p {
  font-size: 18px;
  line-height: 1.7em;
  color: var(--black);
  margin: 0;
}

/* Section Block */
.section-block {
  margin-bottom: 56px;
}

.section-title {
  font-size: 24px;
  font-weight: 700;
  margin-bottom: 32px;
  display: flex;
  align-items: center;
  gap: 12px;
}

.title-icon {
  font-size: 28px;
}

/* Tools Grid */
.tools-grid {
  display: grid;
  grid-template-columns: repeat(8, 1fr);
  gap: 16px;
}

.tool-item {
  aspect-ratio: 1;
  background: var(--background);
  border-radius: 12px;
  display: flex;
  align-items: center;
  justify-content: center;
  cursor: pointer;
  transition: all 0.3s ease;
  position: relative;
}

.tool-item:hover {
  transform: translateY(-6px);
  box-shadow: 0 12px 24px rgba(71, 112, 255, 0.2);
}

.tool-item img {
  width: 40px;
  height: 40px;
}

.tool-item::after {
  content: attr(data-tooltip);
  position: absolute;
  bottom: -32px;
  left: 50%;
  transform: translateX(-50%) scale(0);
  background: var(--black);
  color: var(--white);
  padding: 6px 12px;
  border-radius: 6px;
  font-size: 12px;
  white-space: nowrap;
  opacity: 0;
  transition: all 0.3s ease;
  pointer-events: none;
}

.tool-item:hover::after {
  transform: translateX(-50%) scale(1);
  opacity: 1;
}

/* Process Grid */
.process-grid {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 24px;
}

.process-step {
  text-align: center;
}

.step-number {
  width: 56px;
  height: 56px;
  background: var(--primary);
  color: var(--white);
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 24px;
  font-weight: 700;
  margin: 0 auto 16px;
}

.step-title {
  font-size: 18px;
  font-weight: 600;
  margin-bottom: 8px;
}

.step-desc {
  font-size: 14px;
  color: var(--light-black);
  margin: 0;
}

/* Testimonials Grid */
.testimonials-grid {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 24px;
}

.testimonial-card {
  padding: 24px;
  background: var(--background);
  border-radius: 12px;
}

.testimonial-stars {
  color: #FAAD3D;
  font-size: 14px;
  margin-bottom: 16px;
}

.testimonial-text {
  font-size: 15px;
  line-height: 1.6em;
  color: var(--black);
  margin-bottom: 16px;
}

.testimonial-author {
  display: flex;
  flex-direction: column;
  gap: 4px;
}

.testimonial-author strong {
  font-size: 15px;
  font-weight: 600;
  color: var(--black);
}

.testimonial-author span {
  font-size: 13px;
  color: var(--light-black);
}

/* Expertise List */
.expertise-list {
  display: flex;
  flex-direction: column;
  gap: 16px;
}

.expertise-item {
  display: flex;
  align-items: center;
  gap: 20px;
  padding: 20px;
  background: var(--background);
  border-radius: 12px;
  transition: all 0.3s ease;
}

.expertise-item:hover {
  transform: translateX(-4px);
  box-shadow: 0 4px 16px rgba(71, 112, 255, 0.15);
}

.expertise-icon {
  width: 48px;
  height: 48px;
  flex-shrink: 0;
}

.expertise-icon img {
  width: 100%;
  height: 100%;
}

.expertise-content {
  flex-grow: 1;
}

.expertise-title {
  font-size: 17px;
  font-weight: 600;
  margin-bottom: 4px;
}

.expertise-desc {
  font-size: 14px;
  color: var(--light-black);
  margin: 0;
}

.expertise-badge {
  font-size: 12px;
  font-weight: 600;
  padding: 6px 12px;
  background: var(--primary);
  color: var(--white);
  border-radius: 20px;
}

/* Featured Grid */
.featured-grid {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 24px;
}

.featured-card {
  text-decoration: none;
  transition: all 0.3s ease;
}

.featured-card:hover {
  transform: translateY(-8px);
}

.featured-image {
  aspect-ratio: 16/10;
  border-radius: 12px;
  overflow: hidden;
  position: relative;
  margin-bottom: 16px;
}

.featured-image img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  transition: all 0.3s ease;
}

.featured-card:hover .featured-image img {
  transform: scale(1.05);
}

.featured-tag {
  position: absolute;
  top: 12px;
  right: 12px;
  background: var(--white);
  padding: 6px 12px;
  border-radius: 6px;
  font-size: 12px;
  font-weight: 600;
}

.featured-title {
  font-size: 18px;
  font-weight: 600;
  color: var(--black);
  margin-bottom: 4px;
}

.featured-meta {
  font-size: 14px;
  color: var(--light-black);
  margin: 0;
}

/* CTA Block */
.cta-block {
  text-align: center;
  padding: 56px 32px;
  background: var(--background);
  border-radius: 16px;
  margin-top: 56px;
}

.cta-title {
  font-size: 32px;
  font-weight: 700;
  margin-bottom: 24px;
}

.cta-button {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  padding: 16px 32px;
  background: var(--primary);
  color: var(--white);
  border-radius: 10px;
  font-size: 16px;
  font-weight: 600;
  text-decoration: none;
  transition: all 0.3s ease;
}

.cta-button:hover {
  background: #2563EB;
  transform: translateY(-2px);
  box-shadow: 0 8px 24px rgba(71, 112, 255, 0.3);
}

.cta-button .icon {
  stroke: currentColor;
}

/* Responsive */
@media (max-width: 1199.98px) {
  .stats-grid {
    grid-template-columns: repeat(2, 1fr);
  }
  
  .tools-grid {
    grid-template-columns: repeat(6, 1fr);
  }
  
  .process-grid {
    grid-template-columns: repeat(2, 1fr);
  }
  
  .testimonials-grid {
    grid-template-columns: repeat(2, 1fr);
  }
}

@media (max-width: 767.98px) {
  .content-box-card .top-info .main-title {
    font-size: 28px;
  }
  
  .stats-grid {
    grid-template-columns: repeat(2, 1fr);
    gap: 16px;
  }
  
  .stat-number {
    font-size: 36px;
  }
  
  .tools-grid {
    grid-template-columns: repeat(4, 1fr);
    gap: 12px;
  }
  
  .tool-item img {
    width: 32px;
    height: 32px;
  }
  
  .process-grid {
    grid-template-columns: 1fr;
  }
  
  .testimonials-grid {
    grid-template-columns: 1fr;
  }
  
  .featured-grid {
    grid-template-columns: 1fr;
  }
  
  .cta-title {
    font-size: 24px;
  }
}

/* Dark Mode */
.dark-theme .stat-item,
.dark-theme .about-intro,
.dark-theme .tool-item,
.dark-theme .testimonial-card,
.dark-theme .expertise-item,
.dark-theme .cta-block {
  background: var(--dark-theme-black);
}

.dark-theme .about-intro p,
.dark-theme .testimonial-text,
.dark-theme .expertise-title,
.dark-theme .featured-title,
.dark-theme .cta-title {
  color: var(--dark-theme-white);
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
                  
                  <!-- Hero -->
                  <div class="top-info">
                    <div class="text">
                      <h1 class="main-title">تبدیل ایده به <span>واقعیت دیجیتال</span></h1>
                      <p>طراح و توسعه‌دهنده‌ای که تجربیات دیجیتال خلق می‌کند – از کد تا طراحی، از مفهوم تا اجرا.</p>
                    </div>
                    <div class="available-btn">
                      <span><i class="fas fa-circle"></i> آماده پروژه جدید</span>
                    </div>
                  </div>

                  <!-- Stats -->
                  <div class="stats-grid">
                    <div class="stat-item">
                      <h3 class="stat-number">+۴</h3>
                      <p class="stat-label">سال تجربه</p>
                    </div>
                    <div class="stat-item">
                      <h3 class="stat-number">+۱۵</h3>
                      <p class="stat-label">پروژه موفق</p>
                    </div>
                    <div class="stat-item">
                      <h3 class="stat-number">+۱۰</h3>
                      <p class="stat-label">مشتری راضی</p>
                    </div>
                    <div class="stat-item">
                      <h3 class="stat-number">۱۰۰٪</h3>
                      <p class="stat-label">کیفیت کار</p>
                    </div>
                  </div>

                  <!-- About Text -->
                  <div class="about-intro">
                    <p>من در تلاقی خلاقیت و تکنولوژی کار می‌کنم. هر پروژه برایم یک داستان است که با کد نوشته می‌شود و با طراحی زنده می‌ماند.</p>
                  </div>

                  <!-- Tools Grid -->
                  <div class="section-block">
                    <h2 class="section-title">
                      <span class="title-icon">⚡</span>
                      ابزارها
                    </h2>
                    <div class="tools-grid">
                      <div class="tool-item" data-tooltip="Figma">
                        <img src="https://skillicons.dev/icons?i=figma" alt="Figma">
                      </div>
                      <div class="tool-item" data-tooltip="Photoshop">
                        <img src="https://skillicons.dev/icons?i=ps" alt="Photoshop">
                      </div>
                      <div class="tool-item" data-tooltip="Illustrator">
                        <img src="https://skillicons.dev/icons?i=ai" alt="Illustrator">
                      </div>
                      <div class="tool-item" data-tooltip="Premiere">
                        <img src="https://skillicons.dev/icons?i=pr" alt="Premiere">
                      </div>
                      <div class="tool-item" data-tooltip="JavaScript">
                        <img src="https://skillicons.dev/icons?i=js" alt="JavaScript">
                      </div>
                      <div class="tool-item" data-tooltip="PHP">
                        <img src="https://skillicons.dev/icons?i=php" alt="PHP">
                      </div>
                      <div class="tool-item" data-tooltip="WordPress">
                        <img src="https://skillicons.dev/icons?i=wordpress" alt="WordPress">
                      </div>
                      <div class="tool-item" data-tooltip="MySQL">
                        <img src="https://skillicons.dev/icons?i=mysql" alt="MySQL">
                      </div>
                    </div>
                  </div>

                  <!-- Process -->
                  <div class="section-block">
                    <h2 class="section-title">
                      <span class="title-icon">🎯</span>
                      فرآیند کار
                    </h2>
                    <div class="process-grid">
                      <div class="process-step">
                        <div class="step-number">۱</div>
                        <h3 class="step-title">کشف</h3>
                        <p class="step-desc">تحلیل نیاز و اهداف پروژه</p>
                      </div>
                      <div class="process-step">
                        <div class="step-number">۲</div>
                        <h3 class="step-title">تعریف</h3>
                        <p class="step-desc">طراحی ساختار و استراتژی</p>
                      </div>
                      <div class="process-step">
                        <div class="step-number">۳</div>
                        <h3 class="step-title">توسعه</h3>
                        <p class="step-desc">کدنویسی و پیاده‌سازی</p>
                      </div>
                      <div class="process-step">
                        <div class="step-number">۴</div>
                        <h3 class="step-title">تحویل</h3>
                        <p class="step-desc">تست، بهینه‌سازی و راه‌اندازی</p>
                      </div>
                    </div>
                  </div>

                  <!-- Testimonials -->
                  <div class="section-block">
                    <h2 class="section-title">
                      <span class="title-icon">💬</span>
                      نظر مشتریان
                    </h2>
                    <div class="testimonials-grid">
                      <div class="testimonial-card">
                        <div class="testimonial-stars">
                          <i class="fas fa-star"></i>
                          <i class="fas fa-star"></i>
                          <i class="fas fa-star"></i>
                          <i class="fas fa-star"></i>
                          <i class="fas fa-star"></i>
                        </div>
                        <p class="testimonial-text">"کار الیاس در پروژه شیعه میم استثنایی بود. طراحی مدرن و کدنویسی تمیز. پروژه سر موعد با کیفیت عالی تحویل شد."</p>
                        <div class="testimonial-author">
                          <strong>حسین احمدی</strong>
                          <span>مدیر شیعه میم</span>
                        </div>
                      </div>
                      
                      <div class="testimonial-card">
                        <div class="testimonial-stars">
                          <i class="fas fa-star"></i>
                          <i class="fas fa-star"></i>
                          <i class="fas fa-star"></i>
                          <i class="fas fa-star"></i>
                          <i class="fas fa-star"></i>
                        </div>
                        <p class="testimonial-text">"فروشگاه ما را با PHP و MySQL به صورت حرفه‌ای توسعه داد. سیستم مدیریت و سبد خرید روان و کاربردی است."</p>
                        <div class="testimonial-author">
                          <strong>علی رضایی</strong>
                          <span>پرتوی اندیشه</span>
                        </div>
                      </div>
                      
                      <div class="testimonial-card">
                        <div class="testimonial-stars">
                          <i class="fas fa-star"></i>
                          <i class="fas fa-star"></i>
                          <i class="fas fa-star"></i>
                          <i class="fas fa-star"></i>
                          <i class="fas fa-star"></i>
                        </div>
                        <p class="testimonial-text">"طراحی UI مدرسه ما در Figma فوق‌العاده بود. رابط کاربری زیبا و کاربردی که استفاده از آن لذت‌بخش است."</p>
                        <div class="testimonial-author">
                          <strong>دکتر کریمی</strong>
                          <span>مدرسه سلمان فارسی</span>
                        </div>
                      </div>
                    </div>
                  </div>

                  <!-- Expertise -->
                  <div class="section-block">
                    <h2 class="section-title">
                      <span class="title-icon">🎨</span>
                      تخصص‌ها
                    </h2>
                    <div class="expertise-list">
                      <div class="expertise-item">
                        <div class="expertise-icon">
                          <img src="https://skillicons.dev/icons?i=figma" alt="UI/UX">
                        </div>
                        <div class="expertise-content">
                          <h3 class="expertise-title">طراحی UI/UX</h3>
                          <p class="expertise-desc">تجربه کاربری که ماندگار می‌شود</p>
                        </div>
                        <div class="expertise-badge">Expert</div>
                      </div>
                      
                      <div class="expertise-item">
                        <div class="expertise-icon">
                          <img src="https://skillicons.dev/icons?i=wordpress" alt="WordPress">
                        </div>
                        <div class="expertise-content">
                          <h3 class="expertise-title">توسعه وردپرس</h3>
                          <p class="expertise-desc">قالب و افزونه سفارشی</p>
                        </div>
                        <div class="expertise-badge">Pro</div>
                      </div>
                      
                      <div class="expertise-item">
                        <div class="expertise-icon">
                          <img src="https://skillicons.dev/icons?i=php" alt="PHP">
                        </div>
                        <div class="expertise-content">
                          <h3 class="expertise-title">PHP & MySQL</h3>
                          <p class="expertise-desc">وب اپلیکیشن پویا و قدرتمند</p>
                        </div>
                        <div class="expertise-badge">Advanced</div>
                      </div>
                      
                      <div class="expertise-item">
                        <div class="expertise-icon">
                          <img src="https://skillicons.dev/icons?i=ps" alt="Design">
                        </div>
                        <div class="expertise-content">
                          <h3 class="expertise-title">طراحی گرافیک</h3>
                          <p class="expertise-desc">برندینگ و هویت بصری</p>
                        </div>
                        <div class="expertise-badge">Creative</div>
                      </div>
                    </div>
                  </div>

                  <!-- Featured Work -->
                  <div class="section-block">
                    <h2 class="section-title">
                      <span class="title-icon">🚀</span>
                      پروژه‌های برجسته
                    </h2>
                    <div class="featured-grid">
                      <a href="portfolio.php" class="featured-card">
                        <div class="featured-image">
                          <img src="assets/img/blog/blog-img-1.jpg" alt="شیعه میم">
                          <span class="featured-tag">PWA</span>
                        </div>
                        <h3 class="featured-title">شیعه میم</h3>
                        <p class="featured-meta">پلتفرم محتوای مذهبی</p>
                      </a>
                      
                      <a href="portfolio.php" class="featured-card">
                        <div class="featured-image">
                          <img src="assets/img/blog/blog-img-2.jpg" alt="پرتوی اندیشه">
                          <span class="featured-tag">E-commerce</span>
                        </div>
                        <h3 class="featured-title">پرتوی اندیشه</h3>
                        <p class="featured-meta">فروشگاه آنلاین کتاب</p>
                      </a>
                      
                      <a href="portfolio.php" class="featured-card">
                        <div class="featured-image">
                          <img src="assets/img/blog/blog-img-3.jpg" alt="سلمان فارسی">
                          <span class="featured-tag">UI Design</span>
                        </div>
                        <h3 class="featured-title">سلمان فارسی</h3>
                        <p class="featured-meta">پنل مدیریت مدرسه</p>
                      </a>
                    </div>
                  </div>

                  <!-- CTA -->
                  <div class="cta-block">
                    <h2 class="cta-title">آماده شروع پروژه بعدی؟</h2>
                    <a href="contact.php" class="cta-button">
                      بیایید صحبت کنیم
                      <svg class="icon" width="20" height="20" viewBox="0 0 20 20" fill="none">
                        <path d="M17.5 11.6665V6.6665H12.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M17.5 6.6665L10 14.1665L2.5 6.6665" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                      </svg>
                    </a>
                  </div>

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