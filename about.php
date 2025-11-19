<?php include 'include/head.php'; ?>
<style>
/* About Page - Personal & Professional */

/* Hero Section */
.about-hero {
  margin-bottom: 56px;
}

.about-hero h1 {
  font-size: 40px;
  font-weight: 700;
  color: var(--black);
  margin-bottom: 16px;
  line-height: 1.2;
}

.about-hero h1 span {
  background: linear-gradient(135deg, #667eea, #764ba2);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  background-clip: text;
}

.about-hero p {
  font-size: 18px;
  color: var(--light-black);
  line-height: 1.8;
  max-width: 680px;
}

/* Story Section */
.story-section {
  background: var(--background);
  padding: 40px;
  border-radius: 16px;
  margin-bottom: 48px;
  line-height: 1.9;
}

.story-section h2 {
  font-size: 28px;
  font-weight: 700;
  color: var(--black);
  margin-bottom: 24px;
}

.story-section p {
  font-size: 16px;
  color: var(--light-black);
  margin-bottom: 16px;
  text-align: justify;
}

.story-section p:last-child {
  margin-bottom: 0;
}

/* Stats Section */
.stats-section {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 24px;
  margin-bottom: 56px;
}

.stat-card {
  background: var(--background);
  padding: 32px;
  border-radius: 16px;
  text-align: center;
  transition: all 0.3s ease;
  border: 2px solid transparent;
}

.stat-card:hover {
  transform: translateY(-4px);
  border-color: rgba(102, 126, 234, 0.2);
  box-shadow: 0 8px 24px rgba(102, 126, 234, 0.1);
}

.stat-number {
  font-size: 42px;
  font-weight: 700;
  color: var(--primary);
  margin-bottom: 8px;
  display: block;
}

.stat-label {
  font-size: 15px;
  color: var(--light-black);
  font-weight: 500;
}

/* Timeline Section */
.timeline-section {
  margin-bottom: 56px;
}

.timeline-section h2 {
  font-size: 28px;
  font-weight: 700;
  color: var(--black);
  margin-bottom: 32px;
}

.timeline {
  position: relative;
  padding-right: 40px;
}

.timeline::before {
  content: '';
  position: absolute;
  right: 0;
  top: 0;
  bottom: 0;
  width: 3px;
  background: linear-gradient(to bottom, var(--primary), rgba(102, 126, 234, 0.2));
}

.timeline-item {
  position: relative;
  padding-bottom: 40px;
}

.timeline-item:last-child {
  padding-bottom: 0;
}

.timeline-dot {
  position: absolute;
  right: -9px;
  top: 0;
  width: 20px;
  height: 20px;
  background: var(--primary);
  border-radius: 50%;
  border: 4px solid var(--white);
  box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.2);
}

.timeline-content {
  background: var(--background);
  padding: 24px;
  border-radius: 12px;
  margin-left: 30px;
  transition: all 0.3s ease;
}

.timeline-content:hover {
  transform: translateX(-4px);
  box-shadow: 0 4px 16px rgba(0, 0, 0, 0.08);
}

.timeline-year {
  font-size: 13px;
  font-weight: 600;
  color: var(--primary);
  margin-bottom: 8px;
  display: inline-block;
  background: rgba(102, 126, 234, 0.1);
  padding: 4px 12px;
  border-radius: 6px;
}

.timeline-content h3 {
  font-size: 18px;
  font-weight: 600;
  color: var(--black);
  margin-bottom: 8px;
}

.timeline-content p {
  font-size: 14px;
  color: var(--light-black);
  line-height: 1.7;
  margin: 0;
}

/* Skills Section */
.skills-section {
  margin-bottom: 56px;
}

.skills-section h2 {
  font-size: 28px;
  font-weight: 700;
  color: var(--black);
  margin-bottom: 32px;
}

.skills-grid {
  display: grid;
  grid-template-columns: repeat(2, 1fr);
  gap: 24px;
}

.skill-category {
  background: var(--background);
  padding: 28px;
  border-radius: 16px;
}

.skill-category h3 {
  font-size: 18px;
  font-weight: 600;
  color: var(--black);
  margin-bottom: 20px;
  display: flex;
  align-items: center;
  gap: 10px;
}

.skill-category h3 .icon {
  font-size: 24px;
}

.skill-list {
  display: flex;
  flex-direction: column;
  gap: 14px;
}

.skill-item {
  display: flex;
  flex-direction: column;
  gap: 8px;
}

