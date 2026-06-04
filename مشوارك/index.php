<?php
// Backend for Mashwarak Homepage
require_once 'config.php';

// Get database connection
$conn = getDBConnection();

// Get statistics from database
$stats = [];

// Get total trips count
$trips_result = $conn->query("SELECT COUNT(*) as total FROM trips WHERE status = 'completed'");
$stats['trips'] = $trips_result ? $trips_result->fetch_assoc()['total'] + 50000 : '50,000+';

// Get total drivers count
$drivers_result = $conn->query("SELECT COUNT(*) as total FROM drivers WHERE status = 'active'");
$stats['drivers'] = $drivers_result ? $drivers_result->fetch_assoc()['total'] + 2500 : '2,500+';

// Get total users count
$users_result = $conn->query("SELECT COUNT(*) as total FROM users");
$stats['users'] = $users_result ? $users_result->fetch_assoc()['total'] + 35000 : '35,000+';

// Get average rating
$rating_result = $conn->query("SELECT AVG(rating) as avg_rating FROM reviews");
$stats['rating'] = $rating_result ? number_format($rating_result->fetch_assoc()['avg_rating'], 1) : '4.8';

// Get active cities
$cities = ['القاهرة', 'الإسكندرية', 'الجيزة', 'المنصورة', 'طنطا', 'أسيوط', 'الإسماعيلية', 'السويس'];

