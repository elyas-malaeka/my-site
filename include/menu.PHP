<style>
  .header-areaq {
    position: sticky;
    top: 0;
    z-index: 1000;
    background: rgba(255, 255, 255, 0.98);
    backdrop-filter: blur(10px);
    border-radius: 16px;
    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.12);
    margin-bottom: 40px;
  }

  .navbar {
    padding: 0;
  }

  .menu-container {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 18px 0;
    position: relative;
  }

  /* لوگو - فقط متن */
  .logo {
    flex-shrink: 0;
  }

  .logo a {
    display: inline-flex;
    align-items: center;
    padding: 10px 20px;
    text-decoration: none;
    background: linear-gradient(135deg, #667eea, #764ba2);
    border-radius: 14px;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
    position: relative;
    overflow: hidden;
  }

  .logo a::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(135deg, rgba(255,255,255,0.2), transparent);
    opacity: 0;
    transition: opacity 0.3s ease;
  }

  .logo a:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 25px rgba(102, 126, 234, 0.5);
  }

  .logo a:hover::before {
    opacity: 1;
  }

  .logo-text {
    font-size: 22px;
    font-weight: 800;
    color: white;
    letter-spacing: -0.5px;
    text-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
  }

  /* منوی اصلی */
  .navbar-main {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex: 1;
    gap: 40px;
    padding: 0 30px;
  }

  .navbar-info {
    display: flex;
    list-style: none;
    gap: 4px;
    margin: 0;
    padding: 0;
  }

  .nav-item .nav-link {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 10px 18px;
    border-radius: 10px;
    text-decoration: none;
    color: #64748b;
    font-size: 14px;
    font-weight: 600;
    transition: all 0.3s ease;
    position: relative;
  }

  .nav-item .nav-link:hover,
  .nav-item .nav-link.active {
    color: #667eea;
    background: rgba(102, 126, 234, 0.08);
  }

  .nav-icon {
    width: 18px;
    height: 18px;
    stroke: currentColor;
    fill: none;
  }

  /* دکمه‌های راست - بهبود یافته */
  .header-right-info {
    display: flex;
    align-items: center;
    gap: 12px;
  }

  /* دکمه تم - خلاقانه و زیبا */
  .theme-control-btn {
    width: 48px;
    height: 48px;
    border: none;
    border-radius: 14px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
    position: relative;
    overflow: hidden;
    box-shadow: 0 4px 16px rgba(102, 126, 234, 0.35);
  }

  .theme-control-btn::before {
    content: '';
    position: absolute;
    width: 100%;
    height: 100%;
    background: linear-gradient(135deg, #764ba2 0%, #667eea 100%);
    opacity: 0;
    transition: opacity 0.4s ease;
  }

  .theme-control-btn:hover {
    transform: translateY(-4px) scale(1.08);
    box-shadow: 0 8px 28px rgba(102, 126, 234, 0.55);
  }

  .theme-control-btn:hover::before {
    opacity: 1;
  }

  .theme-control-btn:active {
    transform: translateY(-2px) scale(1.02);
  }

  .theme-control-btn svg {
    width: 22px;
    height: 22px;
    filter: drop-shadow(0 2px 4px rgba(0, 0, 0, 0.2));
  }

  .light,
  .dark {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    transition: all 0.5s cubic-bezier(0.68, -0.55, 0.265, 1.55);
    z-index: 1;
  }

  .light {
    opacity: 1;
    transform: translate(-50%, -50%) rotate(0deg) scale(1);
  }

  .dark {
    opacity: 0;
    transform: translate(-50%, -50%) rotate(180deg) scale(0);
  }

  .light path,
  .dark path {
    fill: white;
  }

  /* وقتی دارک مود فعال میشه */
  body.dark-mode .theme-control-btn .light {
    opacity: 0;
    transform: translate(-50%, -50%) rotate(-180deg) scale(0);
  }

  body.dark-mode .theme-control-btn .dark {
    opacity: 1;
    transform: translate(-50%, -50%) rotate(0deg) scale(1);
  }

  /* دکمه زبان - خلاقانه و زیبا */
  .lang-control-btn {
    min-width: 52px;
    height: 48px;
    border: none;
    border-radius: 14px;
    background: #f8fafc;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 0 16px;
    font-size: 13px;
    font-weight: 700;
    color: #667eea;
    transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
    position: relative;
    overflow: hidden;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
  }

  .lang-control-btn::before {
    content: '';
    position: absolute;
    width: 0;
    height: 0;
    border-radius: 50%;
    background: linear-gradient(135deg, #667eea, #764ba2);
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    transition: all 0.5s cubic-bezier(0.68, -0.55, 0.265, 1.55);
  }

  .lang-control-btn:hover::before {
    width: 150%;
    height: 150%;
  }

  .lang-control-btn:hover {
    color: white;
    transform: translateY(-4px) scale(1.08);
    box-shadow: 0 8px 24px rgba(102, 126, 234, 0.4);
  }

  .lang-control-btn:active {
    transform: translateY(-2px) scale(1.02);
  }

  .lang-control-btn span {
    position: relative;
    z-index: 1;
  }

  .theme-text {
    display: none;
  }

  /* منوی موبایل */
  .mobile-menu-control-bar {
    display: none;
    width: 42px;
    height: 42px;
    border: none;
    border-radius: 10px;
    background: #f8fafc;
    cursor: pointer;
    align-items: center;
    justify-content: center;
    font-size: 18px;
    color: #64748b;
    transition: all 0.3s ease;
  }

  .mobile-menu-control-bar:hover {
    background: #f1f5f9;
  }

  .mobile-menu-overlay {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0, 0, 0, 0.5);
    backdrop-filter: blur(4px);
    z-index: 998;
    opacity: 0;
    transition: opacity 0.3s ease;
  }

  .mobile-menu-overlay.active {
    opacity: 1;
  }

  .mobile-close-btn {
    display: none;
  }

  /* افکت ریپل */
  .ripple {
    position: absolute;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.6);
    transform: scale(0);
    animation: ripple-animation 0.6s ease-out;
    pointer-events: none;
  }

  @keyframes ripple-animation {
    to {
      transform: scale(4);
      opacity: 0;
    }
  }

  /* ریسپانسیو */
  @media (max-width: 1024px) {
    .navbar-info {
      gap: 2px;
    }

    .nav-item .nav-link {
      padding: 8px 14px;
      font-size: 13px;
    }

    .navbar-main {
      padding: 0 20px;
      gap: 20px;
    }
  }

  @media (max-width: 768px) {
    .menu-container {
      padding: 14px 0;
    }

    .logo a {
      padding: 8px 16px;
    }

    .logo-text {
      font-size: 18px;
    }

    .mobile-menu-control-bar {
      display: flex;
    }

    .navbar-main {
      position: fixed;
      top: 0;
      right: -100%;
      width: 280px;
      height: 100vh;
      background: white;
      flex-direction: column;
      padding: 80px 20px 30px;
      gap: 30px;
      z-index: 999;
      transition: right 0.4s cubic-bezier(0.4, 0, 0.2, 1);
      box-shadow: -10px 0 40px rgba(0, 0, 0, 0.1);
      overflow-y: auto;
    }

    .navbar-main.active {
      right: 0;
    }

    .navbar-info {
      flex-direction: column;
      width: 100%;
      gap: 6px;
    }

    .nav-item .nav-link {
      width: 100%;
      padding: 12px 16px;
      font-size: 15px;
    }

    .header-right-info {
      flex-direction: row;
      width: 100%;
      gap: 10px;
      justify-content: center;
    }

    .theme-control-btn {
      flex: 1;
      height: 50px;
    }
    
    .lang-control-btn {
      flex: 1;
      height: 50px;
    }

    .mobile-close-btn {
      display: flex;
      position: absolute;
      top: 20px;
      left: 20px;
      width: 36px;
      height: 36px;
      border: none;
      background: #f8fafc;
      border-radius: 8px;
      cursor: pointer;
      align-items: center;
      justify-content: center;
      font-size: 18px;
      color: #64748b;
    }
  }
