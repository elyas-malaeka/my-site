<?php
// Database Configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'armanegar');  // نام دیتابیس شما

// Error Reporting (برای debug - بعداً کامنت کنید)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Create Connection
$conn = null;
try {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    
    if ($conn->connect_error) {
        throw new Exception("Connection failed: " . $conn->connect_error);
    }
    
    $conn->set_charset("utf8mb4");
    
} catch (Exception $e) {
    die("<div style='background:#fee;color:#c33;padding:20px;margin:20px;border-radius:8px;font-family:tahoma;direction:rtl'>
         <h3>⚠️ خطا در اتصال به دیتابیس</h3>
         <p>" . $e->getMessage() . "</p>
         </div>");
}

// Helper Functions
function cleanInput($data) {
    global $conn;
    if (!$conn) return $data;
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    return $conn->real_escape_string($data);
}

function getPortfolioItems($category = null, $limit = null) {
    global $conn;
    
    $sql = "SELECT * FROM portfolio WHERE status = 'published'";
    
    if ($category) {
        $category = cleanInput($category);
        $sql .= " AND category = '$category'";
    }
    
    $sql .= " ORDER BY created_at DESC";
    
    if ($limit) {
        $sql .= " LIMIT " . intval($limit);
    }
    
    $result = $conn->query($sql);
    
    if (!$result) {
        echo "خطا در کوئری: " . $conn->error;
        return [];
    }
    
    return $result->fetch_all(MYSQLI_ASSOC);
}

function getBlogPosts($category = null, $limit = null) {
    global $conn;
    
    $sql = "SELECT * FROM blog WHERE status = 'published'";
    
    if ($category) {
        $category = cleanInput($category);
        $sql .= " AND category = '$category'";
    }
    
    $sql .= " ORDER BY published_at DESC";
    
    if ($limit) {
        $sql .= " LIMIT " . intval($limit);
    }
    
    $result = $conn->query($sql);
    
    if (!$result) {
        echo "خطا در کوئری: " . $conn->error;
        return [];
    }
    
    return $result->fetch_all(MYSQLI_ASSOC);
}

function getPortfolioBySlug($slug) {
    global $conn;
    
    if (!$slug || empty($slug)) {
        echo "<!-- Slug خالی است! -->\n";
        return null;
    }
    
    $slug = cleanInput($slug);
    
    $sql = "SELECT * FROM portfolio WHERE slug = '" . $slug . "' AND status = 'published' LIMIT 1";
    $result = $conn->query($sql);
    
    if (!$result || $result->num_rows === 0) {
        echo "<!-- پروژه با slug '$slug' پیدا نشد -->\n";
        return null;
    }
    
    // افزایش بازدید
    $conn->query("UPDATE portfolio SET views = views + 1 WHERE slug = '" . $slug . "'");
    
    return $result->fetch_assoc();
}

// تابع جدید: دریافت پروژه با ID (بهتر و مطمئن‌تر)
function getPortfolioById($id) {
    global $conn;
    
    if (!$id || empty($id)) {
        return null;
    }
    
    $id = intval($id);
    
    if ($id <= 0) {
        return null;
    }
    
    $sql = "SELECT * FROM portfolio WHERE id = $id AND status = 'published' LIMIT 1";
    $result = $conn->query($sql);
    
    if (!$result) {
        echo "<!-- خطا در کوئری: " . $conn->error . " -->\n";
        return null;
    }
    
    if ($result->num_rows === 0) {
        echo "<!-- پروژه با ID $id پیدا نشد -->\n";
        return null;
    }
    
    // افزایش بازدید
    $conn->query("UPDATE portfolio SET views = views + 1 WHERE id = $id");
    
    return $result->fetch_assoc();
}

function getBlogBySlug($slug) {
    global $conn;
    
    if (!$slug || empty($slug)) {
        return null;
    }
    
    $slug = cleanInput($slug);
    
    $sql = "SELECT * FROM blog WHERE slug = '" . $slug . "' AND status = 'published' LIMIT 1";
    $result = $conn->query($sql);
    
    if (!$result) {
        echo "خطا در کوئری: " . $conn->error;
        return null;
    }
    
    if ($result->num_rows === 0) {
        return null;
    }
    
    // Increment views
    $conn->query("UPDATE blog SET views = views + 1 WHERE slug = '" . $slug . "'");
    
    return $result->fetch_assoc();
}

// تابع جدید: دریافت پست بلاگ با ID
function getBlogById($id) {
    global $conn;
    
    if (!$id || empty($id)) {
        return null;
    }
    
    $id = intval($id);
    
    if ($id <= 0) {
        return null;
    }
    
    $sql = "SELECT * FROM blog WHERE id = $id AND status = 'published' LIMIT 1";
    $result = $conn->query($sql);
    
    if (!$result) {
        echo "<!-- خطا در کوئری: " . $conn->error . " -->\n";
        return null;
    }
    
    if ($result->num_rows === 0) {
        echo "<!-- پست با ID $id پیدا نشد -->\n";
        return null;
    }
    
    // افزایش بازدید
    $conn->query("UPDATE blog SET views = views + 1 WHERE id = $id");
    
    return $result->fetch_assoc();
}

function getPortfolioCategories() {
    global $conn;
    
    $sql = "SELECT DISTINCT category FROM portfolio WHERE status = 'published' ORDER BY category";
    $result = $conn->query($sql);
    
    if (!$result) {
        return [];
    }
    
    return $result->fetch_all(MYSQLI_ASSOC);
}

function getBlogCategories() {
    global $conn;
    
    $sql = "SELECT DISTINCT category FROM blog WHERE status = 'published' ORDER BY category";
    $result = $conn->query($sql);
    
    if (!$result) {
        return [];
    }
    
    return $result->fetch_all(MYSQLI_ASSOC);
}

// چک کردن جداول
function checkTables() {
    global $conn;
    
    echo "<div style='background:#efe;padding:20px;margin:20px;font-family:tahoma;direction:rtl;border-radius:8px;'>";
    echo "<h3>✅ وضعیت جداول:</h3>";
    
    // Check Portfolio table
    $result = $conn->query("SELECT COUNT(*) as count FROM portfolio");
    if ($result) {
        $row = $result->fetch_assoc();
        echo "<p>📁 جدول Portfolio: " . $row['count'] . " رکورد</p>";
    }
    
    // Check Blog table
    $result = $conn->query("SELECT COUNT(*) as count FROM blog");
    if ($result) {
        $row = $result->fetch_assoc();
        echo "<p>📝 جدول Blog: " . $row['count'] . " رکورد</p>";
    }
    
    // List all portfolio slugs
    $result = $conn->query("SELECT id, title, slug FROM portfolio");
    if ($result && $result->num_rows > 0) {
        echo "<p><strong>Slugs موجود در Portfolio:</strong></p><ul>";
        while ($row = $result->fetch_assoc()) {
            echo "<li>ID: " . $row['id'] . " | Title: " . htmlspecialchars($row['title']) . " | Slug: <code>" . htmlspecialchars($row['slug']) . "</code></li>";
        }
        echo "</ul>";
    }
    
    echo "</div>";
}

// برای debug - این خط را کامنت کنید بعد از حل مشکل
// checkTables();
?>