<?php include 'include/head.php'; ?>
<style>
/* Services Page - Modern & Professional Design */

/* Hero Section */
.services-hero {
  margin-bottom: 56px;
}

.services-hero h1 {
  font-size: 40px;
  font-weight: 700;
  color: var(--black);
  margin-bottom: 16px;
  line-height: 1.2;
}

.services-hero h1 span {
  color: var(--primary);
}

.services-hero p {
  font-size: 18px;
  color: var(--light-black);
  line-height: 1.7;
  max-width: 650px;
}

/* Services Grid - Modern Cards */
.services-grid {
  display: grid;
  grid-template-columns: repeat(2, 1fr);
  gap: 24px;
  margin-bottom: 56px;
}

.service-card {
  background: var(--background);
  border-radius: 16px;
  padding: 32px;
  transition: all 0.3s ease;
  border: 2px solid transparent;
  position: relative;
  overflow: hidden;
}

.service-card::before {
  content: '';
  position: absolute;
  top: 0;
  left: 0;
  width: 4px;
  height: 0;
  background: var(--primary);
  transition: height 0.3s ease;
}

.service-card:hover::before {
  height: 100%;
}

.service-card:hover {
  transform: translateY(-8px);
  box-shadow: 0 12px 32px rgba(102, 126, 234, 0.12);
  border-color: rgba(102, 126, 234, 0.1);
}

.service-icon {
  width: 64px;
  height: 64px;
  background: linear-gradient(135deg, #667eea, #764ba2);
  border-radius: 16px;
  display: flex;
  align-items: center;
  justify-content: center;
  margin-bottom: 24px;
  transition: all 0.3s ease;
}

.service-card:hover .service-icon {
  transform: scale(1.1) rotate(5deg);
}

.service-icon img {
  width: 36px;
  height: 36px;
  filter: brightness(0) invert(1);
}

.service-card h3 {
  font-size: 22px;
  font-weight: 700;
  color: var(--black);
  margin-bottom: 12px;
}

.service-card p {
  font-size: 15px;
  color: var(--light-black);
  line-height: 1.7;
  margin-bottom: 20px;
}

.service-features {
  list-style: none;
  padding: 0;
  margin: 0;
}

.service-features li {
  font-size: 14px;
  color: var(--light-black);
  padding: 8px 0;
  padding-right: 24px;
  position: relative;
}

.service-features li::before {
  content: '✓';
  position: absolute;
  right: 0;
  color: var(--primary);
  font-weight: 700;
  font-size: 16px;
}

/* Process Section */
.process-section {
  margin-bottom: 56px;
}

.process-section h2 {
  font-size: 32px;
  font-weight: 700;
  color: var(--black);
  margin-bottom: 8px;
}

.process-section .section-desc {
  font-size: 16px;
  color: var(--light-black);
  margin-bottom: 40px;
  line-height: 1.6;
}

.process-steps {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 24px;
  position: relative;
}

.process-steps::before {
  content: '';
  position: absolute;
  top: 40px;
  right: 12%;
  width: 76%;
  height: 2px;
  background: linear-gradient(to left, var(--primary), rgba(102, 126, 234, 0.2));
  z-index: 0;
}

.process-step {
  text-align: center;
  position: relative;
  z-index: 1;
}

.step-number {
  width: 80px;
  height: 80px;
  background: var(--white);
  border: 3px solid var(--primary);
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  margin: 0 auto 20px;
  font-size: 28px;
  font-weight: 700;
  color: var(--primary);
  position: relative;
  transition: all 0.3s ease;
}

.process-step:hover .step-number {
  background: var(--primary);
  color: white;
  transform: scale(1.1);
  box-shadow: 0 8px 24px rgba(102, 126, 234, 0.3);
}

.process-step h4 {
  font-size: 18px;
  font-weight: 600;
  color: var(--black);
  margin-bottom: 8px;
}

.process-step p {
  font-size: 14px;
  color: var(--light-black);
  line-height: 1.6;
}

/* Technologies Section */
.tech-section {
  background: var(--background);
  padding: 48px;
  border-radius: 16px;
  margin-bottom: 56px;
}

.tech-section h2 {
  font-size: 28px;
  font-weight: 700;
  color: var(--black);
  margin-bottom: 32px;
  text-align: center;
}

.tech-grid {
  display: grid;
  grid-template-columns: repeat(8, 1fr);
  gap: 20px;
}

.tech-item {
  background: var(--white);
  border-radius: 12px;
  padding: 20px;
  display: flex;
  align-items: center;
  justify-content: center;
  aspect-ratio: 1;
  transition: all 0.3s ease;
  position: relative;
  cursor: pointer;
}

.tech-item:hover {
  transform: translateY(-8px);
  box-shadow: 0 12px 24px rgba(0, 0, 0, 0.1);
}

.tech-item img {
  width: 40px;
  height: 40px;
}

.tech-item::after {
  content: attr(data-name);
  position: absolute;
  bottom: -32px;
  left: 50%;
  transform: translateX(-50%) scale(0);
  background: var(--black);
  color: white;
  padding: 6px 12px;
  border-radius: 6px;
  font-size: 12px;
  font-weight: 600;
  white-space: nowrap;
  opacity: 0;
  transition: all 0.3s ease;
  pointer-events: none;
}

.tech-item:hover::after {
  transform: translateX(-50%) scale(1);
  opacity: 1;
}

/* Why Choose Section */
.why-choose-section {
  margin-bottom: 56px;
}

.why-choose-section h2 {
  font-size: 32px;
  font-weight: 700;
  color: var(--black);
  margin-bottom: 32px;
}

.why-grid {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 24px;
}

.why-card {
  background: var(--background);
  padding: 32px;
  border-radius: 16px;
  text-align: center;
  transition: all 0.3s ease;
}

.why-card:hover {
  transform: translateY(-4px);
  box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08);
}

