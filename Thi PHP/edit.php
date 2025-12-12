<?php
include 'db.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$errors = [];
$success = "";

// Lấy dữ liệu item
$stmt = $conn->prepare("SELECT * FROM item_sale WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$item = $result->fetch_assoc();
$stmt->close();

if (!$item) {
    die("Item không tồn tại!");
}

// Xử lý POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $item_code = trim($_POST['item_code']);
    $item_name = trim($_POST['item_name']);
    $quantity = trim($_POST['quantity']);
    $expried_date = trim($_POST['expried_date']);
    $note = trim($_POST['note']);

    // Validation
    if (empty($item_code)) {
        $errors[] = "Item code is required";
    } elseif (!preg_match('/^[a-zA-Z0-9]+$/', $item_code)) {
        $errors[] = "Item code không chứa ký tự đặc biệt";
    }

    if (empty($item_name)) {
        $errors[] = "Item name is required";
    } elseif (!preg_match('/^[a-zA-Z0-9\s]+$/', $item_name)) {
        $errors[] = "Item name không chứa ký tự đặc biệt";
    }

    if ($quantity !== "" && !is_numeric($quantity)) {
        $errors[] = "Quantity phải là số";
    }

    if (empty($errors)) {
        $stmt = $conn->prepare("UPDATE item_sale SET item_code=?, item_name=?, quantity=?, expried_date=?, note=? WHERE id=?");
        $stmt->bind_param("ssdssi", $item_code, $item_name, $quantity, $expried_date, $note, $id);
        if ($stmt->execute()) {
            header("Location: edit.php?id=$id&success=1");
            exit;
        } else {
            $errors[] = "Lỗi cập nhật: " . $stmt->error;
        }
        $stmt->close();
    }
}

// Hiển thị thông báo nếu redirect
if (isset($_GET['success']) && $_GET['success'] == 1) {
    $success = "Cập nhật item thành công!";
}

?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Edit Item</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
<h2>Edit Item</h2>

<?php if (!empty($errors)) : ?>
<div class="error">
<?php foreach($errors as $err) echo $err."<br>"; ?>
</div>
<?php endif; ?>

<?php if($success): ?>
<div class="success"><?= $success ?></div>
<?php endif; ?>

<form method="POST" action="">
<input type="text" name="item_code" placeholder="Item Code" value="<?= htmlspecialchars($item['item_code']) ?>">
<input type="text" name="item_name" placeholder="Item Name" value="<?= htmlspecialchars($item['item_name']) ?>">
<input type="text" name="quantity" placeholder="Quantity" value="<?= htmlspecialchars($item['quantity']) ?>">
<input type="date" name="expried_date" placeholder="Expried Date" value="<?= htmlspecialchars($item['expried_date']) ?>">
<textarea name="note" placeholder="Note"><?= htmlspecialchars($item['note']) ?></textarea>
<button type="submit">Update Item</button>
</form>

<a class="back-btn" href="index.php">Back to List</a>
</div>
</body>
</html>
