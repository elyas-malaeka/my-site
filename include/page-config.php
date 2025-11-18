<?php
/**
 * پیکربندی متادیتای صفحات - آرمانگار
 * سیستم مدیریت SEO و اطلاعات صفحات
 */

// دریافت نام فایل فعلی
$current_page = basename($_SERVER['PHP_SELF']);

// تنظیمات پایه سایت
$site_config = [
    'site_name' => 'آرمانگار',
    'site_name_en' => 'Armangan',
    'site_tagline' => 'توسعه و طراحی حرفه‌ای وب',
    'author' => 'الیاس ملائکه',
    'author_en' => 'Elyas Malaeka',
    'base_url' => 'https://armanegar.com',
    'default_image' => 'https://armanegar.com/assets/Media/photo/main.jpg',
    'logo' => 'https://armanegar.com/assets/Media/logo/logo.png',
    'twitter_handle' => '@Elyas_Malaeka',
    'theme_color' => '#667eea',
    'locale' => 'fa_IR',
];

// اطلاعات تماس و شبکه‌های اجتماعی
$social_links = [
    'telegram' => 'https://t.me/elyas_malaeka',
    'whatsapp' => 'https://wa.me/+971509158035',
    'instagram' => 'https://www.instagram.com/elyas_malaeka/',
    'linkedin' => 'https://www.linkedin.com/in/elyas-malaeka/',
    'github' => 'https://github.com/elyas-malaeka',
    'figma' => 'https://www.figma.com/@elyas_malaeka',
    'youtube' => 'https://www.youtube.com/@elyas-malaeka',
    'twitter' => 'https://x.com/Elyas_Malaeka',
];