.why-icon {
  font-size: 48px;
  margin-bottom: 16px;
}

.why-card h4 {
  font-size: 18px;
  font-weight: 600;
  color: var(--black);
  margin-bottom: 12px;
}

.why-card p {
  font-size: 14px;
  color: var(--light-black);
  line-height: 1.7;
}

/* FAQ Section */
.faq-section {
  margin-top: 56px;
}

.faq-section h2 {
  font-size: 32px;
  font-weight: 700;
  color: var(--black);
  margin-bottom: 8px;
}

.faq-section .section-desc {
  font-size: 16px;
  color: var(--light-black);
  margin-bottom: 32px;
}

.faq-container {
  display: flex;
  flex-direction: column;
  gap: 16px;
}

.accordion-item {
  background: var(--background);
  border: 2px solid transparent;
  border-radius: 16px !important;
  overflow: hidden;
  transition: all 0.3s ease;
}

.accordion-item:hover {
  border-color: rgba(102, 126, 234, 0.2);
  box-shadow: 0 4px 16px rgba(0, 0, 0, 0.05);
}

.accordion-button {
  background: transparent;
  border: none;
  padding: 24px 28px;
  font-size: 17px;
  font-weight: 600;
  color: var(--black);
  display: flex;
  align-items: center;
  justify-content: space-between;
  width: 100%;
  text-align: right;
  cursor: pointer;
  transition: all 0.3s ease;
  position: relative;
}

.accordion-button::before {
  content: '';
  position: absolute;
  right: 0;
  top: 50%;
  transform: translateY(-50%);
  width: 4px;
  height: 0;
  background: var(--primary);
  border-radius: 0 4px 4px 0;
  transition: height 0.3s ease;
}

.accordion-button:not(.collapsed)::before {
  height: 40px;
}

.accordion-button:not(.collapsed) {
  color: var(--primary);
  background: rgba(102, 126, 234, 0.05);
}

.accordion-button .icon {
  width: 36px;
  height: 36px;
  background: var(--white);
  border-radius: 10px;
  display: flex;
  align-items: center;
  justify-content: center;
  transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
  flex-shrink: 0;
  margin-right: 16px;
}

.accordion-button:not(.collapsed) .icon {
  background: var(--primary);
  transform: rotate(180deg);
}

.accordion-button .icon svg {
  width: 20px;
  height: 20px;
  stroke: var(--black);
  transition: stroke 0.3s ease;
}

.accordion-button:not(.collapsed) .icon svg {
  stroke: white;
}

.accordion-button::after {
  display: none;
}

.accordion-body {
  padding: 0 28px 24px;
  padding-right: 36px;
}

