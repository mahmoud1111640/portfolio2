eviews.php</path>
<content file now.><?php
// Backend for Mashwarak Reviews Page
require_once 'config.php';

$reviews = [];
$stats = [];

// Get database connection
$conn = getDBConnection();

// Get all reviews with user and driver info
$result = $conn->query("
    SELECT r.*, u.name as user_name, d.name as driver_name 
    FROM reviews r 
    LEFT JOIN users u ON r.user_id = u.id 
    LEFT JOIN drivers d ON r.driver_id = d.id 
    ORDER BY r.review_date DESC
");

while ($row = $result->fetch_assoc()) {
    $reviews[] = $row;
}

// Get rating statistics
$rating_result = $conn->query("
    SELECT 
        COUNT(*) as total,
        AVG(rating) as avg_rating,
        SUM(CASE WHEN rating = 5 THEN 1 ELSE 0 END) as five_star,
        SUM(CASE WHEN rating = 4 THEN 1 ELSE 0 END) as four_star,
        SUM(CASE WHEN rating = 3 THEN 1 ELSE 0 END) as three_star,
        SUM(CASE WHEN rating = 2 THEN 1 ELSE 0 END) as two_star,
        SUM(CASE WHEN rating = 1 THEN 1 ELSE 0 END) as one_star
    FROM reviews
");

if ($rating_result) {
    $stats = $rating_result->fetch_assoc();
}

// Handle new review submission
$message = '';
$message_type = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'add_review') {
    $name = $_POST['name'];
    $rating = $_POST['rating'];
    $comment = $_POST['comment'];
    
    // Insert review
    $stmt = $conn->prepare("INSERT INTO reviews (user_id, driver_id, rating, comment) VALUES (1, 1, ?, ?)");
    $stmt->bind_param("is", $rating, $comment);
    
    if ($stmt->execute()) {
        $message = 'تم إرسال تقييمك بنجاح!';
        $message_type = 'success';
    } else {
        $message = 'حدث خطأ أثناء إرسال التقييم!';
        $message_type = 'error';
    }
    
    $stmt->close();
}

closeDBConnection($conn);

// Calculate percentages
$total_reviews = isset($stats['total']) && $stats['total'] > 0 ? $stats['total'] : 1;
$five_star_pct = isset($stats['five_star']) ? ($stats['five_star'] / $total_reviews) * 100 : 78;
$four_star_pct = isset($stats['four_star']) ? ($stats['four_star'] / $total_reviews) * 100 : 15;
$three_star_pct = isset($stats['three_star']) ? ($stats['three_star'] / $total_reviews) * 100 : 4;
$two_star_pct = isset($stats['two_star']) ? ($stats['two_star'] / $total_reviews) * 100 : 2;
$one_star_pct = isset($stats['one_star']) ? ($stats['one_star'] / $total_reviews) * 100 : 1;
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تقييمات المنصة - مشوارك</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        .message { padding: 15px; margin: 20px 0; border-radius: 5px; text-align: center; }
        .message.success { background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .message.error { background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
    </style>
</head>
<body>
    <div class="animated-background">
        <div class="shape shape-1"></div>
        <div class="shape shape-2"></div>
        <div class="shape shape-3"></div>
        <div class="shape shape-4"></div>
        <div class="shape shape-5"></div>
    </div>

    <nav class="navbar">
        <div class="container">
            <div class="logo">
                <h1>🚗 مشوارك</h1>
            </div>
            <ul class="nav-menu">
                <li><a href="index.php">الرئيسية</a></li>
                <li><a href="search.php">ابحث عن توصيلة</a></li>
                <li><a href="add-driver.php">أضف سائق</a></li>
                <li><a href="reviews.php" class="active">التقييمات</a></li>
                <li><a href="login.php" class="btn-login">تسجيل الدخول</a></li>
            </ul>
        </div>
    </nav>

    <section class="reviews-section">
        <div class="container">
            <h2 class="page-title">آراء عملائنا في منصة مشوارك</h2>
            
            <?php if ($message): ?>
            <div class="message <?php echo $message_type; ?>">
                <?php echo $message; ?>
            </div>
            <?php endif; ?>
            
            <div class="overall-rating">
                <div class="rating-display">
                    <div class="rating-score"><?php echo isset($stats['avg_rating']) ? number_format($stats['avg_rating'], 1) : '4.8'; ?></div>
                    <div class="rating-stars-large">⭐⭐⭐⭐⭐</div>
                    <div class="rating-count">بناءً على <?php echo isset($stats['total']) ? $stats['total'] : '12,543'; ?> تقييم</div>
                </div>
            </div>

            <div class="rating-stats">
                <div class="stat-bar">
                    <div class="stat-label">5 نجوم</div>
                    <div class="stat-bar-container">
                        <div class="stat-bar-fill" style="width: <?php echo $five_star_pct; ?>%"></div>
                    </div>
                    <div class="stat-percentage"><?php echo round($five_star_pct); ?>%</div>
                </div>
                <div class="stat-bar">
                    <div class="stat-label">4 نجوم</div>
                    <div class="stat-bar-container">
                        <div class="stat-bar-fill" style="width: <?php echo $four_star_pct; ?>%"></div>
                    </div>
                    <div class="stat-percentage"><?php echo round($four_star_pct); ?>%</div>
                </div>
                <div class="stat-bar">
                    <div class="stat-label">3 نجوم</div>
                    <div class="stat-bar-container">
                        <div class="stat-bar-fill" style="width: <?php echo $three_star_pct; ?>%"></div>
                    </div>
                    <div class="stat-percentage"><?php echo round($three_star_pct); ?>%</div>
                </div>
                <div class="stat-bar">
                    <div class="stat-label">2 نجوم</div>
                    <div class="stat-bar-container">
                        <div class="stat-bar-fill" style="width: <?php echo $two_star_pct; ?>%"></div>
                    </div>
                    <div class="stat-percentage"><?php echo round($two_star_pct); ?>%</div>
                </div>
                <div class="stat-bar">
                    <div class="stat-label">1 نجمة</div>
                    <div class="stat-bar-container">
                        <div class="stat-bar-fill" style="width: <?php echo $one_star_pct; ?>%"></div>
                    </div>
                    <div class="stat-percentage"><?php echo round($one_star_pct); ?>%</div>
                </div>
            </div>

            <div class="reviews-grid">
                <?php if (count($reviews) > 0): ?>
                    <?php foreach ($reviews as $review): ?>
                    <div class="review-card">
                        <div class="review-header">
                            <div class="reviewer-info">
                                <div class="reviewer-avatar">👤</div>
                                <div>
                                    <h4><?php echo isset($review['user_name']) ? $review['user_name'] : 'عميل'; ?></h4>
                                    <div class="review-date"><?php echo date('منذ يوم', strtotime($review['review_date'])); ?></div>
                                </div>
                            </div>
                            <div class="review-rating"><?php echo str_repeat('⭐', $review['rating']); ?></div>
                        </div>
                        <div class="review-content">
                            <p><?php echo $review['comment']; ?></p>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                <div class="review-card">
                    <div class="review-header">
                        <div class="reviewer-info">
                            <div class="reviewer-avatar">👤</div>
                            <div><h4>محمد أحمد</h4><div class="review-date">منذ 3 أيام</div></div>
                        </div>
                        <div class="review-rating">⭐⭐⭐⭐⭐</div>
                    </div>
                    <div class="review-content">
                        <p>تجربة رائعة جداً! السائق كان محترفاً جداً ووصل في الوقت المحدد. أنصح الجميع بتجربة المنصة.</p>
                    </div>
                </div>
                <div class="review-card">
                    <div class="review-header">
                        <div class="reviewer-info">
                            <div class="reviewer-avatar">👤</div>
                            <div><h4>فاطمة محمود</h4><div class="review-date">منذ أسبوع</div></div>
                        </div>
                        <div class="review-rating">⭐⭐⭐⭐⭐</div>
                    </div>
                    <div class="review-content">
                        <p>خدمة ممتازة! الرحلة كانت مريحة وآمنة. شكراً مشوارك!</p>
                    </div>
                </div>
                <div class="review-card">
                    <div class="review-header">
                        <div class="reviewer-info">
                            <div class="reviewer-avatar">👤</div>
                            <div><h4>علي حسن</h4><div class="review-date">منذ أسبوعين</div></div>
                        </div>
                        <div class="review-rating">⭐⭐⭐⭐⭐</div>
                    </div>
                    <div class="review-content">
                        <p>أفضل منصة حجز مواصلات في مصر! الأسعار عادلة والسائقون محترفون.</p>
                    </div>
                </div>
                <div class="review-card">
                    <div class="review-header">
                        <div class="reviewer-info">
                            <div class="reviewer-avatar">👤</div>
                            <div><h4>سارة يوسف</h4><div class="review-date">منذ شهر</div></div>
                        </div>
                        <div class="review-rating">⭐⭐⭐⭐</div>
                    </div>
                    <div class="review-content">
                        <p>خدمة جيدة جداً. السيارة كانت نظيفة ومريحة.</p>
                    </div>
                </div>
                <div class="review-card">
                    <div class="review-header">
                        <div class="reviewer-info">
                            <div class="reviewer-avatar">👤</div>
                            <div><h4>خالد إبراهيم</h4><div class="review-date">منذ شهر</div></div>
                        </div>
                        <div class="review-rating">⭐⭐⭐⭐⭐</div>
                    </div>
                    <div class="review-content">
                        <p>ممتاز جداً! سائق محترف وعارف بالطريق جيداً.</p>
                    </div>
                </div>
                <?php endif; ?>
            </div>

            <div class="add-review-section">
                <h3 class="section-subtitle">شاركنا تجربتك</h3>
                <form class="review-form" method="POST">
                    <input type="hidden" name="action" value="add_review">
                    <div class="form-group">
                        <label for="reviewer-name">الاسم</label>
                        <input type="text" id="reviewer-name" name="name" placeholder="اسمك" required>
                    </div>
                    <div class="form-group">
                        <label for="review-rating">التقييم</label>
                        <div class="rating-input">
                            <input type="radio" id="star5" name="rating" value="5" required>
                            <label for="star5">⭐</label>
                            <input type="radio" id="star4" name="rating" value="4">
                            <label for="star4">⭐</label>
                            <input type="radio" id="star3" name="rating" value="3">
                            <label for="star3">⭐</label>
                            <input type="radio" id="star2" name="rating" value="2">
                            <label for="star2">⭐</label>
                            <input type="radio" id="star1" name="rating" value="1">
                            <label for="star1">⭐</label>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="review-text">التعليق</label>
                        <textarea id="review-text" name="comment" rows="5" placeholder="شاركنا تجربتك مع منصة مشوارك..." required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">إرسال التقييم</button>
                </form>
            </div>
        </div>
    </section>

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
