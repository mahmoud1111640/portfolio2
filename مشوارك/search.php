<?php
// Backend for Mashwarak Search Page
require_once 'config.php';

$trips = [];
$search_performed = false;

// Handle search form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' || isset($_GET['from'])) {
    $conn = getDBConnection();
    $search_performed = true;
    
    // Get search parameters
    $from = isset($_POST['from']) ? $_POST['from'] : (isset($_GET['from']) ? $_GET['from'] : '');
    $to = isset($_POST['to']) ? $_POST['to'] : (isset($_GET['to']) ? $_GET['to'] : '');
    $date = isset($_POST['date']) ? $_POST['date'] : (isset($_GET['date']) ? $_GET['date'] : '');
    $passengers = isset($_POST['passengers']) ? $_POST['passengers'] : (isset($_GET['passengers']) ? $_GET['passengers'] : 1);
    
    // Build query
    $query = "SELECT t.*, d.name as driver_name, d.rating, d.car_brand, d.car_model, d.car_color 
              FROM trips t 
              LEFT JOIN drivers d ON t.driver_id = d.id 
              WHERE t.status = 'available'";
    
    $params = [];
    $types = "";
    
    if (!empty($from)) {
        $query .= " AND t.from_location LIKE ?";
        $params[] = "%" . $from . "%";
        $types .= "s";
    }
    
    if (!empty($to)) {
        $query .= " AND t.to_location LIKE ?";
        $params[] = "%" . $to . "%";
        $types .= "s";
    }
    
    if (!empty($date)) {
        $query .= " AND t.trip_date >= ?";
        $params[] = $date;
        $types .= "s";
    }
    
    $query .= " AND t.seats_available >= ? ORDER BY t.trip_date ASC, t.trip_time ASC";
    $params[] = $passengers;
    $types .= "i";
    
    // Prepare and execute
    $stmt = $conn->prepare($query);
    if (!empty($params)) {
        $stmt->bind_param($types, ...$params);
    }
    $stmt->execute();
    $result = $stmt->get_result();
    
    while ($row = $result->fetch_assoc()) {
        $trips[] = $row;
    }
    
    $stmt->close();
    closeDBConnection($conn);
} else {
    // If no search performed, show some default trips
    $conn = getDBConnection();
    $result = $conn->query("SELECT t.*, d.name as driver_name, d.rating, d.car_brand, d.car_model, d.car_color 
                           FROM trips t 
                           LEFT JOIN drivers d ON t.driver_id = d.id 
                           WHERE t.status = 'available' 
                           ORDER BY t.trip_date ASC, t.trip_time ASC 
                           LIMIT 10");
    
    while ($row = $result->fetch_assoc()) {
        $trips[] = $row;
    }
    
    closeDBConnection($conn);
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ابحث عن توصيلة - مشوارك</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        .no-results {
            text-align: center;
            padding: 40px;
            color: #666;
        }
    </style>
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
                <li><a href="index.php">الرئيسية</a></li>
                <li><a href="search.php" class="active">ابحث عن توصيلة</a></li>
                <li><a href="add-driver.php">أضف سائق</a></li>
                <li><a href="reviews.php">التقييمات</a></li>
                <li><a href="login.php" class="btn-login">تسجيل الدخول</a></li>
            </ul>
        </div>
    </nav>

    <!-- قسم البحث -->
    <section class="search-section">
        <div class="container">
            <h2 class="page-title">ابحث عن توصيلة واحجز رحلتك</h2>
            <div class="search-form-container">
                <form class="search-form" method="POST">
                    <div class="form-group">
                        <label for="from">من أين؟</label>
                        <input type="text" id="from" name="from" placeholder="مثال: ميدان التحرير، القاهرة" required value="<?php echo isset($from) ? $from : ''; ?>">
                        <span class="input-icon">📍</span>
                    </div>
                    <div class="form-group">
                        <label for="to">إلى أين؟</label>
                        <input type="text" id="to" name="to" placeholder="مثال: مطار القاهرة الدولي" required value="<?php echo isset($to) ? $to : ''; ?>">
                        <span class="input-icon">🎯</span>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="date">التاريخ</label>
                            <input type="date" id="date" name="date" required value="<?php echo isset($date) ? $date : ''; ?>">
                            <span class="input-icon">📅</span>
                        </div>
                        <div class="form-group">
                            <label for="time">الوقت</label>
                            <input type="time" id="time" name="time">
                            <span class="input-icon">🕐</span>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="passengers">عدد الركاب</label>
                        <select id="passengers" name="passengers" required>
                            <option value="1" <?php echo (isset($passengers) && $passengers == 1) ? 'selected' : ''; ?>>1 راكب</option>
                            <option value="2" <?php echo (isset($passengers) && $passengers == 2) ? 'selected' : ''; ?>>2 راكب</option>
                            <option value="3" <?php echo (isset($passengers) && $passengers == 3) ? 'selected' : ''; ?>>3 راكب</option>
                            <option value="4" <?php echo (isset($passengers) && $passengers == 4) ? 'selected' : ''; ?>>4 راكب</option>
                            <option value="5" <?php echo (isset($passengers) && $passengers == 5) ? 'selected' : ''; ?>>5+ راكب</option>
                        </select>
                        <span class="input-icon">👥</span>
                    </div>
                    <button type="submit" class="btn btn-primary btn-large">ابحث عن رحلة</button>
                </form>
            </div>
        </div>
    </section>

    <!-- نتائج البحث -->
    <section class="results-section">
        <div class="container">
            <h3 class="section-subtitle">الرحلات المتاحة</h3>
            
            <?php if (count($trips) > 0): ?>
            <div class="results-grid">
                <?php foreach ($trips as $trip): ?>
                <div class="trip-card">
                    <div class="trip-header">
                        <div class="driver-info">
                            <div class="driver-avatar">👨‍✈️</div>
                            <div>
                                <h4><?php echo $trip['driver_name']; ?></h4>
                                <div class="rating">
                                    <span class="stars"><?php echo str_repeat('⭐', floor($trip['rating'])); ?></span>
                                    <span class="rating-text"><?php echo number_format($trip['rating'], 1); ?></span>
                                </div>
                            </div>
                        </div>
                        <div class="trip-price">
                            <span class="price"><?php echo number_format($trip['price']); ?></span>
                            <span class="currency">جنيه</span>
                        </div>
                    </div>
                    <div class="trip-details">
                        <div class="route">
                            <div class="route-point">
                                <span class="point-icon">📍</span>
                                <span><?php echo $trip['from_location']; ?></span>
                            </div>
                            <div class="route-line"></div>
                            <div class="route-point">
                                <span class="point-icon">🎯</span>
                                <span><?php echo $trip['to_location']; ?></span>
                            </div>
                        </div>
                        <div class="trip-info">
                            <div class="info-item">
                                <span class="info-icon">🚗</span>
                                <span><?php echo $trip['car_brand'] . ' ' . $trip['car_model']; ?></span>
                            </div>
                            <div class="info-item">
                                <span class="info-icon">📅</span>
                                <span><?php echo date('Y-m-d', strtotime($trip['trip_date'])); ?></span>
                            </div>
                            <div class="info-item">
                                <span class="info-icon">🕐</span>
                                <span><?php echo date('H:i', strtotime($trip['trip_time'])); ?></span>
                            </div>
                            <div class="info-item">
                                <span class="info-icon">👥</span>
                                <span><?php echo $trip['seats_available']; ?> مقاعد</span>
                            </div>
                        </div>
                    </div>
                    <div class="trip-features">
                        <span class="feature-badge">✓ مكيف</span>
                        <span class="feature-badge">✓ WiFi</span>
                        <span class="feature-badge">✓ دفع إلكتروني</span>
                    </div>
                    <button class="btn btn-primary btn-block" onclick="alert('سيتم تحويلك لصفحة الحجز...')">احجز الآن</button>
                </div>
                <?php endforeach; ?>
            </div>
            <?php else: ?>
            <div class="no-results">
                <h3>لا توجد رحلات متاحة</h3>
                <p>لم يتم العثور على رحلات تطابق بحثك. حاول تغيير معايير البحث.</p>
            </div>
            <?php endif; ?>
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
