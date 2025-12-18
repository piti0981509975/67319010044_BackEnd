<?php
session_start();
require 'db.php';

// --- 1. Security Check: ต้องเป็น Admin เท่านั้น ---
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    echo "<script>alert('คุณไม่มีสิทธิ์เข้าถึงหน้านี้'); window.location='index.php';</script>";
    exit();
}

// --- 2. Handle Form Submissions (PHP Logic) ---

// เพิ่มสินค้า
if (isset($_POST['add_product'])) {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];
    $category = $_POST['category'];

    // จัดการอัปโหลดรูปภาพ
    $target_dir = "รูปสินค้า/"; // **ต้องสร้างโฟลเดอร์นี้ไว้ด้วย**
    if (!file_exists($target_dir)) { mkdir($target_dir, 0777, true); }
    
    $filename = basename($_FILES["image"]["name"]);
    $target_file = $target_dir . $filename;
    $uploadOk = 1;

    // ถ้ามีการเลือกไฟล์
    if($filename != "") {
        if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
            $image_path = $target_file;
        } else {
            $image_path = "https://via.placeholder.com/150"; // รูปสำรองถ้าอัปโหลดไม่ผ่าน
        }
    } else {
        $image_path = "https://via.placeholder.com/150";
    }

    $sql = "INSERT INTO products (name, price, image, stock, category) VALUES ('$name', '$price', '$image_path', '$stock', '$category')";
    
    if ($conn->query($sql) === TRUE) {
        $_SESSION['msg'] = "เพิ่มสินค้าเรียบร้อยแล้ว!";
        header("Location: admin.php");
        exit();
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}

// ลบสินค้า
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $sql = "DELETE FROM products WHERE id = $id";
    if ($conn->query($sql) === TRUE) {
        $_SESSION['msg'] = "ลบสินค้าเรียบร้อยแล้ว!";
        header("Location: admin.php");
        exit();
    }
}