.accordion-body p {
  font-size: 15px;
  line-height: 1.8;
  color: var(--light-black);
  margin: 0;
}

/* CTA Section */
.cta-section {
  background: linear-gradient(135deg, #667eea, #764ba2);
  padding: 56px;
  border-radius: 20px;
  text-align: center;
  margin-top: 56px;
  position: relative;
  overflow: hidden;
}

.cta-section::before {
  content: '';
  position: absolute;
  top: -50%;
  right: -20%;
  width: 500px;
  height: 500px;
  background: rgba(255, 255, 255, 0.1);
  border-radius: 50%;
}

.cta-section h2 {
  font-size: 36px;
  font-weight: 700;
  color: white;
  margin-bottom: 16px;
  position: relative;
  z-index: 1;
}

.cta-section p {
  font-size: 18px;
  color: rgba(255, 255, 255, 0.9);
  margin-bottom: 32px;
  position: relative;
  z-index: 1;
}

.cta-button {
  background: white;
  color: var(--primary);
  padding: 18px 40px;
  border-radius: 12px;
  font-size: 16px;
  font-weight: 600;
  text-decoration: none;
  display: inline-flex;
  align-items: center;
  gap: 10px;
  transition: all 0.3s ease;
  position: relative;
  z-index: 1;
  box-shadow: 0 8px 24px rgba(0, 0, 0, 0.2);
}

.cta-button:hover {
  transform: translateY(-4px);
  box-shadow: 0 12px 32px rgba(0, 0, 0, 0.3);
  color: var(--primary);
}

.cta-button svg {
  width: 20px;
  height: 20px;
  stroke: var(--primary);
}

/* Dark Mode */
.dark-theme .services-hero h1,
.dark-theme .process-section h2,
.dark-theme .why-choose-section h2,
.dark-theme .faq-section h2,
.dark-theme .tech-section h2 {
  color: var(--dark-theme-white);
}

.dark-theme .services-hero p,
.dark-theme .process-section .section-desc,
.dark-theme .faq-section .section-desc {
  color: var(--dark-theme-light-white);
}

.dark-theme .service-card,
.dark-theme .why-card,
.dark-theme .tech-section,
.dark-theme .accordion-item {
  background: var(--dark-theme-black);
}

.dark-theme .service-card h3,
.dark-theme .process-step h4,
.dark-theme .why-card h4,
.dark-theme .accordion-button {
  color: var(--dark-theme-white);
}

.dark-theme .service-card p,
.dark-theme .service-features li,
.dark-theme .process-step p,
.dark-theme .why-card p,
.dark-theme .accordion-body p {
  color: var(--dark-theme-light-white);
}

.dark-theme .tech-item {
  background: var(--dark-theme-bg);
}

.dark-theme .step-number {
  background: var(--dark-theme-black);
}

.dark-theme .process-step:hover .step-number {
  background: var(--primary);
}

.dark-theme .accordion-button .icon {
  background: var(--dark-theme-bg);
}

.dark-theme .accordion-button:not(.collapsed) .icon {
  background: var(--primary);
}

.dark-theme .accordion-button .icon svg {
  stroke: var(--dark-theme-white);
}

.dark-theme .accordion-button:not(.collapsed) .icon svg {
  stroke: white;
}

/* Responsive */
@media (max-width: 1024px) {
  .services-grid {
    grid-template-columns: 1fr;
  }
  
  .process-steps {
    grid-template-columns: repeat(2, 1fr);
  }
  
  .process-steps::before {
    display: none;
  }
  
  .tech-grid {
    grid-template-columns: repeat(6, 1fr);
  }
  
  .why-grid {
    grid-template-columns: 1fr;
  }
}

@media (max-width: 768px) {
  .services-hero h1 {
    font-size: 28px;
  }
  
  .services-hero p {
    font-size: 16px;
  }
  
  /* Technologies Section - نسخه کاملاً تست شده */
.tech-section {
  background: var(--background);
  padding: 40px 32px;
  border-radius: 16px;
  margin-bottom: 56px;
  overflow: hidden; /* مهم: جلوگیری از بیرون زدن */
}

.tech-section h2 {
  font-size: 28px;
  font-weight: 700;
  color: var(--black);
  margin-bottom: 32px;
  text-align: center;
}

.tech-grid {
  display: grid;
  grid-template-columns: repeat(8, 1fr); /* 8 ستون برای 8 آیکون */
  gap: 20px;
  width: 100%;
  max-width: 100%;
}

.tech-item {
  background: var(--white);
  border-radius: 12px;
  padding: 16px;
  display: flex;
  align-items: center;
  justify-content: center;
  aspect-ratio: 1;
  transition: all 0.3s ease;
  position: relative;
  cursor: pointer;
  border: 2px solid transparent;
  width: 100%; /* اضافه شد */
  box-sizing: border-box; /* مهم */
}

.tech-item:hover {
  transform: translateY(-6px);
  box-shadow: 0 8px 20px rgba(102, 126, 234, 0.15);
  border-color: rgba(102, 126, 234, 0.2);
}

.tech-item img {
  width: 40px;
  height: 40px;
  object-fit: contain;
}

.tech-item::after {
  content: attr(data-name);
  position: absolute;
  bottom: -36px;
  left: 50%;
  transform: translateX(-50%) translateY(10px);
  background: var(--black);
  color: white;
  padding: 8px 14px;
  border-radius: 8px;
  font-size: 13px;
  font-weight: 600;
  white-space: nowrap;
  opacity: 0;
  pointer-events: none;
  transition: all 0.3s ease;
  z-index: 10;
}

.tech-item::before {
  content: '';
  position: absolute;
  bottom: -8px;
  left: 50%;
  transform: translateX(-50%) translateY(10px);
  width: 0;
  height: 0;
  border-left: 6px solid transparent;
  border-right: 6px solid transparent;
  border-bottom: 6px solid var(--black);
  opacity: 0;
  transition: all 0.3s ease;
  z-index: 10;
}

.tech-item:hover::after {
  transform: translateX(-50%) translateY(0);
  opacity: 1;
}

.tech-item:hover::before {
  transform: translateX(-50%) translateY(0);
  opacity: 1;
}

/* Dark Mode */
.dark-theme .tech-section {
  background: var(--dark-theme-black);
}

.dark-theme .tech-section h2 {
  color: var(--dark-theme-white);
}

.dark-theme .tech-item {
  background: var(--dark-theme-bg);
}

.dark-theme .tech-item::after,
.dark-theme .tech-item::before {
  background: var(--dark-theme-white);
  color: var(--dark-theme-black);
}

.dark-theme .tech-item::before {
  border-bottom-color: var(--dark-theme-white);
}

/* Responsive - تست شده */
@media (max-width: 1024px) {
  .tech-grid {
    grid-template-columns: repeat(4, 1fr); /* 4 ستون */
    gap: 16px;
  }
  
  .tech-item {
    padding: 14px;
  }
  
  .tech-item img {
    width: 36px;
    height: 36px;
  }
}

@media (max-width: 768px) {
  .tech-section {
    padding: 32px 24px;
  }
  
  .tech-grid {
    grid-template-columns: repeat(4, 1fr);
    gap: 14px;
  }
  
  .tech-item {
    padding: 12px;
  }
  
  .tech-item img {
    width: 34px;
    height: 34px;
  }
  
  .tech-item::after {
    font-size: 11px;
    padding: 6px 10px;
  }
}

@media (max-width: 480px) {
  .tech-section {
    padding: 28px 20px;
  }
  
  .tech-grid {
    grid-template-columns: repeat(4, 1fr);
    gap: 10px;
  }
  
  .tech-item {
    padding: 10px;
  }
  
  .tech-item img {
    width: 30px;
    height: 30px;
  }
}
  .cta-section {
    padding: 40px 24px;
  }
  
  .cta-section h2 {
    font-size: 28px;
  }
  
  .accordion-button {
    font-size: 16px;
    padding: 20px;
  }
  
  .accordion-body {
    padding: 0 20px 20px;
    padding-right: 28px;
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
                  <div class="services-hero">
                    <h1>خدماتی که <span>ارائه می‌دهم</span></h1>
                    <p>با تجربه عملی در پروژه‌های واقعی، از طراحی رابط کاربری تا توسعه کامل وب‌سایت با کدنویسی دستی، آماده‌ام تا ایده‌های شما را به محصولات کاربردی تبدیل کنم. تمرکز من روی کیفیت، سرعت و راه‌حل‌های عملی است.</p>
                  </div>

                  <!-- Services Grid -->
                  <div class="services-grid">
                    
                    <!-- UI/UX Design -->
                    <div class="service-card">
                      <div class="service-icon">
                        <img src="https://skillicons.dev/icons?i=figma" alt="UI/UX Design">
                      </div>
                      <h3>طراحی رابط کاربری UI/UX</h3>
                      <p>طراحی رابط‌های کاربری مدرن و کاربرپسند با Figma که نه‌تنها زیبا، بلکه قابل پیاده‌سازی و کاربردی هستند.</p>
                      <ul class="service-features">
                        <li>طراحی واکنشگرا برای موبایل و دسکتاپ</li>
                        <li>پروتوتایپ و Wireframe با Figma</li>
                        <li>طراحی صفحات فرود و داشبورد</li>
                        <li>تجربه در پروژه‌هایی مانند شیعه میم</li>
                      </ul>
                    </div>

                    <!-- Web Development -->
                    <div class="service-card">
                      <div class="service-icon">
                        <img src="https://skillicons.dev/icons?i=js" alt="Web Development">
                      </div>
                      <h3>توسعه وب Front-End</h3>
                      <p>ساخت وب‌سایت‌های استاندارد و بهینه با HTML، CSS، JavaScript و Bootstrap - از صفر تا محصول نهایی.</p>
                      <ul class="service-features">
                        <li>کدنویسی دستی و تمیز (Hand-coded)</li>
                        <li>ریسپانسیو و سازگار با تمام دستگاه‌ها</li>
                        <li>انیمیشن و تعاملات کاربری با CSS/JS</li>
                        <li>بهینه‌سازی سرعت و عملکرد</li>
                      </ul>
                    </div>

                    <!-- WordPress Development -->
                    <div class="service-card">
                      <div class="service-icon">
                        <img src="https://skillicons.dev/icons?i=wordpress" alt="WordPress">
                      </div>
                      <h3>توسعه وردپرس</h3>
                      <p>ساخت و سفارشی‌سازی وب‌سایت‌های وردپرسی - از سایت‌های خبری تا فروشگاه‌های آنلاین، با تجربه عملی.</p>
                      <ul class="service-features">
                        <li>سایت‌های خبری و مجله‌ای</li>
                        <li>فروشگاه آنلاین (WooCommerce)</li>
                        <li>سفارشی‌سازی قالب و تم</li>
                        <li>راه‌اندازی و مدیریت هاست</li>
                      </ul>
                    </div>

                    <!-- PHP/MySQL Development -->
                    <div class="service-card">
                      <div class="service-icon">
                        <img src="https://skillicons.dev/icons?i=php" alt="PHP">
                      </div>
                      <h3>برنامه‌نویسی PHP/MySQL</h3>
                      <p>توسعه وب‌سایت‌های سفارشی با PHP خالص و MySQL - ساختار ماژولار و قابل توسعه برای نیازهای خاص.</p>
                      <ul class="service-features">
                        <li>ساخت وب‌سایت از صفر با کد دستی</li>
                        <li>پایگاه داده MySQL و ساختار ماژولار</li>
                        <li>پنل مدیریت و داشبورد</li>
                        <li>سیستم‌های دانلود و آپلود فایل</li>
                      </ul>
                    </div>

                    <!-- Graphic Design -->
                    <div class="service-card">
                      <div class="service-icon">
                        <img src="https://skillicons.dev/icons?i=ps" alt="Photoshop">
                      </div>
                      <h3>طراحی گرافیک</h3>
                      <p>طراحی بنر، پوستر و محتوای بصری حرفه‌ای با Photoshop - تجربه بیش از 10 پروژه پوستر رستورانی.</p>
                      <ul class="service-features">
                        <li>بنر و پوستر تبلیغاتی</li>
                        <li>طراحی برای شبکه‌های اجتماعی</li>
                        <li>ویرایش و رتوش تصاویر</li>
                        <li>قالب‌های آماده و سفارشی</li>
                      </ul>
                    </div>

                    <!-- PowerPoint Design -->
                    <div class="service-card">
                      <div class="service-icon">
                        <svg viewBox="0 0 48 48" fill="none">
                          <rect width="48" height="48" rx="8" fill="#D04423"/>
                          <path d="M16 14h8c3.866 0 7 3.134 7 7s-3.134 7-7 7h-4v6h-4V14zm4 10h4c1.657 0 3-1.343 3-3s-1.343-3-3-3h-4v6z" fill="white"/>
                        </svg>
                      </div>
                      <h3>طراحی پاورپوینت</h3>
                      <p>ساخت پرزنتیشن‌های حرفه‌ای و جذاب - با تجربه بیش از 100 پروژه تکمیل شده و فروخته شده.</p>
                      <ul class="service-features">
                        <li>پرزنتیشن‌های کسب‌وکار و آموزشی</li>
                        <li>طراحی سفارشی و استفاده از قالب</li>
                        <li>اسلایدهای تعاملی و جذاب</li>
                        <li>تحویل سریع و با کیفیت</li>
                      </ul>
                    </div>

                  </div>

                  <!-- Process Section -->
                  <div class="process-section">
                    <h2>فرآیند کار من</h2>
                    <p class="section-desc">از ایده اولیه تا محصول نهایی، با شما همراه هستم</p>
                    
                    <div class="process-steps">
                      <div class="process-step">
                        <div class="step-number">۱</div>
                        <h4>کشف و تحلیل</h4>
                        <p>درک کامل نیازها، اهداف و مخاطبان پروژه</p>
                      </div>
                      
                      <div class="process-step">
                        <div class="step-number">۲</div>
                        <h4>طراحی و برنامه‌ریزی</h4>
                        <p>ایجاد استراتژی و طراحی اولیه</p>
                      </div>
                      
                      <div class="process-step">
                        <div class="step-number">۳</div>
                        <h4>توسعه و پیاده‌سازی</h4>
                        <p>کدنویسی و ساخت محصول با کیفیت بالا</p>
                      </div>
                      
                      <div class="process-step">
                        <div class="step-number">۴</div>
                        <h4>تست و تحویل</h4>
                        <p>آزمایش کامل و تحویل پروژه آماده</p>
                      </div>
                    </div>
                  </div>


                  <!-- Technologies Section -->
                  <div class="tech-section">
                    <h2>تکنولوژی‌ها و ابزارهای من</h2>
                    <div class="tech-grid">
                      <div class="tech-item" data-name="Figma">
                        <img src="https://skillicons.dev/icons?i=figma" alt="Figma">
                      </div>
                      <div class="tech-item" data-name="Photoshop">
                        <img src="https://skillicons.dev/icons?i=ps" alt="Photoshop">
                      </div>
                      <div class="tech-item" data-name="Illustrator">
                        <img src="https://skillicons.dev/icons?i=ai" alt="Illustrator">
                      </div>
                      <div class="tech-item" data-name="Premiere">
                        <img src="https://skillicons.dev/icons?i=pr" alt="Premiere">
                      </div>
                      <div class="tech-item" data-name="PHP">
                        <img src="https://skillicons.dev/icons?i=php" alt="PHP">
                      </div>
                      <div class="tech-item" data-name="WordPress">
                        <img src="https://skillicons.dev/icons?i=wordpress" alt="WordPress">
                      </div>
                      <div class="tech-item" data-name="MySQL">
                        <img src="https://skillicons.dev/icons?i=mysql" alt="MySQL">
                      </div>
                    </div>
                  </div>

                  <!-- Why Choose Section -->
                  <div class="why-choose-section">
                    <h2>چرا با من کار کنید؟</h2>
                    <div class="why-grid">
                      
                      <div class="why-card">
                        <div class="why-icon">💻</div>
                        <h4>کدنویسی دستی و تمیز</h4>
                        <p>کد نویسی از صفر با ساختار ماژولار و قابل توسعه، بدون وابستگی زیاد به کتابخانه‌های سنگین.</p>
                      </div>
                      
                      <div class="why-card">
                        <div class="why-icon">🎯</div>
                        <h4>تجربه واقعی پروژه</h4>
                        <p>کار روی پروژه‌های واقعی از جمله سایت‌های خبری، فروشگاهی، و پلتفرم‌های محتوایی.</p>
                      </div>
                      
                      <div class="why-card">
                        <div class="why-icon">⚡</div>
                        <h4>یادگیری سریع</h4>
                        <p>توانایی یادگیری سریع تکنولوژی‌های جدید و سازگاری با نیازهای مختلف پروژه.</p>
                      </div>
                      
                      <div class="why-card">
                        <div class="why-icon">🔧</div>
                        <h4>حل مسئله خلاقانه</h4>
                        <p>رویکرد عملی و خلاق برای حل چالش‌ها و پیاده‌سازی ایده‌های شما.</p>
                      </div>
                      
                      <div class="why-card">
                        <div class="why-icon">📱</div>
                        <h4>طراحی ریسپانسیو</h4>
                        <p>تمام پروژه‌ها کاملاً بهینه و سازگار با موبایل، تبلت و دسکتاپ.</p>
                      </div>
                      
                      <div class="why-card">
                        <div class="why-icon">💬</div>
                        <h4>ارتباط مستقیم و سریع</h4>
                        <p>پاسخگویی سریع و ارتباط شفاف در طول پروژه از طریق تلگرام یا ایمیل.</p>
                      </div>
                      
                    </div>
                  </div>

                  <!-- FAQ Section -->
                  <div class="faq-section">
                    <h2>سوالات متداول</h2>
                    <p class="section-desc">پاسخ سوالاتی که معمولاً درباره خدمات من پرسیده می‌شود</p>
                    
                    <div class="faq-container">
                      <div class="accordion" id="servicesAccordion">
                        
                        <div class="accordion-item">
                          <h4 class="accordion-header">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq1" aria-expanded="true">
                              <span class="icon">
                                <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2">
                                  <path d="M8 3v10M3 8h10"/>
                                </svg>
                              </span>
                              آیا از فریمورک‌هایی مثل React یا Laravel استفاده می‌کنید؟
                            </button>
                          </h4>
                          <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#servicesAccordion">
                            <div class="accordion-body">
                              <p>در حال حاضر، تمرکز من روی کدنویسی دستی با HTML، CSS، JavaScript و PHP خالص است که به من امکان می‌دهد پروژه‌های سبک‌تر و قابل کنترل‌تر بسازم. منطق فریمورک‌ها را می‌دانم و در صورت نیاز پروژه، آماده‌ام سریع یاد بگیرم و استفاده کنم.</p>
                            </div>
                          </div>
                        </div>
                          <hr>
                        <div class="accordion-item">
                          <h4 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                              <span class="icon">
                                <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2">
                                  <path d="M8 3v10M3 8h10"/>
                                </svg>
                              </span>
                              آیا می‌توانید وب‌سایت را روی سرور بگذارید؟
                            </button>
                          </h4>
                          <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#servicesAccordion">
                            <div class="accordion-body">
                              <p>بله، تجربه کار با هاست و سرور را دارم. می‌توانم وب‌سایت را آپلود کنم، وردپرس راه‌اندازی کنم، و تنظیمات اولیه را انجام دهم. همچنین با مدیریت پایگاه داده MySQL آشنا هستم.</p>
                            </div>
                          </div>
                        </div>
                          <hr>
                        <div class="accordion-item">
                          <h4 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                              <span class="icon">
                                <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2">
                                  <path d="M8 3v10M3 8h10"/>
                                </svg>
                              </span>
                              چه نوع پروژه‌هایی قبلاً انجام داده‌اید؟
                            </button>
                          </h4>
                          <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#servicesAccordion">
                            <div class="accordion-body">
                              <p>پروژه‌های مختلفی شامل سایت‌های خبری وردپرس، سیستم دانلود کتاب با PHP، طراحی UI برای پلتفرم شیعه میم، وب‌سایت مدرسه سلمان فارسی، و بیش از 100 پروژه پاورپوینت انجام داده‌ام. همچنین تجربه طراحی بنر و پوستر برای رستوران‌ها را دارم.</p>
                            </div>
                          </div>
                        </div>

                      </div>
                    </div>
                  </div>

                  <!-- CTA Section -->
                  <div class="cta-section">
                    <h2>پروژه‌ای در ذهن دارید؟</h2>
                    <p>بیایید درباره‌اش صحبت کنیم و آن را به واقعیت تبدیل کنیم</p>
                    <a href="contact.php" class="cta-button">
                      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                      </svg>
                      تماس با من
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