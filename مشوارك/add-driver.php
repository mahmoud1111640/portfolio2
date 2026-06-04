<?php
// Backend for Mashwarak Add Driver Page
require_once 'config.php';

$message = '';
$message_type = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $conn = getDBConnection();
    
    // Get form data
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $national_id = $_POST['national_id'];
    $address = $_POST['address'];
    $car_brand = $_POST['car_brand'];
    $car_model = $_POST['car_model'];
    $car_year = $_POST['car_year'];
    $car_color = $_POST['car_color'];
    $car_plate = $_POST['car_plate'];
    $car_seats = $_POST['car_seats'];
    $experience = $_POST['experience'];
    $password = $_POST['password'];
    
    // Check if email exists
    $stmt = $conn->prepare("SELECT id FROM drivers WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $message = 'البريد الإلكتروني مسجل بالفعل!';
        $message_type = 'error';
    } else {
        // Hash password
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        
        // Insert new driver (pending approval)
        $stmt = $conn->prepare("INSERT INTO drivers (name, phone, email, national_id, license_number, address, car_brand, car_model, car_year, car_color, car_plate, car_seats, experience, password, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending')");
        $license = 'DL' . rand(1000, 9999);
        $stmt->bind_param("ssssssisisiss", $name, $phone, $email, $national_id, $license, $address, $car_brand, $car_model, $car_year, $car_color, $car_plate, $car_seats, $experience, $hashed_password);
        
        if ($stmt->execute()) {
            $message = 'تم تقديم طلب التسجيل بنجاح! سيتم مراجعة طلبك خلال 24-48 ساعة.';
            $message_type = 'success';
        } else {
            $message = 'حدث خطأ أثناء تقديم الطلب!';
            $message_type = 'error';
        }
    }
    
    $stmt->close();
    closeDBConnection($conn);
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>أضف سائق جديد - مشوارك</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        .message {
            padding: 15px;
            margin: 20px 0;
            border-radius: 5px;
            text-align: center;
        }
        .message.success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .message.error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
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
                <li><a href="search.php">ابحث عن توصيلة</a></li>
                <li><a href="add-driver.php" class="active">أضف سائق</a></li>
                <li><a href="reviews.php">التقييمات</a></li>
                <li><a href="login.php" class="btn-login">تسجيل الدخول</a></li>
            </ul>
        </div>
    </nav>

    <!-- قسم إضافة سائق -->
    <section class="add-driver-section">
        <div class="container">
            <h2 class="page-title">انضم إلى منصة مشوارك كسائق</h2>
            <p class="page-subtitle">كن جزءاً من أكبر شبكة سائقين في مصر واكسب دخل إضافي من سيارتك</p>

            <?php if ($message): ?>
            <div class="message <?php echo $message_type; ?>">
                <?php echo $message; ?>
            </div>
            <?php endif; ?>

            <div class="driver-form-container">
                <form class="driver-form" method="POST">
                    <div class="form-section">
                        <h3 class="form-section-title">المعلومات الشخصية</h3>
                        <div class="form-row">
                            <div class="form-group">
                                <label for="driver-name">الاسم الكامل</label>
                                <input type="text" id="driver-name" name="name" placeholder="مثال: أحمد محمد علي" required>
                                <span class="input-icon">👤</span>
                            </div>
                            <div class="form-group">
                                <label for="driver-phone">رقم الهاتف</label>
                                <input type="tel" id="driver-phone" name="phone" placeholder="01XXXXXXXXX" required>
                                <span class="input-icon">📱</span>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label for="driver-email">البريد الإلكتروني</label>
                                <input type="email" id="driver-email" name="email" placeholder="example@email.com" required>
                                <span class="input-icon">📧</span>
                            </div>
                            <div class="form-group">
                                <label for="driver-national-id">الرقم القومي</label>
                                <input type="text" id="driver-national-id" name="national_id" placeholder="14 رقم" required>
                                <span class="input-icon">🆔</span>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="driver-address">العنوان</label>
                            <input type="text" id="driver-address" name="address" placeholder="مثال: شارع النيل، المعادي، القاهرة" required>
                            <span class="input-icon">📍</span>
                        </div>
                    </div>

                    <div class="form-section">
                        <h3 class="form-section-title">معلومات السيارة</h3>
                        <div class="form-row">
                            <div class="form-group">
                                <label for="car-brand">الماركة</label>
                                <select id="car-brand" name="car_brand" required>
                                    <option value="">اختر الماركة</option>
                                    <option value="toyota">تويوتا</option>
                                    <option value="hyundai">هيونداي</option>
                                    <option value="chevrolet">شيفروليه</option>
                                    <option value="nissan">نissan</option>
                                    <option value="mercedes">مرسيدس بنز</option>
                                    <option value="bmw">بي إم دبليو</option>
                                    <option value="kia">كيا</option>
                                    <option value="other">أخرى</option>
                                </select>
                                <span class="input-icon">🚗</span>
                            </div>
                            <div class="form-group">
                                <label for="car-model">الموديل</label>
                                <input type="text" id="car-model" name="car_model" placeholder="مثال: كامري 2023" required>
                                <span class="input-icon">🚙</span>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label for="car-year">سنة الصنع</label>
                                <input type="number" id="car-year" name="car_year" min="2010" max="2025" placeholder="2023" required>
                                <span class="input-icon">📅</span>
                            </div>
                            <div class="form-group">
                                <label for="car-color">اللون</label>
                                <input type="text" id="car-color" name="car_color" placeholder="مثال: أبيض" required>
                                <span class="input-icon">🎨</span>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label for="car-plate">رقم اللوحة</label>
                                <input type="text" id="car-plate" name="car_plate" placeholder="مثال: أ ب ج 1234" required>
                                <span class="input-icon">🔢</span>
                            </div>
                            <div class="form-group">
                                <label for="car-seats">عدد المقاعد</label>
                                <select id="car-seats" name="car_seats" required>
                                    <option value="4">4 مقاعد</option>
                                    <option value="5">5 مقاعد</option>
                                    <option value="7">7 مقاعد</option>
                                </select>
                                <span class="input-icon">👥</span>
                            </div>
                        </div>
                    </div>

                    <div class="form-section">
                        <h3 class="form-section-title">معلومات إضافية</h3>
                        <div class="form-group">
                            <label for="experience">سنوات الخبرة في القيادة</label>
                            <select id="experience" name="experience" required>
                                <option value="1-3">1-3 سنوات</option>
                                <option value="3-5">3-5 سنوات</option>
                                <option value="5-10">5-10 سنوات</option>
                                <option value="10+">أكثر من 10 سنوات</option>
                            </select>
                            <span class="input-icon">⭐</span>
                        </div>
                        <div class="form-group">
                            <label for="driver-password">كلمة المرور</label>
                            <input type="password" id="driver-password" name="password" placeholder="8 أحرف على الأقل" required>
                            <span class="input-icon">🔒</span>
                        </div>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary btn-large">إرسال الطلب</button>
                        <p class="form-note">سيتم مراجعة طلبك خلال 24-48 ساعة وسنتصل بك للتحقق من المعلومات</p>
                    </div>
                </form>
            </div>

            <!-- مزايا الانضمام -->
            <div class="benefits-section">
                <h3 class="section-subtitle">لماذا تنضم إلى مشوارك؟</h3>
                <div class="benefits-grid">
                    <div class="benefit-card">
                        <div class="benefit-icon">💰</div>
                        <h4>أرباح جيدة</h4>
                        <p>احصل على 80% من قيمة كل رحلة مع إمكانية كسب مئات الجنيهات يومياً</p>
                    </div>
                    <div class="benefit-card">
                        <div class="benefit-icon">⏰</div>
                        <h4>مرونة في العمل</h4>
                        <p>اختر ساعات العمل التي تناسبك واعمل بدوام كامل أو جزئي</p>
                    </div>
                    <div class="benefit-card">
                        <div class="benefit-icon">📱</div>
                        <h4>تطبيق سهل</h4>
                        <p>تطبيق بسيط وسهل الاستخدام لإدارة رحلاتك وأرباحك</p>
                    </div>
                    <div class="benefit-card">
                        <div class="benefit-icon">🛡️</div>
                        <h4>تأمين شامل</h4>
                        <p>نوفر لك تأمين شامل على السيارة والسائق أثناء العمل</p>
                    </div>
                </div>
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
