<?php
include 'db.php';

$errors = [];
$success = "";

// Lấy dữ liệu POST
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
        $stmt = $conn->prepare("INSERT INTO item_sale (item_code, item_name, quantity, expried_date, note) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("ssdss", $item_code, $item_name, $quantity, $expried_date, $note);
        if ($stmt->execute()) {
            header("Location: " . $_SERVER['PHP_SELF'] . "?success=1");
            exit;
        } else {
            $errors[] = "Lỗi thêm item: " . $stmt->error;
        }
        $stmt->close();
    }
}

// Hiển thị thông báo nếu redirect
if (isset($_GET['success']) && $_GET['success'] == 1) {
    $success = "Thêm item thành công!";
}

// Lấy danh sách items
$result = $conn->query("SELECT * FROM item_sale ORDER BY id DESC");
$items = [];
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $items[] = $row;
    }
}

// Reset input
$item_code = "";
$item_name = "";
$quantity = "";
$expried_date = "";
$note = "";
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Item Sale</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
<h2>Quản lý Item Sale</h2>

<?php if (!empty($errors)) : ?>
<div class="error">
<?php foreach($errors as $err) echo $err."<br>"; ?>
</div>
<?php endif; ?>

<?php if($success): ?>
<div class="success"><?= $success ?></div>
<?php endif; ?>

<form method="POST" action="">
<input type="text" name="item_code" placeholder="Item Code" value="<?= htmlspecialchars($item_code) ?>">
<input type="text" name="item_name" placeholder="Item Name" value="<?= htmlspecialchars($item_name) ?>">
<input type="text" name="quantity" placeholder="Quantity" value="<?= htmlspecialchars($quantity) ?>">
<input type="date" name="expried_date" placeholder="Expried Date" value="<?= htmlspecialchars($expried_date) ?>">
<textarea name="note" placeholder="Note"><?= htmlspecialchars($note) ?></textarea>
<button type="submit">Add Item</button>
</form>

<table>
<tr>
<th>ID</th>
<th>Item Code</th>
<th>Item Name</th>
<th>Quantity</th>
<th>Expried Date</th>
<th>Note</th>
<th>Action</th>
</tr>
<?php foreach($items as $item): ?>
<tr>
<td><?= $item['id'] ?></td>
<td><?= htmlspecialchars($item['item_code']) ?></td>
<td><?= htmlspecialchars($item['item_name']) ?></td>
<td><?= htmlspecialchars($item['quantity']) ?></td>
<td><?= htmlspecialchars($item['expried_date']) ?></td>
<td><?= htmlspecialchars($item['note']) ?></td>
<td><a class="edit-btn" href="edit.php?id=<?= $item['id'] ?>">Edit</a></td>
</tr>
<?php endforeach; ?>
</table>
</div>
</body>
</html>