.skill-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.skill-name {
  font-size: 14px;
  font-weight: 600;
  color: var(--black);
}

.skill-level {
  font-size: 12px;
  color: var(--light-black);
  font-weight: 500;
}

.skill-bar {
  width: 100%;
  height: 8px;
  background: var(--white);
  border-radius: 10px;
  overflow: hidden;
}

.skill-progress {
  height: 100%;
  background: linear-gradient(90deg, #667eea, #764ba2);
  border-radius: 10px;
  transition: width 1s ease;
}

/* Values Section */
.values-section {
  margin-bottom: 56px;
}

.values-section h2 {
  font-size: 28px;
  font-weight: 700;
  color: var(--black);
  margin-bottom: 32px;
}

.values-grid {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 24px;
}

.value-card {
  background: var(--background);
  padding: 32px;
  border-radius: 16px;
  text-align: center;
  transition: all 0.3s ease;
}

.value-card:hover {
  transform: translateY(-4px);
  box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08);
}

.value-icon {
  font-size: 48px;
  margin-bottom: 16px;
}

.value-card h3 {
  font-size: 18px;
  font-weight: 600;
  color: var(--black);
  margin-bottom: 12px;
}

.value-card p {
  font-size: 14px;
  color: var(--light-black);
  line-height: 1.7;
}

/* Languages Section */
.languages-section {
  background: var(--background);
  padding: 40px;
  border-radius: 16px;
  margin-bottom: 56px;
}

.languages-section h2 {
  font-size: 24px;
  font-weight: 700;
  color: var(--black);
  margin-bottom: 24px;
}

.languages-grid {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 20px;
}

.language-item {
  display: flex;
  flex-direction: column;
  gap: 8px;
}

.language-header {
  display: flex;
  align-items: center;
  gap: 10px;
}

.language-flag {
  font-size: 24px;
}

.language-info h4 {
  font-size: 16px;
  font-weight: 600;
  color: var(--black);
  margin: 0;
}

.language-info p {
  font-size: 13px;
  color: var(--light-black);
  margin: 0;
}

/* Goals Section */
.goals-section {
  margin-bottom: 56px;
}

.goals-section h2 {
  font-size: 28px;
  font-weight: 700;
  color: var(--black);
  margin-bottom: 24px;
}

.goals-grid {
  display: grid;
  grid-template-columns: repeat(2, 1fr);
  gap: 24px;
}

.goal-card {
  background: var(--background);
  padding: 28px;
  border-radius: 16px;
  border-right: 4px solid var(--primary);
  transition: all 0.3s ease;
}

.goal-card:hover {
  transform: translateX(-4px);
  box-shadow: 0 4px 16px rgba(102, 126, 234, 0.1);
}

.goal-card h3 {
  font-size: 18px;
  font-weight: 600;
  color: var(--black);
  margin-bottom: 12px;
}

.goal-card p {
  font-size: 14px;
  color: var(--light-black);
  line-height: 1.7;
  margin: 0;
}

