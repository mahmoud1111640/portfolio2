<?php
// Backend for Mashwarak Login/Registration Page
require_once 'config.php';

$message = '';
$message_type = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $conn = getDBConnection();
    
    // Check if it's login or register
    if (isset($_POST['action'])) {
        if ($_POST['action'] == 'login') {
            // Login logic
            $email = $_POST['email'];
            $password = $_POST['password'];
            
            // Check in users table first
            $stmt = $conn->prepare("SELECT id, name, email, password FROM users WHERE email = ?");
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $result = $stmt->get_result();
            
            if ($result->num_rows > 0) {
                $user = $result->fetch_assoc();
                if (password_verify($password, $user['password']) || $password == $user['password']) {
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['user_name'] = $user['name'];
                    $_SESSION['user_email'] = $user['email'];
                    $_SESSION['user_type'] = 'customer';
                    $message = 'تم تسجيل الدخول بنجاح!';
                    $message_type = 'success';
                } else {
                    $message = 'كلمة المرور غير صحيحة!';
                    $message_type = 'error';
                }
            } else {
                // Check in drivers table
                $stmt = $conn->prepare("SELECT id, name, email, password, status FROM drivers WHERE email = ?");
                $stmt->bind_param("s", $email);
                $stmt->execute();
                $result = $stmt->get_result();
                
                if ($result->num_rows > 0) {
                    $driver = $result->fetch_assoc();
                    if ($driver['status'] != 'active') {
                        $message = 'حسابك قيد المراجعة. سيتم تفعيله خلال 24-48 ساعة.';
                        $message_type = 'error';
                    } elseif (password_verify($password, $driver['password']) || $password == $driver['password']) {
                        $_SESSION['user_id'] = $driver['id'];
                        $_SESSION['user_name'] = $driver['name'];
                        $_SESSION['user_email'] = $driver['email'];
                        $_SESSION['user_type'] = 'driver';
                        $message = 'تم تسجيل الدخول بنجاح!';
                        $message_type = 'success';
                    } else {
                        $message = 'كلمة المرور غير صحيحة!';
                        $message_type = 'error';
                    }
                } else {
                    $message = 'البريد الإلكتروني غير مسجل!';
                    $message_type = 'error';
                }
            }
            $stmt->close();
        } elseif ($_POST['action'] == 'register_customer') {
            // Customer registration
            $name = $_POST['name'];
            $phone = $_POST['phone'];
            $email = $_POST['email'];
            $password = $_POST['password'];
            
            // Check if email exists
            $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $result = $stmt->get_result();
            
            if ($result->num_rows > 0) {
                $message = 'البريد الإلكتروني مسجل بالفعل!';
                $message_type = 'error';
            } else {
                // Insert new user
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $conn->prepare("INSERT INTO users (name, phone, email, password) VALUES (?, ?, ?, ?)");
                $stmt->bind_param("ssss", $name, $phone, $email, $hashed_password);
                
                if ($stmt->execute()) {
                    $message = 'تم إنشاء الحساب بنجاح!';
                    $message_type = 'success';
                } else {
                    $message = 'حدث خطأ أثناء إنشاء الحساب!';
                    $message_type = 'error';
                }
            }
            $stmt->close();
        } elseif ($_POST['action'] == 'register_driver') {
            // Driver registration
            $name = $_POST['name'];
            $phone = $_POST['phone'];
            $email = $_POST['email'];
            $national_id = $_POST['national_id'];
            $license_number = $_POST['license'];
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
                // Insert new driver (pending approval)
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $conn->prepare("INSERT INTO drivers (name, phone, email, national_id, license_number, address, car_brand, car_model, car_year, car_color, car_plate, car_seats, experience, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending')");
                $stmt->bind_param("ssssssisisis", $name, $phone, $email, $national_id, $license_number, $_POST['address'], $_POST['car_brand'], $_POST['car_model'], $_POST['car_year'], $_POST['car_color'], $_POST['car_plate'], $_POST['car_seats'], $_POST['experience']);
                
                if ($stmt->execute()) {
                    $message = 'تم تقديم طلب التسجيل بنجاح! سيتم مراجعة طلبك خلال 24-48 ساعة.';
                    $message_type = 'success';
                } else {
                    $message = 'حدث خطأ أثناء تقديم الطلب!';
                    $message_type = 'error';
                }
            }
            $stmt->close();
        }
    }
    
    closeDBConnection($conn);
}