// اطلاعات هر صفحه
$pages_meta = [
    'index.php' => [
        'title' => 'صفحه اصلی',
        'full_title' => 'آرمانگار | توسعه و طراحی حرفه‌ای وب',
        'description' => 'آرمانگار - ارائه خدمات حرفه‌ای توسعه وب، طراحی رابط کاربری UI/UX، وردپرس و برنامه‌نویسی. تبدیل ایده‌های شما به واقعیت دیجیتال با کیفیت بالا.',
        'keywords' => 'آرمانگار, توسعه وب, طراحی UI/UX, وردپرس, برنامه نویسی, PHP, طراحی سایت, Full Stack Developer, دبی, ایران',
        'og_title' => 'آرمانگار | توسعه و طراحی حرفه‌ای وب',
        'og_description' => 'ارائه خدمات حرفه‌ای توسعه وب، طراحی UI/UX و برنامه‌نویسی. از ایده تا اجرا، با کیفیت بالا و خلاقیت.',
        'canonical' => '',
        'page_type' => 'website',
        'schema_type' => 'WebSite',
    ],
    
    'about.php' => [
        'title' => 'درباره ما',
        'full_title' => 'درباره ما | آرمانگار',
        'description' => 'آشنایی با آرمانگار و تیم توسعه وب. تخصص در وردپرس، PHP/MySQL، طراحی UI/UX و ابزارهای حرفه‌ای مانند Figma و Photoshop. تجربه پروژه‌های متنوع و موفق.',
        'keywords' => 'درباره آرمانگار, تیم توسعه وب, مهارت های برنامه نویسی, تجربه کاری, سوابق, رزومه',
        'og_title' => 'درباره ما | آرمانگار',
        'og_description' => 'تیم حرفه‌ای توسعه وب با تجربه در وردپرس، PHP/MySQL و طراحی رابط کاربری. بیش از 8 ابزار تخصصی و پروژه‌های موفق.',
        'canonical' => '/about.php',
        'page_type' => 'profile',
        'schema_type' => 'ProfilePage',
    ],
    
    'services.php' => [
        'title' => 'خدمات',
        'full_title' => 'خدمات | آرمانگار - طراحی و توسعه وب',
        'description' => 'خدمات حرفه‌ای آرمانگار: طراحی رابط کاربری UI/UX، توسعه وردپرس، طراحی لوگو، برنامه‌نویسی PHP/MySQL، ساخت وب‌سایت و وب اپلیکیشن. کیفیت بالا و قیمت مناسب.',
        'keywords' => 'خدمات طراحی UI/UX, توسعه وردپرس, طراحی لوگو, برنامه نویسی PHP, ساخت وب سایت, طراحی سایت, توسعه وب اپلیکیشن, خدمات دیجیتال',
        'og_title' => 'خدمات | آرمانگار',
        'og_description' => 'ارائه خدمات کامل توسعه وب و طراحی: UI/UX، وردپرس، برنامه‌نویسی و طراحی لوگو. از ایده تا اجرا با کیفیت بالا.',
        'canonical' => '/services.php',
        'page_type' => 'website',
        'schema_type' => 'Service',
    ],
    
    'portfolio.php' => [
        'title' => 'نمونه‌کارها',
        'full_title' => 'نمونه‌کارها | آرمانگار - پروژه‌های انجام شده',
        'description' => 'نمونه‌کارهای آرمانگار: سایت شیعه میم، UI مدرسه سلمان فارسی، فروشگاه پرتوی اندیشه، UI Power-Dose و پروژه‌های دیگر. مشاهده جزئیات کامل پروژه‌ها.',
        'keywords' => 'نمونه کار, پورتفولیو, پروژه های وب, طراحی UI, سایت شیعه میم, پرتوی اندیشه, نمونه طراحی, Portfolio, پروژه های انجام شده',
        'og_title' => 'نمونه‌کارها | آرمانگار',
        'og_description' => 'مشاهده پروژه‌های انجام شده آرمانگار در زمینه توسعه وب، طراحی UI/UX و وردپرس. از سایت‌های فروشگاهی تا رابط کاربری مدارس.',
        'canonical' => '/portfolio.php',
        'page_type' => 'website',
        'schema_type' => 'CollectionPage',
    ],
    
    'portfolio-details.php' => [
        'title' => 'جزئیات پروژه',
        'full_title' => 'جزئیات پروژه | آرمانگار',
        'description' => 'مشاهده جزئیات کامل پروژه: فرآیند طراحی، مراحل توسعه، چالش‌ها و راه‌حل‌ها، تکنولوژی‌های استفاده شده و نتایج نهایی. تجربه کامل از ایده تا اجرا.',
        'keywords' => 'جزئیات پروژه, نمونه کار کامل, فرآیند طراحی, مراحل توسعه وب, Case Study',
        'og_title' => 'جزئیات پروژه | آرمانگار',
        'og_description' => 'نگاهی عمیق به فرآیند طراحی و توسعه: از تحقیق و تحلیل اولیه تا نتیجه نهایی و راه‌اندازی.',
        'canonical' => '/portfolio-details.php',
        'page_type' => 'article',
        'schema_type' => 'Article',
    ],
    
    'blog.php' => [
        'title' => 'وبلاگ',
        'full_title' => 'وبلاگ | آرمانگار - مقالات برنامه‌نویسی و طراحی',
        'description' => 'وبلاگ آرمانگار: مقالات تخصصی درباره برنامه‌نویسی وب، طراحی UI/UX، وردپرس، PHP، JavaScript و آخرین ترندهای توسعه وب. آموزش‌ها و تجربیات عملی.',
        'keywords' => 'وبلاگ برنامه نویسی, مقالات طراحی وب, آموزش PHP, آموزش وردپرس, UI/UX, مقالات تخصصی, توسعه وب',
        'og_title' => 'وبلاگ | آرمانگار',
        'og_description' => 'مقالات و آموزش‌های تخصصی درباره برنامه‌نویسی، طراحی وب و آخرین تکنولوژی‌ها. تجربیات عملی و نکات کاربردی.',
        'canonical' => '/blog.php',
        'page_type' => 'website',
        'schema_type' => 'Blog',
    ],
    
    'article.php' => [
        'title' => 'مقاله',
        'full_title' => 'مقاله | آرمانگار',
        'description' => 'مطالعه مقاله تخصصی درباره توسعه وب، برنامه‌نویسی و طراحی. نکات کاربردی، آموزش‌های گام به گام و تجربیات واقعی از پروژه‌ها.',
        'keywords' => 'مقاله برنامه نویسی, آموزش وب, نکات طراحی, تجربیات برنامه نویسی',
        'og_title' => 'مقاله | آرمانگار',
        'og_description' => 'مطالب تخصصی و کاربردی درباره توسعه وب و برنامه‌نویسی.',
        'canonical' => '/article.php',
        'page_type' => 'article',
        'schema_type' => 'Article',
    ],
    
    'contact.php' => [
        'title' => 'تماس با ما',
        'full_title' => 'تماس با ما | آرمانگار',
        'description' => 'تماس با آرمانگار برای دریافت خدمات توسعه وب، طراحی UI/UX و مشاوره پروژه. پاسخگویی سریع و مشاوره رایگان. تلفن، تلگرام، واتساپ و ایمیل.',
        'keywords' => 'تماس با ما, ارتباط با آرمانگار, سفارش پروژه, مشاوره رایگان, شماره تماس, ایمیل, تلگرام',
        'og_title' => 'تماس با ما | آرمانگار',
        'og_description' => 'برای سفارش پروژه، مشاوره رایگان و دریافت خدمات با ما در تماس باشید. پاسخگویی سریع و حرفه‌ای.',
        'canonical' => '/contact.php',
        'page_type' => 'website',
        'schema_type' => 'ContactPage',
    ],
];

// اگر صفحه در لیست نباشد، از تنظیمات پیش‌فرض استفاده کن
if (!isset($pages_meta[$current_page])) {
    $pages_meta[$current_page] = [
        'title' => 'صفحه',
        'full_title' => 'آرمانگار | توسعه و طراحی حرفه‌ای وب',
        'description' => 'آرمانگار - ارائه خدمات حرفه‌ای توسعه وب و طراحی رابط کاربری.',
        'keywords' => 'آرمانگار, توسعه وب, طراحی UI/UX',
        'og_title' => 'آرمانگار',
        'og_description' => 'توسعه و طراحی حرفه‌ای وب',
        'canonical' => '',
        'page_type' => 'website',
        'schema_type' => 'WebPage',
    ];
}

// دریافت اطلاعات صفحه فعلی
$page_meta = $pages_meta[$current_page];

// ساخت URL کانونیکال کامل
$canonical_url = $site_config['base_url'] . $page_meta['canonical'];
if (empty($page_meta['canonical'])) {
    $canonical_url = $site_config['base_url'];
}

// تعیین تصویر OG
$og_image = isset($page_meta['og_image']) ? $page_meta['og_image'] : $site_config['default_image'];
?>