/* CTA Section */
.cta-section {
  background: linear-gradient(135deg, #667eea, #764ba2);
  padding: 56px;
  border-radius: 20px;
  text-align: center;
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
  font-size: 32px;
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
.dark-theme .about-hero h1,
.dark-theme .story-section h2,
.dark-theme .timeline-section h2,
.dark-theme .skills-section h2,
.dark-theme .values-section h2,
.dark-theme .languages-section h2,
.dark-theme .goals-section h2 {
  color: var(--dark-theme-white);
}

.dark-theme .about-hero p,
.dark-theme .story-section p,
.dark-theme .timeline-content p,
.dark-theme .stat-label,
.dark-theme .skill-level,
.dark-theme .value-card p,
.dark-theme .language-info p,
.dark-theme .goal-card p {
  color: var(--dark-theme-light-white);
}

.dark-theme .story-section,
.dark-theme .stat-card,
.dark-theme .timeline-content,
.dark-theme .skill-category,
.dark-theme .value-card,
.dark-theme .languages-section,
.dark-theme .goal-card {
  background: var(--dark-theme-black);
}

.dark-theme .skill-category h3,
.dark-theme .timeline-content h3,
.dark-theme .skill-name,
.dark-theme .value-card h3,
.dark-theme .language-info h4,
.dark-theme .goal-card h3 {
  color: var(--dark-theme-white);
}

.dark-theme .skill-bar {
  background: var(--dark-theme-bg);
}

.dark-theme .timeline-dot {
  border-color: var(--dark-theme-black);
}

/* Responsive */
@media (max-width: 1024px) {
  .stats-section {
    grid-template-columns: repeat(2, 1fr);
  }
  
  .skills-grid {
    grid-template-columns: 1fr;
  }
  
  .values-grid {
    grid-template-columns: 1fr;
  }
  
  .goals-grid {
    grid-template-columns: 1fr;
  }
}

@media (max-width: 768px) {
  .about-hero h1 {
    font-size: 28px;
  }
  
  .about-hero p {
    font-size: 16px;
  }
  
  .stats-section {
    grid-template-columns: 1fr;
    gap: 16px;
  }
  
  .stat-card {
    padding: 24px;
  }
  
  .stat-number {
    font-size: 36px;
  }
  
  .story-section,
  .languages-section {
    padding: 28px 24px;
  }
  
  .timeline {
    padding-right: 30px;
  }
  
  .timeline-content {
    margin-left: 20px;
  }
  
  .languages-grid {
    grid-template-columns: 1fr;
  }
  
  .cta-section {
    padding: 40px 24px;
  }
  
  .cta-section h2 {
    font-size: 24px;
  }
  
  .cta-section p {
    font-size: 16px;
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
                  <div class="about-hero">
                    <h1>سلام، من <span>الیاس ملائکه</span> هستم</h1>
                    <p>توسعه‌دهنده وب و طراح رابط کاربری. با یادگیری خودآموز و کار روی پروژه‌های واقعی، مسیرم را در دنیای برنامه‌نویسی آغاز کردم. علاقه‌مند به خلق تجربیات دیجیتال کاربردی و زیبا.</p>
                  </div>

                  <!-- Stats Section -->
                  <div class="stats-section">
                    <div class="stat-card">
                      <span class="stat-number">100+</span>
                      <span class="stat-label">پروژه پاورپوینت</span>
                    </div>
                    <div class="stat-card">
                      <span class="stat-number">10+</span>
                      <span class="stat-label">طراحی گرافیک</span>
                    </div>
                    <div class="stat-card">
                      <span class="stat-number">2024</span>
                      <span class="stat-label">فارغ‌التحصیل</span>
                    </div>
                    <div class="stat-card">
                      <span class="stat-number">8</span>
                      <span class="stat-label">تکنولوژی اصلی</span>
                    </div>
                  </div>

                  <!-- Story Section -->
                  <div class="story-section">
                    <h2>داستان من</h2>
                    <p>
                      من در سال 2024 دیپلم برنامه‌نویسی کامپیوتر را به پایان رساندم و از همان زمان، تمرکزم را روی توسعه وب و طراحی UI قرار دادم. اگرچه هنوز تجربه کاری رسمی ندارم، اما با یادگیری خودآموز و کار روی پروژه‌های واقعی، توانسته‌ام مهارت‌های عملی خوبی کسب کنم.
                    </p>
                    <p>
                      بیشتر پروژه‌هایم را به صورت فریلنسری یا همکاری دونفره انجام داده‌ام. از ساخت وب‌سایت‌های خبری با وردپرس گرفته تا طراحی UI برای پلتفرم‌های محتوایی مثل شیعه میم، همیشه سعی کرده‌ام چیز جدیدی یاد بگیرم و خودم را بهتر کنم.
                    </p>
                    <p>
                      تمرکز اصلی من روی Front-End Development با HTML، CSS، JavaScript و Bootstrap است، اما با PHP و MySQL هم برای بک‌اند ساده کار کرده‌ام. می‌دانم که هنوز خیلی چیزها برای یادگیری دارم، اما این همان چیزی است که مرا هیجان‌زده می‌کند - یادگیری مستمر و رشد در این مسیر.
                    </p>
                  </div>

                  <!-- Timeline Section -->
                  <div class="timeline-section">
                    <h2>مسیر یادگیری من</h2>
                    <div class="timeline">
                      
                      <div class="timeline-item">
                        <div class="timeline-dot"></div>
                        <div class="timeline-content">
                          <span class="timeline-year">2023-2024</span>
                          <h3>دیپلم برنامه‌نویسی کامپیوتر</h3>
                          <p>پایان دوره دیپلم و شروع یادگیری جدی توسعه وب به صورت خودآموز</p>
                        </div>
                      </div>

                      <div class="timeline-item">
                        <div class="timeline-dot"></div>
                        <div class="timeline-content">
                          <span class="timeline-year">2024</span>
                          <h3>اولین پروژه‌های وردپرس</h3>
                          <p>ساخت چندین وب‌سایت خبری و فروشگاهی با وردپرس، یادگیری سفارشی‌سازی قالب و مدیریت هاست</p>
                        </div>
                      </div>

                      <div class="timeline-item">
                        <div class="timeline-dot"></div>
                        <div class="timeline-content">
                          <span class="timeline-year">2024</span>
                          <h3>طراحی UI و پروژه شیعه میم</h3>
                          <p>شروع کار با Figma و طراحی رابط کاربری برای پلتفرم محتوایی شیعه میم</p>
                        </div>
                      </div>

                      <div class="timeline-item">
                        <div class="timeline-dot"></div>
                        <div class="timeline-content">
                          <span class="timeline-year">2024-2025</span>
                          <h3>توسعه با PHP خالص</h3>
                          <p>ساخت سیستم دانلود کتاب، وب‌سایت مدرسه سلمان فارسی، و پروژه‌های سفارشی با PHP و MySQL</p>
                        </div>
                      </div>

                      <div class="timeline-item">
                        <div class="timeline-dot"></div>
                        <div class="timeline-content">
                          <span class="timeline-year">اکنون</span>
                          <h3>آماده برای فرصت شغلی</h3>
                          <p>به دنبال موقعیت Junior Web Developer برای رشد و یادگیری در محیط حرفه‌ای</p>
                        </div>
                      </div>

                    </div>
                  </div>

                  <!-- Skills Section -->
                  <div class="skills-section">
                    <h2>مهارت‌های من</h2>
                    <div class="skills-grid">
                      
                      <div class="skill-category">
                        <h3><span class="icon">💻</span> توسعه وب</h3>
                        <div class="skill-list">
                          <div class="skill-item">
                            <div class="skill-header">
                              <span class="skill-name">HTML & CSS</span>
                              <span class="skill-level">پیشرفته</span>
                            </div>
                            <div class="skill-bar">
                              <div class="skill-progress" style="width: 85%"></div>
                            </div>
                          </div>
                          <div class="skill-item">
                            <div class="skill-header">
                              <span class="skill-name">JavaScript</span>
                              <span class="skill-level">متوسط</span>
                            </div>
                            <div class="skill-bar">
                              <div class="skill-progress" style="width: 65%"></div>
                            </div>
                          </div>
                          <div class="skill-item">
                            <div class="skill-header">
                              <span class="skill-name">PHP & MySQL</span>
                              <span class="skill-level">متوسط</span>
                            </div>
                            <div class="skill-bar">
                              <div class="skill-progress" style="width: 70%"></div>
                            </div>
                          </div>
                          <div class="skill-item">
                            <div class="skill-header">
                              <span class="skill-name">Bootstrap</span>
                              <span class="skill-level">پیشرفته</span>
                            </div>
                            <div class="skill-bar">
                              <div class="skill-progress" style="width: 80%"></div>
                            </div>
                          </div>
                          <div class="skill-item">
                            <div class="skill-header">
                              <span class="skill-name">WordPress</span>
                              <span class="skill-level">متوسط تا پیشرفته</span>
                            </div>
                            <div class="skill-bar">
                              <div class="skill-progress" style="width: 75%"></div>
                            </div>
                          </div>
                        </div>
                      </div>

                      <div class="skill-category">
                        <h3><span class="icon">🎨</span> طراحی و ابزارها</h3>
                        <div class="skill-list">
                          <div class="skill-item">
                            <div class="skill-header">
                              <span class="skill-name">Figma</span>
                              <span class="skill-level">مبتدی تا متوسط</span>
                            </div>
                            <div class="skill-bar">
                              <div class="skill-progress" style="width: 60%"></div>
                            </div>
                          </div>
                          <div class="skill-item">
                            <div class="skill-header">
                              <span class="skill-name">Photoshop</span>
                              <span class="skill-level">متوسط</span>
                            </div>
                            <div class="skill-bar">
                              <div class="skill-progress" style="width: 65%"></div>
                            </div>
                          </div>
                          <div class="skill-item">
                            <div class="skill-header">
                              <span class="skill-name">Illustrator</span>
                              <span class="skill-level">مبتدی</span>
                            </div>
                            <div class="skill-bar">
                              <div class="skill-progress" style="width: 40%"></div>
                            </div>
                          </div>
                          <div class="skill-item">
                            <div class="skill-header">
                              <span class="skill-name">PowerPoint</span>
                              <span class="skill-level">پیشرفته</span>
                            </div>
                            <div class="skill-bar">
                              <div class="skill-progress" style="width: 90%"></div>
                            </div>
                          </div>
                          <div class="skill-item">
                            <div class="skill-header">
                              <span class="skill-name">Premiere Pro</span>
                              <span class="skill-level">مبتدی</span>
                            </div>
                            <div class="skill-bar">
                              <div class="skill-progress" style="width: 35%"></div>
                            </div>
                          </div>
                        </div>
                      </div>

                    </div>
                  </div>

                  <!-- Languages Section -->
                  <div class="languages-section">
                    <h2>زبان‌ها</h2>
                    <div class="languages-grid">
                      <div class="language-item">
                        <div class="language-header">
                          <span class="language-flag">🇮🇷</span>
                          <div class="language-info">
                            <h4>فارسی</h4>
                            <p>زبان مادری</p>
                          </div>
                        </div>
                      </div>
                      <div class="language-item">
                        <div class="language-header">
                          <span class="language-flag">🇬🇧</span>
                          <div class="language-info">
                            <h4>انگلیسی</h4>
                            <p>سطح A2 (در حال بهبود)</p>
                          </div>
                        </div>
                      </div>
                      <div class="language-item">
                        <div class="language-header">
                          <span class="language-flag">🇸🇦</span>
                          <div class="language-info">
                            <h4>عربی</h4>
                            <p>مبتدی (اعداد و عبارات ساده)</p>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>

                  <!-- Values Section -->
                  <div class="values-section">
                    <h2>ارزش‌های من</h2>
                    <div class="values-grid">
                      
                      <div class="value-card">
                        <div class="value-icon">📚</div>
                        <h3>یادگیری مستمر</h3>
                        <p>همیشه در حال یادگیری چیزهای جدید و بهبود مهارت‌هایم هستم. تکنولوژی دائماً در حال تغییر است و من هم باید با آن حرکت کنم.</p>
                      </div>

                      <div class="value-card">
                        <div class="value-icon">💡</div>
                        <h3>حل مسئله خلاقانه</h3>
                        <p>دوست دارم چالش‌ها را به فرصت تبدیل کنم. هر مشکل راه حلی دارد، فقط باید با دقت و خلاقیت به آن نگاه کرد.</p>
                      </div>

                      <div class="value-card">
                        <div class="value-icon">🤝</div>
                        <h3>کار تیمی</h3>
                        <p>تجربه کار در تیم‌های کوچک را دارم و می‌دانم که همکاری و ارتباط خوب، کلید موفقیت پروژه‌هاست.</p>
                      </div>

                    </div>
                  </div>

                  <!-- Goals Section -->
                  <div class="goals-section">
                    <h2>اهداف و آینده</h2>
                    <div class="goals-grid">
                      
                      <div class="goal-card">
                        <h3>🎯 هدف کوتاه‌مدت</h3>
                        <p>پیدا کردن موقعیت Junior Web Developer در یک شرکت حرفه‌ای در دبی یا شارجه، جایی که بتوانم یاد بگیرم، رشد کنم و به پروژه‌های واقعی کمک کنم.</p>
                      </div>

                      <div class="goal-card">
                        <h3>🚀 هدف میان‌مدت</h3>
                        <p>تسلط پیدا کردن به React و Laravel، تبدیل شدن به یک Full-Stack Developer کامل، و کار روی پروژه‌های بزرگ‌تر و پیچیده‌تر.</p>
                      </div>

                      <div class="goal-card">
                        <h3>💼 هدف بلندمدت</h3>
                        <p>تبدیل شدن به یک Senior Developer با تخصص در هر دو حوزه Front-End و Back-End، و توانایی رهبری پروژه‌ها و راهنمایی توسعه‌دهندگان جوان‌تر.</p>
                      </div>

                      <div class="goal-card">
                        <h3>🎨 علاقه جانبی</h3>
                        <p>ادامه یادگیری در حوزه UI/UX Design و ترکیب آن با توسعه، تا بتوانم محصولات کامل‌تری با تجربه کاربری عالی ایجاد کنم.</p>
                      </div>

                    </div>
                  </div>

                  <!-- CTA Section -->
                  <div class="cta-section">
                    <h2>بیایید با هم کار کنیم</h2>
                    <p>اگر به دنبال یک توسعه‌دهنده با انگیزه، علاقه‌مند به یادگیری و آماده برای چالش هستید</p>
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