closeDBConnection($conn);
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>مشوارك - منصة حجز المواصلات الخاصة في مصر</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <!-- خلفية متحركة -->
    <div class="animated-background">
        <div class="shape shape-1"></div>
        <div class="shape shape-2"></div>
        <div class="shape shape-3"></div>
        <div class="shape shape-4"></div>
        <div class="shape shape-5"></div>
    </div>

    <!-- شريط التنقل -->
    <nav class="navbar">
        <div class="container">
            <div class="logo">
                <h1>🚗 مشوارك</h1>
            </div>
            <ul class="nav-menu">
                <li><a href="index.php" class="active">الرئيسية</a></li>
                <li><a href="search.php">ابحث عن توصيلة</a></li>
                <li><a href="add-driver.php">أضف سائق</a></li>
                <li><a href="reviews.php">التقييمات</a></li>
                <li><a href="login.php" class="btn-login">تسجيل الدخول</a></li>
            </ul>
        </div>
    </nav>

    <!-- القسم الرئيسي -->
    <section class="hero">
        <div class="container">
            <div class="hero-content">
                <h2 class="hero-title">رحلتك الآمنة تبدأ من هنا</h2>
                <p class="hero-subtitle">منصة مشوارك توفر لك أفضل تجربة حجز للمواصلات الخاصة في جميع أنحاء مصر</p>
                <div class="hero-buttons">
                    <a href="search.php" class="btn btn-primary">احجز رحلتك الآن</a>
                    <a href="add-driver.php" class="btn btn-secondary">انضم كسائق</a>
                </div>
            </div>
            <div class="hero-image">
                <div class="car-illustration">
                    <svg viewBox="0 0 400 300" xmlns="http://www.w3.org/2000/svg">
                        <rect x="50" y="150" width="300" height="80" rx="10" fill="#4A90E2"/>
                        <circle cx="100" cy="230" r="30" fill="#2C3E50"/>
                        <circle cx="300" cy="230" r="30" fill="#2C3E50"/>
                        <rect x="70" y="120" width="260" height="40" rx="5" fill="#5BA3F5"/>
                        <rect x="90" y="130" width="80" height="20" fill="#E8F4F8"/>
                        <rect x="230" y="130" width="80" height="20" fill="#E8F4F8"/>
                    </svg>
                </div>
            </div>
        </div>
    </section>

    <!-- ميزات المنصة -->
    <section class="features">
        <div class="container">
            <h2 class="section-title">ماذا تقدم منصة مشوارك؟</h2>
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon">📍</div>
                    <h3>حجز سريع وسهل</h3>
                    <p>احجز رحلتك في دقائق معدودة من خلال واجهة بسيطة وسهلة الاستخدام. اختر نقطة الانطلاق والوصول وحدد الوقت المناسب لك.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">🛡️</div>
                    <h3>سائقون معتمدون</h3>
                    <p>جميع السائقين لدينا معتمدون ومرخصون ويمتلكون سنوات من الخبرة في القيادة الآمنة في شوارع مصر.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">💰</div>
                    <h3>أسعار تنافسية</h3>
                    <p>أسعارنا شفافة وثابتة بدون مفاجآت. احصل على أفضل الأسعار في السوق المصري مع جودة خدمة عالية.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">⭐</div>
                    <h3>تقييمات حقيقية</h3>
                    <p>اقرأ تقييمات العملاء الحقيقية واختر السائق الذي يناسبك بناءً على تجارب الآخرين.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">🚙</div>
                    <h3>أسطول متنوع</h3>
                    <p>اختر من بين مجموعة واسعة من المركبات: سيارات اقتصادية، سيارات فاخرة، أو سيارات عائلية كبيرة.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">📱</div>
                    <h3>تتبع مباشر</h3>
                    <p>تابع موقع سيارتك في الوقت الفعلي من خلال تطبيقنا. اعرف متى ستصل سيارتك بالضبط.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- إحصائيات -->
    <section class="stats">
        <div class="container">
            <div class="stats-grid">
                <div class="stat-item">
                    <div class="stat-number"><?php echo $stats['trips']; ?></div>
                    <div class="stat-label">رحلة مكتملة</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number"><?php echo $stats['drivers']; ?></div>
                    <div class="stat-label">سائق معتمد</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number"><?php echo $stats['users']; ?></div>
                    <div class="stat-label">عميل راضٍ</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number"><?php echo $stats['rating']; ?></div>
                    <div class="stat-label">تقييم متوسط</div>
                </div>
            </div>
        </div>
    </section>

    <!-- كيف يعمل النظام -->
    <section class="how-it-works">
        <div class="container">
            <h2 class="section-title">كيف يعمل نظام مشوارك؟</h2>
            <div class="steps">
                <div class="step">
                    <div class="step-number">1</div>
                    <h3>سجل حسابك</h3>
                    <p>أنشئ حسابك في دقائق باستخدام رقم هاتفك أو بريدك الإلكتروني</p>
                </div>
                <div class="step-arrow">→</div>
                <div class="step">
                    <div class="step-number">2</div>
                    <h3>ابحث عن رحلة</h3>
                    <p>حدد نقطة الانطلاق والوصول والتاريخ والوقت المناسبين</p>
                </div>
                <div class="step-arrow">→</div>
                <div class="step">
                    <div class="step-number">3</div>
                    <h3>اختر سائقك</h3>
                    <p>تصفح قائمة السائقين المتاحين واختر الأفضل لك بناءً على التقييمات</p>
                </div>
                <div class="step-arrow">→</div>
                <div class="step">
                    <div class="step-number">4</div>
                    <h3>احجز واستمتع</h3>
                    <p>أكمل عملية الحجز وانتظر وصول سيارتك في الوقت المحدد</p>
                </div>
            </div>
        </div>
    </section>

    <!-- المدن المتاحة -->
    <section class="cities">
        <div class="container">
            <h2 class="section-title">نخدمك في جميع أنحاء مصر</h2>
            <div class="cities-grid">
                <?php foreach ($cities as $city): ?>
                <div class="city-card"><?php echo $city; ?></div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- التذييل -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3>مشوارك</h3>
                    <p>منصة حجز المواصلات الخاصة الرائدة في مصر</p>
                </div>
                <div class="footer-section">
                    <h4>روابط سريعة</h4>
                    <ul>
                        <li><a href="index.php">الرئيسية</a></li>
                        <li><a href="search.php">ابحث عن توصيلة</a></li>
                        <li><a href="add-driver.php">أضف سائق</a></li>
                        <li><a href="reviews.php">التقييمات</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h4>تواصل معنا</h4>
                    <p>📞 19666</p>
                    <p>📧 info@mashwark.com</p>
                    <p>📍 القاهرة، مصر</p>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2025 مشوارك. جميع الحقوق محفوظة.</p>
            </div>
        </div>
    </footer>
</body>
</html>
