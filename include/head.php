<?php 
/**
 * بخش head حرفه‌ای با SEO کامل - آرمانگار
 * این فایل را در بالای هر صفحه قرار دهید
 */

// بارگذاری تنظیمات
require_once 'include/page-config.php';
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <!-- ==================== متاتگ‌های اصلی ==================== -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    
    <!-- ==================== عنوان صفحه ==================== -->
    <title><?php echo htmlspecialchars($page_meta['full_title']); ?></title>
    
    <!-- ==================== متاتگ‌های SEO اصلی ==================== -->
    <meta name="description" content="<?php echo htmlspecialchars($page_meta['description']); ?>">
    <meta name="keywords" content="<?php echo htmlspecialchars($page_meta['keywords']); ?>">
    <meta name="author" content="<?php echo htmlspecialchars($site_config['author']); ?>">
    <meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1">
    <meta name="googlebot" content="index, follow">
    <meta name="language" content="Persian">
    <meta name="geo.region" content="IR">
    <meta name="geo.region" content="AE">
    <meta name="geo.placename" content="Dubai, UAE">
    <link rel="canonical" href="<?php echo htmlspecialchars($canonical_url); ?>">
    
    <!-- ==================== Open Graph / Facebook ==================== -->
    <meta property="og:type" content="<?php echo htmlspecialchars($page_meta['page_type']); ?>">
    <meta property="og:site_name" content="<?php echo htmlspecialchars($site_config['site_name']); ?>">
    <meta property="og:title" content="<?php echo htmlspecialchars($page_meta['og_title']); ?>">
    <meta property="og:description" content="<?php echo htmlspecialchars($page_meta['og_description']); ?>">
    <meta property="og:url" content="<?php echo htmlspecialchars($canonical_url); ?>">
    <meta property="og:image" content="<?php echo htmlspecialchars($og_image); ?>">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="<?php echo htmlspecialchars($site_config['site_name'] . ' - ' . $page_meta['title']); ?>">
    <meta property="og:locale" content="<?php echo htmlspecialchars($site_config['locale']); ?>">
    <?php if (isset($page_meta['article_date'])): ?>
    <meta property="article:published_time" content="<?php echo htmlspecialchars($page_meta['article_date']); ?>">
    <meta property="article:author" content="<?php echo htmlspecialchars($site_config['author']); ?>">
    <?php endif; ?>
    
    <!-- ==================== Twitter Card ==================== -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:site" content="<?php echo htmlspecialchars($site_config['twitter_handle']); ?>">
    <meta name="twitter:creator" content="<?php echo htmlspecialchars($site_config['twitter_handle']); ?>">
    <meta name="twitter:title" content="<?php echo htmlspecialchars($page_meta['og_title']); ?>">
    <meta name="twitter:description" content="<?php echo htmlspecialchars($page_meta['og_description']); ?>">
    <meta name="twitter:image" content="<?php echo htmlspecialchars($og_image); ?>">
    <meta name="twitter:image:alt" content="<?php echo htmlspecialchars($site_config['site_name'] . ' - ' . $page_meta['title']); ?>">
    
    <!-- ==================== متاتگ‌های اضافی ==================== -->
    <meta name="theme-color" content="<?php echo htmlspecialchars($site_config['theme_color']); ?>">
    <meta name="msapplication-TileColor" content="<?php echo htmlspecialchars($site_config['theme_color']); ?>">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="<?php echo htmlspecialchars($site_config['site_name']); ?>">
    <meta name="application-name" content="<?php echo htmlspecialchars($site_config['site_name']); ?>">
    <meta name="format-detection" content="telephone=no">
    
    <!-- ==================== Favicons ==================== -->
    <link rel="icon" type="image/png" sizes="32x32" href="<?php echo htmlspecialchars($site_config['logo']); ?>">
    <link rel="icon" type="image/png" sizes="16x16" href="<?php echo htmlspecialchars($site_config['logo']); ?>">
    <link rel="apple-touch-icon" sizes="180x180" href="<?php echo htmlspecialchars($site_config['logo']); ?>">
    <link rel="shortcut icon" type="image/x-icon" href="<?php echo htmlspecialchars($site_config['logo']); ?>">
    <link rel="manifest" href="/site.webmanifest">
    
    <!-- ==================== فونت‌ها ==================== -->
    <link href="https://cdn.jsdelivr.net/gh/rastikerdar/vazir-font@v30.1.0/dist/font-face.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    
    <!-- ==================== Structured Data - Schema.org ==================== -->
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "<?php echo htmlspecialchars($page_meta['schema_type']); ?>",
        "mainEntity": {
            "@type": "Organization",
            "@id": "<?php echo htmlspecialchars($site_config['base_url']); ?>/#organization",
            "name": "<?php echo htmlspecialchars($site_config['site_name']); ?>",
            "alternateName": "<?php echo htmlspecialchars($site_config['site_name_en']); ?>",
            "description": "<?php echo htmlspecialchars($site_config['site_tagline']); ?>",
            "url": "<?php echo htmlspecialchars($site_config['base_url']); ?>",
            "logo": "<?php echo htmlspecialchars($site_config['logo']); ?>",
            "image": "<?php echo htmlspecialchars($site_config['default_image']); ?>",
            "founder": {
                "@type": "Person",
                "name": "<?php echo htmlspecialchars($site_config['author']); ?>",
                "alternateName": "<?php echo htmlspecialchars($site_config['author_en']); ?>"
            },
            "sameAs": [
                "<?php echo htmlspecialchars($social_links['github']); ?>",
                "<?php echo htmlspecialchars($social_links['linkedin']); ?>",
                "<?php echo htmlspecialchars($social_links['instagram']); ?>",
                "<?php echo htmlspecialchars($social_links['twitter']); ?>",
                "<?php echo htmlspecialchars($social_links['telegram']); ?>",
                "<?php echo htmlspecialchars($social_links['youtube']); ?>",
                "<?php echo htmlspecialchars($social_links['figma']); ?>"
            ],
            "contactPoint": {
                "@type": "ContactPoint",
                "contactType": "Customer Service",
                "url": "<?php echo htmlspecialchars($site_config['base_url']); ?>/contact.php"
            }
        },
        "breadcrumb": {
            "@type": "BreadcrumbList",
            "itemListElement": [{
                "@type": "ListItem",
                "position": 1,
                "name": "صفحه اصلی",
                "item": "<?php echo htmlspecialchars($site_config['base_url']); ?>"
            }
            <?php if ($current_page != 'index.php'): ?>
            ,{
                "@type": "ListItem",
                "position": 2,
                "name": "<?php echo htmlspecialchars($page_meta['title']); ?>",
                "item": "<?php echo htmlspecialchars($canonical_url); ?>"
            }
            <?php endif; ?>
            ]
        }
    }
    </script>
    
    <!-- Website Structured Data -->
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "WebSite",
        "name": "<?php echo htmlspecialchars($site_config['site_name']); ?>",
        "alternateName": "<?php echo htmlspecialchars($site_config['site_name_en']); ?>",
        "url": "<?php echo htmlspecialchars($site_config['base_url']); ?>",
        "description": "<?php echo htmlspecialchars($page_meta['description']); ?>",
        "publisher": {
            "@type": "Organization",
            "name": "<?php echo htmlspecialchars($site_config['site_name']); ?>",
            "logo": {
                "@type": "ImageObject",
                "url": "<?php echo htmlspecialchars($site_config['logo']); ?>"
            }
        },
        "potentialAction": {
            "@type": "SearchAction",
            "target": "<?php echo htmlspecialchars($site_config['base_url']); ?>/search?q={search_term_string}",
            "query-input": "required name=search_term_string"
        },
        "inLanguage": "fa-IR"
    }
    </script>
    
    <?php if ($current_page == 'index.php'): ?>

    <!-- LocalBusiness Schema for Homepage -->
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "ProfessionalService",
        "name": "<?php echo htmlspecialchars($site_config['site_name']); ?>",
        "image": "<?php echo htmlspecialchars($site_config['default_image']); ?>",
        "description": "<?php echo htmlspecialchars($page_meta['description']); ?>",
        "address": {
            "@type": "PostalAddress",
            "addressLocality": "Dubai",
            "addressCountry": "AE"
        },
        "geo": {
            "@type": "GeoCoordinates",
            "latitude": 25.2048,
            "longitude": 55.2708
        },
        "url": "<?php echo htmlspecialchars($site_config['base_url']); ?>",
        "telephone": "+971509158035",
        "priceRange": "$$",
        "openingHours": "Mo-Fr 09:00-18:00",
        "areaServed": ["AE", "IR"],
        "serviceType": ["Web Development", "UI/UX Design", "WordPress Development"],
        "founder": {
            "@type": "Person",
            "name": "<?php echo htmlspecialchars($site_config['author']); ?>"
        }
    }
    </script>
    <?php endif; ?>
    
    <!-- ==================== CSS Files ==================== -->
    <link href="assets/plugins/bootstrap/bootstrap.min.css" rel="stylesheet">
    <link href="assets/plugins/magnific-popup/magnific-popup.min.css" rel="stylesheet">
    <link href="assets/plugins/owl-carousel/owl.carousel.min.css" rel="stylesheet">
    <link href="assets/plugins/owl-carousel/owl.theme.default.min.css" rel="stylesheet">
    <link href="assets/plugins/sal/sal.min.css" rel="stylesheet">
    <link href="assets/css/theme.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/fontawsome/css/all.min.css">
    <link rel="stylesheet" href="assets/fontawsome/css/fontawesome.min.css">
    <link rel="stylesheet" href="assets/css/slick.css">
    <link rel="stylesheet" href="assets/css/magnific-popup.css">
    <link rel="stylesheet" href="assets/css/responsive.css">
    <link href="assets/plugins/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
    <link href="assets/plugins/fontawesome/css/all.css" rel="stylesheet">    
    <link href="assets/css/style.css" rel="stylesheet">
    <link href="assets/css/style.rtl.css" rel="stylesheet">
    
    <!-- ==================== Crisp Chat ==================== -->
    <script type="text/javascript">
        window.$crisp=[];
        window.CRISP_WEBSITE_ID="a83549c6-4c7b-47f4-92c1-bf3084dab246";
        (function(){
            d=document;
            s=d.createElement("script");
            s.src="https://client.crisp.chat/l.js";
            s.async=1;
            d.getElementsByTagName("head")[0].appendChild(s);
        })();
    </script>
    
    <!-- ==================== Google Analytics (اختیاری - کد خود را جایگزین کنید) ==================== -->
    <!-- 
    <script async src="https://www.googletagmanager.com/gtag/js?id=GA_MEASUREMENT_ID"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());
        gtag('config', 'GA_MEASUREMENT_ID');
    </script>
    -->
    
    <!-- ==================== Preconnect for Performance ==================== -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://cdn.jsdelivr.net">
    <link rel="preconnect" href="https://cdnjs.cloudflare.com">
    <link rel="dns-prefetch" href="https://fonts.googleapis.com">
    <link rel="dns-prefetch" href="https://cdn.jsdelivr.net">
    <link rel="dns-prefetch" href="https://cdnjs.cloudflare.com">
</head>