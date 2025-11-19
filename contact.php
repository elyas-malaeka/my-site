<?php include 'include/head.php'; ?>
<style>
/* Contact Page - Clean & Professional Design */

/* Hero Section */
.contact-hero {
  margin-bottom: 48px;
}

.contact-hero h1 {
  font-size: 40px;
  font-weight: 700;
  color: var(--black);
  margin-bottom: 16px;
  line-height: 1.2;
}

.contact-hero h1 span {
  color: var(--primary);
}

.contact-hero p {
  font-size: 18px;
  color: var(--light-black);
  line-height: 1.7;
  max-width: 600px;
}

/* Modern Form Design */
.contact-form-wrapper {
  background: var(--background);
  padding: 40px;
  border-radius: 16px;
  margin-bottom: 56px;
}

.contact-form-wrapper h2 {
  font-size: 28px;
  font-weight: 700;
  color: var(--black);
  margin-bottom: 24px;
}

.contact-form-wrapper p.form-desc {
  font-size: 16px;
  color: var(--light-black);
  margin-bottom: 32px;
  line-height: 1.6;
}

.form-group {
  margin-bottom: 24px;
}

.form-label {
  font-size: 14px;
  font-weight: 600;
  color: var(--black);
  margin-bottom: 8px;
  display: block;
}

.form-control {
  width: 100%;
  padding: 16px 20px;
  border: 2px solid var(--border);
  border-radius: 12px;
  font-size: 15px;
  transition: all 0.3s ease;
  background: var(--white);
}

.form-control:focus {
  border-color: var(--primary);
  box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
  outline: none;
}

.form-select {
  width: 100%;
  padding: 16px 20px;
  border: 2px solid var(--border);
  border-radius: 12px;
  font-size: 15px;
  transition: all 0.3s ease;
  background: var(--white);
  cursor: pointer;
}

.form-select:focus {
  border-color: var(--primary);
  box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
  outline: none;
}

textarea.form-control {
  resize: vertical;
  min-height: 120px;
}