</style>

<!-- header part start -->
<header class="header-area">
  <nav class="navbar">
    <div class="container">
      <div class="menu-container">
        <!-- لوگو -->
        <div class="logo">
          <a href="index.php">
            <span class="logo-text">آرمانگار</span>
          </a>
        </div>

        <!-- منوی اصلی -->
        <div class="navbar-main" id="navbarMain">
          <button class="mobile-close-btn" onclick="toggleMobileMenu()">
            <i class="fas fa-times"></i>
          </button>

          <ul class="navbar-info">
            <li class="nav-item">
              <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>" href="index.php">
                <svg class="nav-icon" viewBox="0 0 15 15" xmlns="http://www.w3.org/2000/svg">
                  <path d="M13.475 4.92481L9.03083 1.46814C8.64082 1.16473 8.1608 1 7.66667 1C7.17254 1 6.69251 1.16473 6.3025 1.46814L1.8575 4.92481C1.59037 5.13254 1.37424 5.39858 1.22563 5.7026C1.07701 6.00662 0.99984 6.34058 1 6.67897V12.679C1 13.121 1.17559 13.5449 1.48816 13.8575C1.80072 14.17 2.22464 14.3456 2.66667 14.3456H12.6667C13.1087 14.3456 13.5326 14.17 13.8452 13.8575C14.1577 13.5449 14.3333 13.121 14.3333 12.679V6.67897C14.3333 5.99314 14.0167 5.34564 13.475 4.92481Z" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/>
                  <path d="M10.9753 10.1665C9.13359 11.2773 6.14859 11.2773 4.30859 10.1665" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                <span>خانه</span>
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'about.php' ? 'active' : ''; ?>" href="about.php">
                <svg class="nav-icon" viewBox="0 0 18 18" xmlns="http://www.w3.org/2000/svg">
                  <path d="M9 9.8335C9.66304 9.8335 10.2989 9.5701 10.7678 9.10126C11.2366 8.63242 11.5 7.99654 11.5 7.3335C11.5 6.67045 11.2366 6.03457 10.7678 5.56573C10.2989 5.09689 9.66304 4.8335 9 4.8335C8.33696 4.8335 7.70107 5.09689 7.23223 5.56573C6.76339 6.03457 6.5 6.67045 6.5 7.3335C6.5 7.99654 6.76339 8.63242 7.23223 9.10126C7.70107 9.5701 8.33696 9.8335 9 9.8335Z" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/>
                  <path d="M9 1.5C15 1.5 16.5 3 16.5 9C16.5 15 15 16.5 9 16.5C3 16.5 1.5 15 1.5 9C1.5 3 3 1.5 9 1.5Z" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                درباره من
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'services.php' ? 'active' : ''; ?>" href="services.php">
                <svg class="nav-icon" viewBox="0 0 16 16" xmlns="http://www.w3.org/2000/svg">
                  <path d="M7.99967 1.3335L1.33301 4.66683L7.99967 8.00016L14.6663 4.66683L7.99967 1.3335Z" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/>
                  <path d="M1.33301 8L7.99967 11.3333L14.6663 8" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                خدمات
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'portfolio.php' ? 'active' : ''; ?>" href="portfolio.php">
                <svg class="nav-icon" viewBox="0 0 18 17" xmlns="http://www.w3.org/2000/svg">
                  <path d="M2.00326 3.99733L7.95159 1.40649C8.04974 1.36442 8.15533 1.34243 8.26212 1.34181C8.3689 1.34119 8.47473 1.36196 8.57337 1.40289C8.67201 1.44382 8.76145 1.50408 8.83642 1.58013C8.9114 1.65617 8.97039 1.74646 9.00992 1.84566L13.1133 11.764C13.1985 11.9651 13.2014 12.1917 13.1213 12.3949C13.0412 12.5982 12.8845 12.7618 12.6849 12.8507L6.73742 15.4415C6.63922 15.4837 6.53356 15.5058 6.42668 15.5065C6.3198 15.5072 6.21387 15.4864 6.11514 15.4455C6.0164 15.4046 5.92688 15.3442 5.85184 15.2681C5.7768 15.192 5.71778 15.1016 5.67826 15.0023L1.57492 5.08316C1.48963 4.88204 1.48673 4.65546 1.56684 4.45222C1.64696 4.24898 1.80367 4.08616 2.00326 3.99733Z" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                نمونه‌کارها
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'blog.php' ? 'active' : ''; ?>" href="blog.php">
                <svg class="nav-icon" viewBox="0 0 17 16" xmlns="http://www.w3.org/2000/svg">
                  <path d="M12.1663 6.16676L13.4163 4.91676C13.6352 4.69789 13.8088 4.43805 13.9273 4.15208C14.0457 3.86612 14.1067 3.55962 14.1067 3.25009C14.1067 2.94056 14.0457 2.63406 13.9273 2.3481C13.8088 2.06213 13.6352 1.80229 13.4163 1.58342C13.1975 1.36455 12.9376 1.19094 12.6517 1.07248C12.3657 0.954033 12.0592 0.893066 11.7497 0.893066C11.4401 0.893066 11.1336 0.954033 10.8477 1.07248C10.5617 1.19094 10.3019 1.36455 10.083 1.58342L1.33301 10.3334V13.6668H4.66634L6.33301 12.0001" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                وبلاگ
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'contact.php' ? 'active' : ''; ?>" href="contact.php">
                <svg class="nav-icon" viewBox="0 0 18 17" xmlns="http://www.w3.org/2000/svg">
                  <path d="M5.66699 5.5H12.3337" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/>
                  <path d="M5.66699 8.8335H10.667" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/>
                  <path d="M14 1.3335C14.663 1.3335 15.2989 1.59689 15.7678 2.06573C16.2366 2.53457 16.5 3.17045 16.5 3.8335V10.5002C16.5 11.1632 16.2366 11.7991 15.7678 12.2679C15.2989 12.7368 14.663 13.0002 14 13.0002H9.83333L5.66667 15.5002V13.0002H4C3.33696 13.0002 2.70107 12.7368 2.23223 12.2679C1.76339 11.7991 1.5 11.1632 1.5 10.5002V3.8335C1.5 3.17045 1.76339 2.53457 2.23223 2.06573C2.70107 1.59689 3.33696 1.3335 4 1.3335H14Z" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                تماس
              </a>
            </li>
          </ul>

          <div class="header-right-info">
            <button class="theme-control-btn" onclick="toggleTheme(this, event)">
              <span class="dark">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M11.8005 3C10.207 3.0003 8.64356 3.44286 7.27683 4.28049C5.91011 5.11811 4.79139 6.31937 4.04002 7.75612C3.28865 9.19288 2.93281 10.8112 3.01046 12.4386C3.08811 14.0659 3.59633 15.6411 4.48091 16.9963C5.3655 18.3514 6.59326 19.4356 8.03324 20.1333C9.47322 20.8309 11.0714 21.1157 12.6573 20.9574C14.2432 20.7991 15.7573 20.2036 17.0381 19.2344C18.319 18.2652 19.3185 16.9587 19.9301 15.4542C20.2302 14.7162 19.5111 13.9746 18.7875 14.2752C17.5475 14.7888 16.1706 14.8418 14.8963 14.425C13.622 14.0082 12.5308 13.1479 11.8126 11.9937C11.0943 10.8396 10.7943 9.4645 10.9648 8.10764C11.1353 6.75077 11.7655 5.49792 12.7458 4.5669L12.8136 4.4949C13.2986 3.9279 12.913 3.0072 12.1464 3.0072H11.9122L11.8524 3.0018L11.7996 3H11.8005Z" fill="#1A1F2C"/>
                </svg>
              </span>
              <span class="light">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M12 7C12.9797 6.99994 13.9378 7.28769 14.7553 7.8275C15.5729 8.36731 16.2138 9.1354 16.5986 10.0364C16.9833 10.9373 17.0949 11.9315 16.9195 12.8953C16.7441 13.8592 16.2893 14.7502 15.6118 15.4579C14.9343 16.1655 14.0638 16.6585 13.1085 16.8756C12.1532 17.0928 11.1552 17.0245 10.2383 16.6793C9.3215 16.334 8.52629 15.7271 7.95146 14.9338C7.37663 14.1405 7.04752 13.1958 7.005 12.217L7 12L7.005 11.783C7.06092 10.4958 7.61161 9.27978 8.54222 8.38866C9.47284 7.49754 10.7115 7.00007 12 7Z" fill="#FD7E41"/>
                </svg>
              </span>
            </button>
            
            <button class="lang-control-btn" onclick="toggleLanguage(this, event)">
              <span>EN</span>
            </button>
          </div>
        </div>

        <!-- دکمه منوی موبایل -->
        <button class="mobile-menu-control-bar" onclick="toggleMobileMenu()">
          <i class="fas fa-bars"></i>
        </button>
        
        <!-- اورلی موبایل -->
        <div class="mobile-menu-overlay" onclick="toggleMobileMenu()"></div>
      </div>
    </div>
  </nav>
