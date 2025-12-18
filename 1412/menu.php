<?php 
require 'db.php'; 
// เริ่ม Session หากยังไม่ได้เริ่ม
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>รายการสินค้า | ร้านของขวัญแห่งความหอมหวาน</title>

    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;500;600&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />

    <style>
        /* =========================================
           CORE STYLES (ดีไซน์เดิม)
           ========================================= */
        :root {
            --primary-color: #ff8fa3;
            --primary-dark: #e06c80;
            --accent-color: #006241;
            --bg-color: #fffdf9;
            --text-color: #333333;
            --white: #ffffff;
            --shadow-soft: 0 4px 15px rgba(0, 0, 0, 0.05);
            --shadow-hard: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        * { box-sizing: border-box; }

        body {
            font-family: 'Kanit', sans-serif;
            background-color: var(--bg-color);
            color: var(--text-color);
            margin: 0; padding: 0;
            display: flex; flex-direction: column;
            min-height: 100vh;
            scroll-behavior: smooth;
        }

        a { text-decoration: none; color: inherit; transition: all 0.3s ease; }
        img { max-width: 100%; display: block; }

        /* Navbar */
        nav {
            background-color: var(--white);
            padding: 10px 20px;
            display: flex; justify-content: space-between; align-items: center;
            box-shadow: var(--shadow-soft);
            position: fixed; width: 100%; top: 0; z-index: 1000;
            height: 70px;
        }

        .nav-brand { display: flex; align-items: center; font-weight: 600; color: var(--primary-dark); font-size: 1.2rem; }
        .nav-logo { height: 45px; width: auto; margin-right: 12px; }

        .nav-links { display: flex; gap: 25px; align-items: center; }
        .nav-links a { color: #555; font-size: 1rem; position: relative; white-space: nowrap; }
        .nav-links a:hover, .nav-links a.active { color: var(--primary-dark); }
        
        .nav-actions { display: flex; align-items: center; gap: 15px; }

        .search-wrapper { position: relative; }
        .search-input {
            padding: 8px 35px 8px 15px; border: 1px solid #ddd;
            border-radius: 20px; font-family: 'Kanit', sans-serif;
            width: 160px; transition: width 0.3s;
        }
        .search-input:focus { width: 220px; border-color: var(--primary-color); outline: none; }
        .search-icon { position: absolute; right: 12px; top: 50%; transform: translateY(-50%); color: #aaa; pointer-events: none; }

        .hamburger { display: none; font-size: 1.5rem; color: var(--text-color); cursor: pointer; }

        .btn { padding: 8px 20px; border-radius: 20px; border: none; cursor: pointer; font-family: 'Kanit', sans-serif; font-size: 0.9rem; transition: 0.3s; white-space: nowrap; }
        .btn-login { background: transparent; border: 1px solid var(--primary-color); color: var(--primary-color); }
        .btn-login:hover { background: var(--primary-color); color: white; }
        .btn-register { background: var(--primary-color); color: white; }
        
        .cart-wrapper { position: relative; cursor: pointer; margin-right: 10px; }
        .cart-icon-btn { font-size: 1.4rem; color: var(--accent-color); transition: 0.3s; }
        .cart-badge {
            position: absolute; top: -8px; right: -8px;
            background-color: #ff4757; color: white;
            font-size: 0.7rem; font-weight: bold;
            width: 18px; height: 18px; border-radius: 50%;
            display: flex; justify-content: center; align-items: center;
        }

        /* Menu Grid */
        header {
            background: linear-gradient(135deg, #ff9a9e 0%, #fecfef 100%);
            color: var(--white); padding: 50px 20px; text-align: center;
            font-size: 1.8rem; margin-top: 70px;
            box-shadow: var(--shadow-hard); text-shadow: 1px 1px 2px rgba(0,0,0,0.1);
        }

        .main-container {
            padding: 40px 20px; max-width: 1100px; margin: 0 auto;
            width: 100%; flex: 1; display: flex; flex-direction: column; gap: 40px;
        }

        .menu-grid {
            display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 30px; justify-content: center;
        }

        .menu-card {
            background-color: var(--white); border-radius: 15px;
            overflow: hidden; box-shadow: var(--shadow-soft);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            height: 100%; display: flex; flex-direction: column;
            position: relative;
        }
        .menu-card:hover { transform: translateY(-8px); box-shadow: 0 10px 25px rgba(0,0,0,0.1); }
        .menu-img { width: 100%; height: 200px; object-fit: cover; border-bottom: 3px solid #f9f9f9; }
        .menu-info { padding: 20px; text-align: center; flex-grow: 1; display: flex; flex-direction: column; justify-content: space-between; }
        .menu-name { font-size: 1.2rem; font-weight: 600; color: var(--text-color); margin-bottom: 10px; }
        .menu-price { font-size: 1.1rem; color: var(--primary-dark); font-weight: 500; margin-bottom: 15px; }

        .btn-add-cart {
            background-color: var(--accent-color); color: white;
            border: none; padding: 10px; border-radius: 8px;
            width: 100%; cursor: pointer; font-family: 'Kanit';
            transition: 0.2s; display: flex; align-items: center; justify-content: center; gap: 8px;
        }
        .btn-add-cart:hover { background-color: #004d33; }

        /* Footer */
        footer { background-color: var(--accent-color); color: white; padding-top: 50px; margin-top: auto; }
        .footer-content {
            max-width: 1200px; margin: 0 auto; padding: 0 20px 40px 20px;
            display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 40px;
        }
        .footer-section h3 { color: #ffe0b2; margin-top: 0; border-bottom: 1px solid rgba(255,255,255,0.2); padding-bottom: 10px; display: inline-block; }
        .footer-section ul li { margin-bottom: 10px; font-size: 0.95rem; }
        .social-links a { font-size: 1.5rem; margin-right: 15px; color: white; }
        .copyright-bar { background-color: #004d33; text-align: center; padding: 20px; font-size: 0.9rem; color: rgba(255,255,255,0.8); }

        /* Modals */
        .modal-overlay {
            display: none; position: fixed; z-index: 2000;
            left: 0; top: 0; width: 100%; height: 100%;
            background-color: rgba(0, 0, 0, 0.5); backdrop-filter: blur(4px);
            align-items: center; justify-content: center;
        }
        .modal-overlay.show { display: flex; }
        .modal-box {
            background: #fff; padding: 30px; border-radius: 12px;
            width: 90%; max-width: 450px; position: relative;
            box-shadow: 0 20px 40px rgba(0,0,0,0.2);
            animation: zoomIn 0.3s ease; text-align: center;
        }
        @keyframes zoomIn { from {transform: scale(0.8); opacity: 0;} to {transform: scale(1); opacity: 1;} }
        .modal-close { position: absolute; top: 15px; right: 20px; font-size: 24px; color: #aaa; cursor: pointer; }

        /* Form & Cart UI */
        .form-group { text-align: left; margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: 500; }
        .form-group input { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 6px; font-family: 'Kanit'; }
        
        .btn-full { width: 100%; padding: 12px; margin-top: 10px; background: var(--primary-color); color: white; border: none; border-radius: 6px; cursor: pointer; font-size: 1rem; font-family: 'Kanit'; }
        .btn-cancel { background: #f44336; color: white; padding: 10px 20px; border: none; border-radius: 6px; cursor: pointer; font-family: 'Kanit'; }
        .btn-success { background: #2ecc71; }

        /* Bill & Cart Items */
        .bill-paper { background: #fff; padding: 20px; border: 1px solid #eee; box-shadow: 0 0 10px rgba(0,0,0,0.05); font-family: 'Courier New', Courier, monospace; color: #333; text-align: left; }
        .bill-header { text-align: center; border-bottom: 1px dashed #333; padding-bottom: 10px; margin-bottom: 10px; }
        .bill-row { display: flex; justify-content: space-between; font-size: 0.9rem; margin-bottom: 5px; }
        .bill-total { font-weight: bold; font-size: 1.1rem; }
        .bill-divider { border-bottom: 1px dashed #333; margin: 10px 0; }
        .bill-footer { text-align: center; margin-top: 15px; font-size: 0.8rem; }

        .cart-items-container { max-height: 300px; overflow-y: auto; margin: 15px 0; text-align: left; }
        .cart-item-row { display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #eee; padding: 10px 0; }
        .cart-controls { display: flex; align-items: center; gap: 8px; }
        .btn-qty { width: 25px; height: 25px; border-radius: 50%; border: 1px solid #ddd; background: white; cursor: pointer; }
        .btn-remove { color: red; cursor: pointer; margin-left: 10px; }
        .cart-total-display { font-size: 1.2rem; font-weight: bold; margin-top: 15px; color: var(--accent-color); text-align: right; }

        /* --- [ส่วนที่เพิ่ม 1] CSS สำหรับตกแต่งใบเสร็จจริง --- */
        .receipt-real-paper {
            background: #fff; padding: 25px; width: 100%;
            font-family: 'Courier New', Courier, monospace; /* ฟอนต์สลิป */
            border-top: 5px solid #ff8fa3;
            position: relative;
        }
        .receipt-real-paper::after { /* รอยหยักด้านล่าง */
            content: ""; position: absolute; bottom: -5px; left: 0; width: 100%; height: 10px;
            background: radial-gradient(circle, transparent, transparent 50%, #fff 50%, #fff 100%) -7px -2px / 16px 16px repeat-x; transform: rotate(180deg);
        }
        .address-box {
            background: #fff0f3; padding: 15px; border-radius: 8px; margin-bottom: 15px;
            text-align: left; border: 1px dashed #ff8fa3;
        }
        .address-box input, .address-box textarea {
            width: 100%; padding: 8px; margin-top: 5px; margin-bottom: 10px;
            border: 1px solid #ddd; border-radius: 4px; font-family: 'Kanit';
        }
        /* ---------------------------------------------------- */

        /* Mobile */
        @media (max-width: 850px) {
            .hamburger { display: block; }
            .nav-links, .nav-actions { display: none; width: 100%; flex-direction: column; background: white; padding: 15px 0; border-top: 1px solid #f0f0f0; gap: 15px; }
            nav.active .nav-links, nav.active .nav-actions { display: flex; }
            header { margin-top: 70px; }
            .search-input { width: 80%; }
            .cart-wrapper { order: -1; margin-right: 0; }
            .nav-actions .cart-wrapper { display: none; }
            .mobile-cart { position: absolute; right: 60px; top: 22px; display: block; }
            .menu-grid { grid-template-columns: repeat(auto-fill, minmax(160px, 1fr)); gap: 15px; }
        }
        @media (min-width: 851px) { .mobile-cart { display: none; } }
    </style>
</head>

<body>

    <nav id="navbar">
        <div class="nav-brand">
            <img src="โลโก้/l1.png" alt="ไข่หวานพาแซ่บ โลโก้" class="nav-logo">
            <span style="font-size: 0.9rem;">ร้านของขวัญแห่งความหอมหวาน</span>
        </div>

        <div class="cart-wrapper mobile-cart" onclick="openModal('cartModal')">
            <i class="fas fa-shopping-basket cart-icon-btn"></i>
            <span class="cart-badge" id="cartCountMobile">0</span>
        </div>

        <div class="hamburger" id="hamburger">
            <i class="fas fa-bars"></i>
        </div>

        <div class="nav-links">
            <a href="index.php"><i class="fas fa-home"></i> หน้าแรก</a>
            <a href="menu.php" class="active"><i class="fas fa-spray-can"></i> เมนูแนะนำ</a>
            <a href="index.php#payment-section"><i class="fas fa-credit-card"></i> ชำระเงิน</a>
        </div>

        <div class="nav-actions">
            <div class="search-wrapper">
                <input type="text" id="searchInput" class="search-input" onkeyup="searchList()" placeholder="ค้นหา...">
                <i class="fas fa-search search-icon"></i>
            </div>
            
            <div class="cart-wrapper" onclick="openModal('cartModal')">
                <i class="fas fa-shopping-basket cart-icon-btn"></i>
                <span class="cart-badge" id="cartCountDesktop">0</span>
            </div>

            <?php if(isset($_SESSION['username'])): ?>
                <span style="font-size:0.9rem;">คุณ <b><?php echo $_SESSION['username']; ?></b></span>
                <?php if($_SESSION['role'] == 'admin'): ?>
                    <a href="admin.php" style="color:red; font-size:0.8rem; margin-left:5px;">[จัดการ]</a>
                <?php endif; ?>
                <a href="action.php?logout=1" class="btn btn-login" style="border-color:#aaa; color:#555;">ออกระบบ</a>
            <?php else: ?>
                <button onclick="openModal('loginModal')" class="btn btn-login">เข้าสู่ระบบ</button>
                <button onclick="openModal('registerModal')" class="btn btn-register">สมัครสมาชิก</button>
            <?php endif; ?>
        </div>
    </nav>

    <header>
        <div>✨ เมนูแนะนำ ✨</div>
        <div style="font-size: 1rem; margin-top: 10px; font-weight: 300;">เลือกความอร่อยได้ด้วยตัวคุณเอง</div>
    </header>

    <main class="main-container">
        
        <div class="menu-grid" id="menuGrid">
            
            <?php
            $sql = "SELECT * FROM products ORDER BY id DESC";
            $result = $conn->query($sql);

            if ($result && $result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    ?>
                    <div class="menu-card">
                        <img class="menu-img" src="<?php echo $row['image']; ?>" alt="<?php echo $row['name']; ?>">
                        
                        <div class="menu-info">
                            <div>
                                <div class="menu-name"><?php echo $row['name']; ?></div>
                                <div class="menu-price"><?php echo number_format($row['price']); ?> บาท</div>
                            </div>
                            <button class="btn-add-cart" onclick="addToCart(<?php echo $row['id']; ?>, '<?php echo $row['name']; ?>', <?php echo $row['price']; ?>)">
                                <i class="fas fa-plus-circle"></i> ใส่ตะกร้า
                            </button>
                        </div>
                    </div>
                    <?php
                }
            } else {
                echo "<p style='text-align:center; width:100%; color:#888;'>กำลังโหลดสินค้า หรือยังไม่มีสินค้าในระบบ</p>";
            }
            ?>

        </div>

    </main>

    <footer>
        <div class="footer-content">
            <div class="footer-section">
                <div style="display: flex; align-items: center; margin-bottom: 15px;">
                    <img src="โลโก้/l1.png" alt="logo footer" style="width: 50px; margin-right: 10px;">
                    <h3>เกี่ยวกับเรา</h3>
                </div>
                <ul>
                    <li>ร้านของขวัญแห่งความหอมหวาน</li>
                    <li>ตัวแทนจำหน่ายน้ำหอมแท้ 100%</li>
                    <li>ตั้งอยู่ในตัวเมืองสกลนคร</li>
                    <li>เปิดบริการ: 09:00 - 20:00 น.</li>
                </ul>
            </div>

            <div class="footer-section">
                <h3>ติดต่อเรา</h3>
                <ul>
                    <li><i class="fas fa-user"></i> คุณปิติ อินทร์พจน์ (ไข่หวาน) คุณภณิตา ศรีลำพัง (กิ๊ฟซ่า)</li>
                    <li><i class="fas fa-phone"></i> 098-150-9975/0827602203</li>
                    <li><i class="fas fa-envelope"></i> 67319010044@swdtcmail.com</li>
                    <li><a href="https://www.facebook.com/share/1BdZTKfASz/" target="_blank"><i class="fab fa-facebook"></i> Facebook: ปิติ อินทร์พจน์</a></li>
                </ul>
            </div>

            <div class="footer-section">
                <h3>ติดตามข่าวสาร</h3>
                <div class="social-links" style="margin-bottom: 10px;">
                    <a href="https://www.facebook.com/share/1BdZTKfASz/" target="_blank"><i class="fab fa-facebook"></i></a>
                    <a href="https://www.instagram.com/pitiinphot?igsh=aWx3NGh4YzllNXNw" target="_blank"><i class="fab fa-instagram"></i></a>
                    <a href="https://line.me/ti/p/7FKgXfSrA7" target="_blank"><i class="fab fa-line"></i></a>
                </div>
                <form onsubmit="event.preventDefault(); alert('ขอบคุณที่ติดตาม!');" style="display: flex; gap: 5px;">
                    <input type="email" placeholder="อีเมลของคุณ" style="padding: 8px; border: none; border-radius: 4px; flex: 1;">
                    <button style="padding: 8px; border: none; background: white; color: var(--accent-color); border-radius: 4px; cursor: pointer;">ส่ง</button>
                </form>
            </div>

            <div class="footer-section">
                <h3>QR CODE ร้าน</h3>
                <img src="รับตังค์/987.jpg" alt="QR Code" style="width: 100px; border-radius: 5px;">
            </div>
        </div>

        <div class="copyright-bar">
            © 2025 ไข่หวานพาแซ่บ | สดชื่นทุกแก้ว แซ่บทุกคำ
        </div>
    </footer>

    <div id="cartModal" class="modal-overlay">
        <div class="modal-box">
            <span class="modal-close" onclick="closePopup('cartModal')">&times;</span>
            <h2 style="color: var(--accent-color);"><i class="fas fa-shopping-basket"></i> ตะกร้าสินค้า</h2>
            
            <div id="cartItems" class="cart-items-container">
                <p style="color:#888;">ยังไม่มีสินค้าในตะกร้า</p>
            </div>

            <div class="cart-total-display">
                รวมทั้งหมด: <span id="cartTotal">0</span> บาท
            </div>

            <div style="margin-top: 20px;">
                <button onclick="goToPayment()" class="btn-full" style="background-color: var(--accent-color);">ชำระเงิน</button>
                <button onclick="closePopup('cartModal')" class="btn-full" style="background-color: #ddd; color: #333; margin-top:10px;">เลือกซื้อต่อ</button>
            </div>
        </div>
    </div>

    <div id="paymentModal" class="modal-overlay">
        <div class="modal-box">
            <span class="modal-close" onclick="closePopup('paymentModal')">&times;</span>
            <h2 style="color: var(--accent-color);">ชำระเงิน / จัดส่ง</h2>
            
            <p style="font-size: 1.1rem;">ยอดชำระทั้งสิ้น: <span id="paymentTotal" style="color: var(--primary-dark); font-weight: bold;">0</span> บาท</p>
            
            <div style="margin: 10px 0; background: #f9f9f9; padding: 10px; border-radius: 10px; display:flex; align-items:center; gap:15px;">
                <img src="รับตังค์/987.jpg" alt="QR Payment" style="width: 80px; border: 1px solid #ddd;">
                <div style="text-align:left; font-size:0.85rem; color:#555;">
                    <b>ธ.กสิกรไทย</b><br>
                    นายปิติ อินทร์พจน์<br>
                    <span style="color:red; font-size:0.7rem;">*สแกนจ่ายแล้วกดยืนยันด้านล่าง</span>
                </div>
            </div>

            <form action="action.php" method="post" id="checkoutForm">
                 
                 <div class="address-box">
                    <h4 style="margin:0 0 10px 0; color:var(--primary-dark);"><i class="fas fa-map-marker-alt"></i> ข้อมูลจัดส่ง</h4>
                    
                    <label style="font-size:0.9rem;">ชื่อผู้รับ:</label>
                    <input type="text" name="cus_name" placeholder="ชื่อ-นามสกุล" 
                           value="<?php echo isset($_SESSION['username']) ? $_SESSION['username'] : ''; ?>" required>
                    
                    <label style="font-size:0.9rem;">ที่อยู่จัดส่ง:</label>
                    <textarea name="cus_address" placeholder="บ้านเลขที่, ถนน, ตำบล, จังหวัด, รหัสไปรษณีย์..." rows="3" required></textarea>
                 </div>

                 <input type="hidden" name="cart_data" id="hiddenCartData">
                 <input type="hidden" name="total_price" id="hiddenTotalPrice">
                 
                 <button type="submit" name="confirm_payment" class="btn-full btn-success">
                    <i class="fas fa-check-circle"></i> ยืนยันการโอนเงิน
                 </button>
            </form>
            
            <button onclick="closePopup('paymentModal')" class="btn-full" style="background-color: #ddd; color: #333; margin-top:10px;">ย้อนกลับ</button>
        </div>
    </div>

    <div id="receiptModal" class="modal-overlay">
        <div class="modal-box" style="background-color: #f2f2f2;"> 
            <span class="modal-close" onclick="closePopup('receiptModal')">&times;</span>
            <div class="bill-paper" id="billContent">
                </div>
        </div>
    </div>

    <div id="loginModal" class="modal-overlay">
        <div class="modal-box">
            <span class="modal-close" onclick="closePopup('loginModal')">&times;</span>
            <img src="https://www.w3schools.com/howto/img_avatar2.png" alt="Avatar" style="width: 90px; border-radius: 50%; border: 3px solid #eee; margin-bottom: 15px;">
            <h2 style="margin-top: 0;">เข้าสู่ระบบ</h2>
            
            <form action="action.php" method="post">
                <div class="form-group">
                    <label>ชื่อผู้ใช้ หรือ อีเมล</label>
                    <input type="text" placeholder="Username" name="uname" required>
                </div>
                <div class="form-group">
                    <label>รหัสผ่าน</label>
                    <input type="password" placeholder="Password" name="psw" required>
                </div>
                <button type="submit" name="login" class="btn-full">เข้าสู่ระบบ</button>
            </form>

            <button onclick="closePopup('loginModal')" class="btn-cancel" style="margin-top:10px;">ยกเลิก</button>
        </div>
    </div>

    <div id="registerModal" class="modal-overlay">
        <div class="modal-box">
            <span class="modal-close" onclick="closePopup('registerModal')">&times;</span>
            <h2 style="color: var(--accent-color);">สมัครสมาชิกใหม่</h2>
            
            <form action="action.php" method="post">
                <div class="form-group">
                    <label>อีเมล</label>
                    <input type="email" placeholder="name@email.com" name="email" required>
                </div>
                <div class="form-group">
                    <label>รหัสผ่าน</label>
                    <input type="password" placeholder="Password" name="psw-reg" required>
                </div>
                <div class="form-group">
                    <label>ยืนยันรหัสผ่าน</label>
                    <input type="password" placeholder="Confirm Password" name="psw-repeat" required>
                </div>
                <button type="submit" name="register" class="btn-full" style="background: var(--accent-color);">ยืนยันการสมัคร</button>
            </form>
        </div>
    </div>

    <?php if(isset($_GET['show_bill']) && isset($_SESSION['bill_info'])): 
        $bill = $_SESSION['bill_info']; 
    ?>
    <div id="finalReceiptModal" class="modal-overlay" style="display: flex;">
        <div class="modal-box" style="padding:0; background:transparent; box-shadow:none;">
            
            <div class="receipt-real-paper">
                <div style="text-align: center; margin-bottom: 20px;">
                    <h3 style="margin:0; text-transform:uppercase;">ใบเสร็จรับเงิน</h3>
                    <span style="font-size: 12px;">ร้านของขวัญแห่งความหอมหวาน</span>
                </div>

                <div class="bill-divider"></div>

                <div style="font-size: 12px; line-height: 1.6; text-align: left;">
                    <b>เลขที่ใบเสร็จ:</b> <?php echo $bill['id']; ?><br>
                    <b>วันที่:</b> <?php echo $bill['date']; ?><br>
                    <b>ลูกค้า:</b> <?php echo $bill['name']; ?><br>
                    <b>ที่อยู่จัดส่ง:</b><br> 
                    <span style="display:block; margin-left:10px; color:#555;"><?php echo $bill['address']; ?></span>
                </div>

                <div class="bill-divider"></div>

                <div style="font-weight: bold; font-size: 12px; margin-bottom: 5px; text-align: left;">รายการสินค้า</div>
                <?php foreach($bill['items'] as $item): ?>
                <div class="bill-row">
                    <span><?php echo $item['name']; ?> (x<?php echo $item['qty']; ?>)</span>
                    <span><?php echo number_format($item['price'] * $item['qty']); ?></span>
                </div>
                <?php endforeach; ?>

                <div class="bill-divider"></div>

                <div class="bill-row" style="font-weight: bold; font-size: 18px; margin-top:10px;">
                    <span>ยอดรวมสุทธิ</span>
                    <span><?php echo number_format($bill['total']); ?> บาท</span>
                </div>

                <div style="text-align: center; margin-top: 30px; font-size:12px;">
                    ขอบคุณที่อุดหนุนค่ะ 🙏<br>**********
                </div>
            </div>

            <button onclick="finishReceipt()" class="btn-full" style="background: white; color: #333; margin-top: 15px;">ปิดหน้าต่าง</button>
        </div>
    </div>

    <script>
        function finishReceipt() {
            // ล้างตะกร้าสินค้าใน LocalStorage (เพราะจ่ายเงินแล้ว)
            localStorage.removeItem('myCart'); 
            // รีเฟรชหน้าเพื่อเคลียร์ URL
            window.location.href = 'menu.php';
        }
    </script>
    <?php 
        // เคลียร์ Session เพื่อไม่ให้บิลค้าง
        unset($_SESSION['bill_info']); 
    endif; 
    ?>
    <script>
        // --- Shopping Cart Logic ---
        // เช็คว่ามี myCart ใน localStorage หรือไม่ ถ้ามีให้โหลดมา
        let cart = JSON.parse(localStorage.getItem('myCart')) || [];
        updateCartUI(); // อัพเดทหน้าจอทันทีที่โหลด

        function addToCart(id, name, price) {
            let existingItem = cart.find(item => item.id === id);
            if (existingItem) { existingItem.qty++; } 
            else { cart.push({ id: id, name: name, price: price, qty: 1 }); }
            
            saveCart(); // บันทึกลง LocalStorage
            
            const cartBadge = document.getElementById('cartCountDesktop');
            cartBadge.style.transform = "scale(1.5)";
            setTimeout(() => cartBadge.style.transform = "scale(1)", 200);
        }

        function removeFromCart(index) {
            cart.splice(index, 1);
            saveCart();
        }

        function changeQty(index, change) {
            cart[index].qty += change;
            if (cart[index].qty <= 0) cart.splice(index, 1); // ลบออกถ้าเหลือน้อยกว่า 1
            saveCart();
        }

        function saveCart() {
            localStorage.setItem('myCart', JSON.stringify(cart));
            updateCartUI();
        }

        function updateCartUI() {
            const totalQty = cart.reduce((sum, item) => sum + item.qty, 0);
            document.getElementById('cartCountDesktop').innerText = totalQty;
            document.getElementById('cartCountMobile').innerText = totalQty;

            const cartItemsContainer = document.getElementById('cartItems');
            const cartTotalElement = document.getElementById('cartTotal');
            
            let html = '';
            let total = 0;

            if (cart.length === 0) {
                html = '<p style="color:#888; margin-top:20px;">ยังไม่มีสินค้าในตะกร้า</p>';
            } else {
                cart.forEach((item, index) => {
                    let itemTotal = item.price * item.qty;
                    total += itemTotal;
                    html += `
                    <div class="cart-item-row">
                        <div style="flex:1;">
                            <span style="font-weight:500;">${item.name}</span><br>
                            <span style="font-size:0.85rem; color:#888;">${item.price} บ.</span>
                        </div>
                        <div class="cart-controls">
                            <button class="btn-qty" onclick="changeQty(${index}, -1)">-</button>
                            <span>${item.qty}</span>
                            <button class="btn-qty" onclick="changeQty(${index}, 1)">+</button>
                            <i class="fas fa-trash-alt btn-remove" onclick="removeFromCart(${index})"></i>
                        </div>
                    </div>`;
                });
            }
            cartItemsContainer.innerHTML = html;
            cartTotalElement.innerText = total.toLocaleString();

            // เตรียมข้อมูลส่งเข้า Form
            document.getElementById('hiddenCartData').value = JSON.stringify(cart);
            document.getElementById('hiddenTotalPrice').value = total;
            document.getElementById('payTotal') ? document.getElementById('payTotal').innerText = total.toLocaleString() : null; // อัพเดทในหน้า modal จ่ายเงินถ้าเปิดอยู่
        }

        function goToPayment() {
            if (cart.length === 0) {
                alert("กรุณาเลือกสินค้าก่อน");
                return;
            }
            closePopup('cartModal');
            document.getElementById('paymentTotal').innerText = document.getElementById('cartTotal').innerText;
            openModal('paymentModal');
        }

        // --- Standard UI Functions ---
        const hamburger = document.getElementById('hamburger');
        const navbar = document.getElementById('navbar');
        hamburger.addEventListener('click', () => navbar.classList.toggle('active'));

        function openModal(id) { document.getElementById(id).classList.add('show'); }
        function closePopup(id) { document.getElementById(id).classList.remove('show'); }
        window.onclick = function(e) { if(e.target.classList.contains('modal-overlay')) e.target.classList.remove('show'); }

        function searchList() {
            const input = document.getElementById('searchInput');
            const filter = input.value.toLowerCase();
            const cards = document.getElementsByClassName('menu-card');
            for (let i = 0; i < cards.length; i++) {
                const name = cards[i].querySelector('.menu-name').innerText;
                if(name.toLowerCase().indexOf(filter) > -1) {
                    cards[i].style.display = "";
                    // cards[i].parentElement.style.display = ""; // เอาออกถ้าไม่ได้ใช้ div ครอบ
                } else {
                    cards[i].style.display = "none";
                }
            }
        }
    </script>
</body>
</html>