// Logout
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل الدخول - مشوارك</title>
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
                <li><a href="add-driver.php">أضف سائق</a></li>
                <li><a href="reviews.php">التقييمات</a></li>
                <li><a href="login.php" class="btn-login active">تسجيل الدخول</a></li>
            </ul>
        </div>
    </nav>

    <!-- قسم تسجيل الدخول -->
    <section class="auth-section">
        <div class="container">
            <?php if ($message): ?>
            <div class="message <?php echo $message_type; ?>">
                <?php echo $message; ?>
            </div>
            <?php endif; ?>
            
            <div class="auth-container">
                <!-- تسجيل الدخول -->
                <div class="auth-card">
                    <h2 class="auth-title">تسجيل الدخول</h2>
                    <p class="auth-subtitle">مرحباً بعودتك إلى مشوارك</p>
                    <form class="auth-form" method="POST">
                        <input type="hidden" name="action" value="login">
                        <div class="form-group">
                            <label for="login-email">البريد الإلكتروني أو رقم الهاتف</label>
                            <input type="text" id="login-email" name="email" placeholder="example@email.com أو 01XXXXXXXXX" required>
                            <span class="input-icon">📧</span>
                        </div>
                        <div class="form-group">
                            <label for="login-password">كلمة المرور</label>
                            <input type="password" id="login-password" name="password" placeholder="أدخل كلمة المرور" required>
                            <span class="input-icon">🔒</span>
                        </div>
                        <div class="form-options">
                            <label class="checkbox-label">
                                <input type="checkbox"> تذكرني
                            </label>
                            <a href="#" class="forgot-password">نسيت كلمة المرور؟</a>
                        </div>
                        <button type="submit" class="btn btn-primary btn-large btn-block">تسجيل الدخول</button>
                    </form>
                </div>

                <!-- إنشاء حساب -->
                <div class="auth-card">
                    <h2 class="auth-title">إنشاء حساب جديد</h2>
                    <p class="auth-subtitle">انضم إلى منصة مشوارك اليوم</p>
                    
                    <!-- اختيار نوع الحساب -->
                    <div class="account-type-selector">
                        <button type="button" class="account-type-btn active" data-type="customer" onclick="showCustomerForm()">
                            <span class="account-icon">👤</span>
                            <span>عميل</span>
                        </button>
                        <button type="button" class="account-type-btn" data-type="driver" onclick="showDriverForm()">
                            <span class="account-icon">🚗</span>
                            <span>سائق</span>
                        </button>
                    </div>

                    <!-- نموذج إنشاء حساب عميل -->
                    <form class="auth-form register-form" id="customer-form" method="POST">
                        <input type="hidden" name="action" value="register_customer">
                        <div class="form-group">
                            <label for="reg-name">الاسم الكامل</label>
                            <input type="text" id="reg-name" name="name" placeholder="مثال: أحمد محمد علي" required>
                            <span class="input-icon">👤</span>
                        </div>
                        <div class="form-group">
                            <label for="reg-phone">رقم الهاتف</label>
                            <input type="tel" id="reg-phone" name="phone" placeholder="01XXXXXXXXX" required>
                            <span class="input-icon">📱</span>
                        </div>
                        <div class="form-group">
                            <label for="reg-email">البريد الإلكتروني</label>
                            <input type="email" id="reg-email" name="email" placeholder="example@email.com" required>
                            <span class="input-icon">📧</span>
                        </div>
                        <div class="form-group">
                            <label for="reg-password">كلمة المرور</label>
                            <input type="password" id="reg-password" name="password" placeholder="8 أحرف على الأقل" required>
                            <span class="input-icon">🔒</span>
                        </div>
                        <div class="form-group">
                            <label for="reg-confirm-password">تأكيد كلمة المرور</label>
                            <input type="password" id="reg-confirm-password" placeholder="أعد إدخال كلمة المرور" required>
                            <span class="input-icon">🔒</span>
                        </div>
                        <button type="submit" class="btn btn-primary btn-large btn-block">إنشاء حساب</button>
                    </form>

                    <!-- نموذج إنشاء حساب سائق -->
                    <form class="auth-form register-form hidden" id="driver-form" method="POST">
                        <input type="hidden" name="action" value="register_driver">
                        <div class="form-group">
                            <label for="driver-reg-name">الاسم الكامل</label>
                            <input type="text" id="driver-reg-name" name="name" placeholder="مثال: محمود أحمد حسن" required>
                            <span class="input-icon">👤</span>
                        </div>
                        <div class="form-group">
                            <label for="driver-reg-phone">رقم الهاتف</label>
                            <input type="tel" id="driver-reg-phone" name="phone" placeholder="01XXXXXXXXX" required>
                            <span class="input-icon">📱</span>
                        </div>
                        <div class="form-group">
                            <label for="driver-reg-email">البريد الإلكتروني</label>
                            <input type="email" id="driver-reg-email" name="email" placeholder="example@email.com" required>
                            <span class="input-icon">📧</span>
                        </div>
                        <div class="form-group">
                            <label for="driver-reg-national-id">الرقم القومي</label>
                            <input type="text" id="driver-reg-national-id" name="national_id" placeholder="14 رقم" required>
                            <span class="input-icon">🆔</span>
                        </div>
                        <div class="form-group">
                            <label for="driver-reg-license">رقم رخصة القيادة</label>
                            <input type="text" id="driver-reg-license" name="license" placeholder="رقم رخصة القيادة" required>
                            <span class="input-icon">📄</span>
                        </div>
                        <div class="form-group">
                            <label for="driver-reg-address">العنوان</label>
                            <input type="text" id="driver-reg-address" name="address" placeholder="العنوان الكامل" required>
                            <span class="input-icon">📍</span>
                        </div>
                        <div class="form-group">
                            <label for="car-brand">الماركة</label>
                            <select id="car-brand" name="car_brand" required>
                                <option value="">اختر الماركة</option>
                                <option value="تويوتا">تويوتا</option>
                                <option value="هيونداي">هيونداي</option>
                                <option value="شيفروليه">شيفروليه</option>
                                <option value="نيسان">نيسان</option>
                                <option value="مرسيدس بنز">مرسيدس بنز</option>
                                <option value="بي إم دبليو">بي إم دبليو</option>
                                <option value="كيا">كيا</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="car-model">الموديل</label>
                            <input type="text" id="car-model" name="car_model" placeholder="مثال: كامري 2023" required>
                        </div>
                        <div class="form-group">
                            <label for="car-year">سنة الصنع</label>
                            <input type="number" id="car-year" name="car_year" min="2010" max="2025" placeholder="2023" required>
                        </div>
                        <div class="form-group">
                            <label for="car-color">اللون</label>
                            <input type="text" id="car-color" name="car_color" placeholder="مثال: أبيض" required>
                        </div>
                        <div class="form-group">
                            <label for="car-plate">رقم اللوحة</label>
                            <input type="text" id="car-plate" name="car_plate" placeholder="مثال: أ ب ج 1234" required>
                        </div>
                        <div class="form-group">
                            <label for="car-seats">عدد المقاعد</label>
                            <select id="car-seats" name="car_seats" required>
                                <option value="4">4 مقاعد</option>
                                <option value="5">5 مقاعد</option>
                                <option value="7">7 مقاعد</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="experience">سنوات الخبرة</label>
                            <select id="experience" name="experience" required>
                                <option value="1-3">1-3 سنوات</option>
                                <option value="3-5">3-5 سنوات</option>
                                <option value="5-10">5-10 سنوات</option>
                                <option value="10+">أكثر من 10 سنوات</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="driver-reg-password">كلمة المرور</label>
                            <input type="password" id="driver-reg-password" name="password" placeholder="8 أحرف على الأقل" required>
                            <span class="input-icon">🔒</span>
                        </div>
                        <div class="form-group">
                            <label for="driver-reg-confirm-password">تأكيد كلمة المرور</label>
                            <input type="password" id="driver-reg-confirm-password" placeholder="أعد إدخال كلمة المرور" required>
                            <span class="input-icon">🔒</span>
                        </div>
                        <button type="submit" class="btn btn-primary btn-large btn-block">إنشاء حساب سائق</button>
                        <p class="form-note">سيتم التحقق من معلوماتك خلال 24-48 ساعة</p>
                    </form>
                </div>
            </div>

            <!-- مزايا الحساب -->
            <div class="account-benefits">
                <h3 class="section-subtitle">مزايا إنشاء حساب في مشوارك</h3>
                <div class="benefits-list">
                    <div class="benefit-item">
                        <span class="benefit-icon">⚡</span>
                        <span>حجز أسرع مع حفظ معلوماتك</span>
                    </div>
                    <div class="benefit-item">
                        <span class="benefit-icon">📊</span>
                        <span>تتبع تاريخ رحلاتك</span>
                    </div>
                    <div class="benefit-item">
                        <span class="benefit-icon">💳</span>
                        <span>طرق دفع متعددة وآمنة</span>
                    </div>
                    <div class="benefit-item">
                        <span class="benefit-icon">🎁</span>
                        <span>عروض حصرية وخصومات</span>
                    </div>
                    <div class="benefit-item">
                        <span class="benefit-icon">⭐</span>
                        <span>نقاط مكافآت لكل رحلة</span>
                    </div>
                    <div class="benefit-item">
                        <span class="benefit-icon">🔔</span>
                        <span>إشعارات فورية عن الرحلات</span>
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

    <script>
        function showCustomerForm() {
            document.getElementById('customer-form').classList.remove('hidden');
            document.getElementById('driver-form').classList.add('hidden');
            document.querySelectorAll('.account-type-btn').forEach(btn => btn.classList.remove('active'));
            document.querySelector('[data-type="customer"]').classList.add('active');
        }

        function showDriverForm() {
            document.getElementById('customer-form').classList.add('hidden');
            document.getElementById('driver-form').classList.remove('hidden');
            document.querySelectorAll('.account-type-btn').forEach(btn => btn.classList.remove('active'));
            document.querySelector('[data-type="driver"]').classList.add('active');
        }
    </script>
</body>
</html>