</header>
<!-- header part end -->

<script>
// تابع ایجاد افکت ریپل
function createRipple(button, event) {
    const ripple = document.createElement('span');
    ripple.classList.add('ripple');
    
    const rect = button.getBoundingClientRect();
    const size = Math.max(rect.width, rect.height);
    const x = event.clientX - rect.left - size / 2;
    const y = event.clientY - rect.top - size / 2;
    
    ripple.style.width = ripple.style.height = size + 'px';
    ripple.style.left = x + 'px';
    ripple.style.top = y + 'px';
    
    button.appendChild(ripple);
    
    setTimeout(() => ripple.remove(), 600);
}

// تابع تغییر تم - فقط برای دکمه، نه کل سایت
function toggleTheme(btn, event) {
    // افکت ریپل
    createRipple(btn, event);
    
    // تغییر وضعیت دکمه
    document.body.classList.toggle('dark-mode');
    
    // ذخیره وضعیت
    const isDark = document.body.classList.contains('dark-mode');
    localStorage.setItem('theme-preference', isDark ? 'dark' : 'light');
    
    // اینجا کد دارک مود سایت خودت رو اضافه کن
}

// بارگذاری تم ذخیره شده
document.addEventListener('DOMContentLoaded', () => {
    const savedTheme = localStorage.getItem('theme-preference');
    if (savedTheme === 'dark') {
        document.body.classList.add('dark-mode');
    }
});