.submit-btn {
  background: linear-gradient(135deg, #667eea, #764ba2);
  color: white;
  border: none;
  padding: 18px 40px;
  border-radius: 12px;
  font-size: 16px;
  font-weight: 600;
  cursor: pointer;
  transition: all 0.3s ease;
  display: inline-flex;
  align-items: center;
  gap: 10px;
  box-shadow: 0 8px 24px rgba(102, 126, 234, 0.3);
}

.submit-btn:hover {
  transform: translateY(-2px);
  box-shadow: 0 12px 32px rgba(102, 126, 234, 0.4);
}

.submit-btn svg {
  width: 20px;
  height: 20px;
  stroke: white;
}

/* FAQ Modern Design - Beautiful & Clean */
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
  line-height: 1.6;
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

/* Map Section */
.contact-map-area {
  margin-top: 56px;
  border-radius: 16px;
  overflow: hidden;
  height: 400px;
  box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
}

.contact-map-area iframe {
  width: 100%;
  height: 100%;
  border: none;
}

/* Response Messages */
.ajax-response {
  margin-top: 20px;
  padding: 16px 24px;
  border-radius: 12px;
  font-size: 15px;
  font-weight: 500;
  display: none;
}

.ajax-response.success {
  background: rgba(34, 197, 94, 0.1);
  border: 2px solid rgba(34, 197, 94, 0.3);
  color: #16a34a;
}

.ajax-response.error {
  background: rgba(239, 68, 68, 0.1);
  border: 2px solid rgba(239, 68, 68, 0.3);
  color: #dc2626;
}

/* Dark Mode */
.dark-theme .contact-hero h1 {
  color: var(--dark-theme-white);
}

.dark-theme .contact-hero h1 span {
  color: var(--primary);
}

.dark-theme .contact-hero p {
  color: var(--dark-theme-light-white);
}
.dark-theme .contact-form-wrapper,
.dark-theme .accordion-item {
  background: var(--dark-theme-black);
}

.dark-theme .contact-form-wrapper h2,
.dark-theme .faq-section h2,
.dark-theme .accordion-button {
  color: var(--dark-theme-white);
}

.dark-theme .contact-form-wrapper .form-desc,
.dark-theme .faq-section .section-desc {
  color: var(--dark-theme-light-white);
}

.dark-theme .form-control,
.dark-theme .form-select {
  background: var(--dark-theme-bg);
  border-color: var(--black);
  color: var(--dark-theme-white);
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

.dark-theme .accordion-body p {
  color: var(--dark-theme-light-white);
}

/* Responsive */
@media (max-width: 768px) {
  .contact-hero h1 {
    font-size: 32px;
  }

  .contact-hero p {
    font-size: 16px;
  }

  .contact-form-wrapper {
    padding: 24px;
  }

  .contact-cards {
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
                  
                  <!-- Hero Section -->
                  <div class="contact-hero">
                    <h1>بیایید 👋 با هم <span>صحبت کنیم</span></h1>
                    <p>آماده‌ام تا ایده‌های شما را به واقعیت دیجیتال تبدیل کنم. از طراحی UI/UX گرفته تا توسعه کامل وب، در کنارتان هستم تا پروژه‌ای حرفه‌ای و منحصربه‌فرد بسازیم.</p>
                  </div>

                  <!-- Contact Form -->
                  <div class="contact-form-wrapper">
                    <h2>فرم تماس</h2>
                    <p class="form-desc">فرم زیر را تکمیل کنید تا در اسرع وقت با شما تماس بگیرم.</p>
                    <form id="contact-form" action="assets/mail.php" method="POST">
                      <div class="row gx-3">
                        <div class="col-md-6">
                          <div class="form-group">
                            <label class="form-label">نام و نام خانوادگی *</label>
                            <input name="name" required type="text" class="form-control" placeholder="نام کامل خود را وارد کنید">
                          </div>
                        </div>
                        <div class="col-md-6">
                          <div class="form-group">
                            <label class="form-label">ایمیل *</label>
                            <input name="email" required type="email" class="form-control" placeholder="example@email.com">
                          </div>
                        </div>
                        <div class="col-md-6">
                          <div class="form-group">
                            <label class="form-label">موضوع *</label>
                            <input name="subject" required type="text" class="form-control" placeholder="موضوع پیام">
                          </div>
                        </div>
                        <div class="col-md-6">
                          <div class="form-group">
                            <label class="form-label">بودجه پروژه</label>
                            <select name="budget" class="form-select">
                              <option value="">انتخاب محدوده بودجه (اختیاری)</option>
                              <option value="small">پروژه کوچک</option>
                              <option value="medium">پروژه متوسط</option>
                              <option value="large">پروژه بزرگ</option>
                              <option value="enterprise">پروژه سازمانی</option>
                            </select>
                          </div>
                        </div>
                        <div class="col-md-12">
                          <div class="form-group">
                            <label class="form-label">پیام شما *</label>
                            <textarea name="message" required class="form-control" rows="5" placeholder="جزئیات پروژه یا سوال خود را بنویسید..."></textarea>
                          </div>
                        </div>
                        <div class="col-md-12">
                          <button class="submit-btn" type="submit">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                              <line x1="22" y1="2" x2="11" y2="13"/>
                              <polygon points="22 2 15 22 11 13 2 9 22 2"/>
                            </svg>
                            ارسال پیام
                          </button>
                          <p class="ajax-response"></p>
                        </div>
                      </div>
                    </form>
                  </div>

                  <!-- FAQ Section -->
                  <div class="faq-section">
                    <h2>سوالات متداول</h2>
                    <p class="section-desc">پاسخ سوالاتی که معمولاً از من پرسیده می‌شود.</p>
                    <div class="faq-container">
                      <div class="accordion" id="faqAccordion">
                      
                      <div class="accordion-item">
                        <h4 class="accordion-header">
                          <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq1" aria-expanded="true">
                            <span class="icon">
                              <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M8 3v10M3 8h10"/>
                              </svg>
                            </span>
                            چه مدت زمان برای تحویل پروژه نیاز است؟
                          </button>
                        </h4>
                        <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                          <div class="accordion-body">
                            <p>مدت زمان تحویل به نوع و پیچیدگی پروژه بستگی دارد. یک طراحی UI ساده ممکن است ۳-۵ روز کاری، یک سایت وردپرس متوسط ۲-۳ هفته، و پروژه‌های سفارشی با PHP حدود ۳-۶ هفته زمان نیاز داشته باشد. در اولین جلسه، تایم‌لاین دقیق پروژه شما مشخص می‌شود.</p>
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
                            هزینه خدمات چگونه تعیین می‌شود؟
                          </button>
                        </h4>
                        <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                          <div class="accordion-body">
                            <p>هزینه‌ها بر اساس نوع پروژه، ویژگی‌های مورد نیاز، و زمان تحویل محاسبه می‌شود. پس از بررسی دقیق نیازهای شما، پیشنهاد قیمت منصفانه و شفاف ارائه می‌دهم. برای دریافت قیمت دقیق، لطفاً فرم تماس را تکمیل کنید یا مستقیماً از طریق تلگرام با من در ارتباط باشید.</p>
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
                            چه نوع پروژه‌هایی را می‌پذیرید؟
                          </button>
                        </h4>
                        <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                          <div class="accordion-body">
                            <p>من در زمینه طراحی رابط کاربری (UI/UX)، توسعه وردپرس، برنامه‌نویسی سفارشی با PHP/MySQL، و پیاده‌سازی طراحی‌های Figma فعالیت می‌کنم. از وب‌سایت‌های شخصی و پورتفولیو گرفته تا فروشگاه‌های آنلاین، سیستم‌های مدیریت محتوا، و پنل‌های مدیریتی. اگر پروژه شما در این حوزه‌ها باشد، خوشحال می‌شوم همکاری کنیم.</p>
                          </div>
                        </div>
                      </div>

                    </div>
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