?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | ร้านของขวัญแห่งความหอมหวาน</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        :root {
            --primary: #ff8fa3;       /* ชมพูหลัก */
            --primary-dark: #e06c80;  /* ชมพูเข้ม */
            --secondary: #fff0f3;     /* ชมพูอ่อนพื้นหลัง */
            --accent: #006241;        /* เขียว */
            --text: #4a4a4a;
            --white: #ffffff;
            --shadow: 0 5px 15px rgba(255, 143, 163, 0.2);
        }

        body {
            font-family: 'Kanit', sans-serif;
            background-color: var(--secondary);
            margin: 0;
            display: flex;
            min-height: 100vh;
            color: var(--text);
        }

        /* Sidebar */
        .sidebar {
            width: 260px;
            background: linear-gradient(180deg, var(--primary) 0%, var(--primary-dark) 100%);
            color: white;
            padding: 20px;
            position: fixed;
            height: 100%;
            box-shadow: 4px 0 15px rgba(0,0,0,0.1);
        }

        .brand {
            font-size: 1.4rem;
            font-weight: 600;
            margin-bottom: 40px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .menu-item {
            display: block;
            padding: 12px 20px;
            color: rgba(255,255,255,0.9);
            text-decoration: none;
            border-radius: 10px;
            margin-bottom: 10px;
            transition: 0.3s;
            font-size: 1rem;
        }
        .menu-item:hover, .menu-item.active {
            background: rgba(255,255,255,0.25);
            color: white;
            font-weight: 500;
        }
        .menu-item i { width: 25px; }

        /* Main Content */
        .main-content {
            margin-left: 260px;
            padding: 30px;
            width: 100%;
        }

        /* Stats Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        .card {
            background: var(--white);
            padding: 25px;
            border-radius: 15px;
            box-shadow: var(--shadow);
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: transform 0.3s;
        }
        .card:hover { transform: translateY(-5px); }
        .card-info h3 { margin: 0; font-size: 2rem; color: var(--primary-dark); }
        .card-info p { margin: 5px 0 0; color: #888; font-size: 0.9rem; }
        .card-icon {
            font-size: 2.5rem;
            color: var(--primary-dark);
            opacity: 0.2;
        }

        /* Table & Forms Container */
        .content-box {
            background: var(--white);
            border-radius: 15px;
            padding: 25px;
            box-shadow: var(--shadow);
            margin-bottom: 30px;
        }
        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            border-bottom: 2px solid var(--secondary);
            padding-bottom: 15px;
        }
        .section-title { font-size: 1.2rem; font-weight: 600; color: var(--primary-dark); }

        /* Table Styles */
        table { width: 100%; border-collapse: collapse; }
        th { background-color: var(--secondary); color: var(--primary-dark); padding: 12px; text-align: left; border-radius: 8px 8px 0 0; }
        td { padding: 12px; border-bottom: 1px solid #eee; vertical-align: middle; }
        tr:hover { background-color: #fafafa; }
        .product-img { width: 50px; height: 50px; object-fit: cover; border-radius: 8px; border: 1px solid #ddd; }
        
        /* Buttons */
        .btn { padding: 8px 15px; border-radius: 8px; border: none; cursor: pointer; transition: 0.2s; font-family: 'Kanit'; }
        .btn-del { background: #ffebee; color: #c62828; }
        .btn-del:hover { background: #ffcdd2; }
        .btn-primary { background: var(--primary); color: white; padding: 10px 25px; font-size: 1rem; }
        .btn-primary:hover { background: var(--primary-dark); box-shadow: 0 5px 10px rgba(224, 108, 128, 0.4); }

        /* Form Styles */
        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 8px; font-weight: 500; color: #555; }
        .form-group input, .form-group select {
            width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 8px; font-family: 'Kanit';
            transition: 0.3s;
        }
        .form-group input:focus { border-color: var(--primary); outline: none; box-shadow: 0 0 0 3px rgba(255, 143, 163, 0.2); }
        .full-width { grid-column: span 2; }

        @media (max-width: 768px) {
            .sidebar { width: 70px; padding: 20px 10px; text-align: center; }
            .brand span, .menu-item span { display: none; }
            .main-content { margin-left: 70px; }
            .form-grid { grid-template-columns: 1fr; }
            .full-width { grid-column: span 1; }
        }
    </style>
</head>
<body>

    <div class="sidebar">
        <div class="brand">
            <i class="fas fa-crown"></i>
            <span>Admin Panel</span>
        </div>
        <a href="#" class="menu-item active"><i class="fas fa-th-large"></i> <span>ภาพรวม</span></a>
        <a href="#product-section" class="menu-item"><i class="fas fa-box-open"></i> <span>จัดการสินค้า</span></a>
        <a href="index.php" class="menu-item"><i class="fas fa-store"></i> <span>หน้าร้าน</span></a>
        <a href="action.php?logout=1" class="menu-item" style="margin-top: auto; background: rgba(0,0,0,0.1);"><i class="fas fa-sign-out-alt"></i> <span>ออกจากระบบ</span></a>
    </div>

    <div class="main-content">
        
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
            <div>
                <h1 style="margin: 0; color: var(--text);">สวัสดี, <?php echo $_SESSION['username']; ?> 👋</h1>
                <p style="margin: 5px 0 0; color: #888;">จัดการร้านค้าของคุณได้ที่นี่</p>
            </div>
            <div style="text-align: right;">
                <span style="background: var(--white); padding: 5px 15px; border-radius: 20px; font-size: 0.9rem; color: #888; box-shadow: var(--shadow);">
                    <i class="fas fa-calendar-alt"></i> <?php echo date("d/m/Y"); ?>
                </span>
            </div>
        </div>

        <?php
            // นับจำนวนสินค้า
            $res_prod = $conn->query("SELECT COUNT(*) as total FROM products");
            $row_prod = $res_prod->fetch_assoc();
            $total_products = $row_prod['total'];
        ?>
        <div class="stats-grid">
            <div class="card">
                <div class="card-info">
                    <h3><?php echo $total_products; ?></h3>
                    <p>สินค้าทั้งหมด</p>
                </div>
                <i class="fas fa-box card-icon"></i>
            </div>
            <div class="card">
                <div class="card-info">
                    <h3>0</h3> <p>คำสั่งซื้อวันนี้</p>
                </div>
                <i class="fas fa-shopping-cart card-icon" style="color: var(--accent);"></i>
            </div>
            <div class="card">
                <div class="card-info">
                    <h3>admin</h3>
                    <p>สิทธิ์การใช้งาน</p>
                </div>
                <i class="fas fa-user-shield card-icon" style="color: #f39c12;"></i>
            </div>
        </div>

        <div class="content-box" id="product-section">
            <div class="section-header">
                <div class="section-title"><i class="fas fa-plus-circle"></i> เพิ่มสินค้าใหม่</div>
            </div>
            <form action="admin.php" method="post" enctype="multipart/form-data">
                <div class="form-grid">
                    <div class="form-group">
                        <label>ชื่อสินค้า</label>
                        <input type="text" name="name" required placeholder="เช่น น้ำหอมกลิ่นกุหลาบ">
                    </div>
                    <div class="form-group">
                        <label>หมวดหมู่</label>
                        <select name="category">
                            <option value="general">ทั่วไป</option>
                            <option value="best_seller">ขายดี</option>
                            <option value="new">มาใหม่</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>ราคา (บาท)</label>
                        <input type="number" name="price" required placeholder="0.00">
                    </div>
                    <div class="form-group">
                        <label>จำนวนสต็อก</label>
                        <input type="number" name="stock" value="100" required>
                    </div>
                    <div class="form-group full-width">
                        <label>รูปภาพสินค้า (เลือกไฟล์จากเครื่อง)</label>
                        <input type="file" name="image" required style="border: 2px dashed #ff8fa3; background: #fff0f3; padding: 20px;">
                    </div>
                </div>
                <button type="submit" name="add_product" class="btn btn-primary" style="width: 100%; margin-top: 10px;">
                    <i class="fas fa-save"></i> บันทึกสินค้า
                </button>
            </form>
        </div>

        <div class="content-box">
            <div class="section-header">
                <div class="section-title"><i class="fas fa-list"></i> รายการสินค้าในร้าน</div>
            </div>
            <div style="overflow-x: auto;">
                <table>
                    <thead>
                        <tr>
                            <th width="80">รูปภาพ</th>
                            <th>ชื่อสินค้า</th>
                            <th>ราคา</th>
                            <th>สต็อก</th>
                            <th width="100">จัดการ</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $sql = "SELECT * FROM products ORDER BY id DESC";
                        $result = $conn->query($sql);
                        if ($result->num_rows > 0) {
                            while($row = $result->fetch_assoc()) {
                                ?>
                                <tr>
                                    <td><img src="<?php echo $row['image']; ?>" class="product-img"></td>
                                    <td style="font-weight: 500;"><?php echo $row['name']; ?></td>
                                    <td style="color: var(--accent); font-weight: bold;"><?php echo number_format($row['price']); ?></td>
                                    <td><span style="background: #eee; padding: 2px 8px; border-radius: 10px; font-size: 0.8rem;"><?php echo $row['stock']; ?></span></td>
                                    <td>
                                        <a href="#" onclick="confirmDelete(<?php echo $row['id']; ?>)" class="btn btn-del"><i class="fas fa-trash"></i> ลบ</a>
                                    </td>
                                </tr>
                                <?php
                            }
                        } else {
                            echo "<tr><td colspan='5' style='text-align:center; padding: 30px; color: #999;'>ยังไม่มีสินค้า</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    <script>
        <?php if(isset($_SESSION['msg'])): ?>
            Swal.fire({
                icon: 'success',
                title: 'สำเร็จ!',
                text: '<?php echo $_SESSION['msg']; ?>',
                confirmButtonColor: '#ff8fa3'
            });
            <?php unset($_SESSION['msg']); ?>
        <?php endif; ?>

        function confirmDelete(id) {
            Swal.fire({
                title: 'ยืนยันการลบ?',
                text: "คุณจะไม่สามารถกู้คืนข้อมูลนี้ได้!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#aaa',
                confirmButtonText: 'ลบเลย!',
                cancelButtonText: 'ยกเลิก'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = "admin.php?delete=" + id;
                }
            })
        }
    </script>

</body>
</html>