// تابع تغییر زبان
function toggleLanguage(btn, event) {
    // افکت ریپل
    createRipple(btn, event);
    
    const langText = btn.querySelector('span');
    const currentLang = langText.textContent;
    
    if (currentLang === 'EN') {
        langText.textContent = 'FA';
        // اینجا کد سویچ به انگلیسی
    } else {
        langText.textContent = 'EN';
        // اینجا کد سویچ به فارسی
    }
    
    // ذخیره
    localStorage.setItem('site-language', langText.textContent);
}

// بارگذاری زبان ذخیره شده
document.addEventListener('DOMContentLoaded', () => {
    const savedLang = localStorage.getItem('site-language');
    if (savedLang) {
        document.querySelector('.lang-control-btn span').textContent = savedLang;
    }
});

// تابع منوی موبایل
function toggleMobileMenu() {
    const navbar = document.getElementById('navbarMain');
    const overlay = document.querySelector('.mobile-menu-overlay');
    const body = document.body;
    
    navbar.classList.toggle('active');
    overlay.classList.toggle('active');
    
    if (navbar.classList.contains('active')) {
        body.style.overflow = 'hidden';
    } else {
        body.style.overflow = '';
    }
}

// بستن منوی موبایل در ریسایز
window.addEventListener('resize', () => {
    if (window.innerWidth > 768) {
        const navbar = document.getElementById('navbarMain');
        const overlay = document.querySelector('.mobile-menu-overlay');
        navbar.classList.remove('active');
        overlay.classList.remove('active');
        document.body.style.overflow = '';
    }
});
</script>