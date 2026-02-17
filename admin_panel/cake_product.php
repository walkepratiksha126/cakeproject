<?php
// ---------------- Database Connection ----------------
$host = "localhost";
$user = "root";
$pass = "0995";
$db   = "cakeshop";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// ---------------- Upload Directory ----------------
$upload_dir = "uploads1/";
if (!is_dir($upload_dir)) {
    mkdir($upload_dir, 0755, true); // create folder if it doesn't exist
}

// ---------------- Format Weight Function ----------------
function formatWeight($weight) {
    if ($weight >= 1) {
        return $weight . " kg";
    } else {
        return ($weight * 1000) . " gm";
    }
}

// ---------------- Add Product ----------------
if (isset($_POST['add_product'])) {
    $cake_type_id = $_POST['cake_type_id'];
    $price        = $_POST['price'];
    $weight       = $_POST['weight']."kg";
    $descr        = $_POST['descr'];

    // Handle Image Upload
    $image_name = "";
    if (isset($_FILES['cake_image']) && $_FILES['cake_image']['name'] != "") {
        $image_name = time() . "_" . basename($_FILES['cake_image']['name']);
        $target_path = $upload_dir . $image_name;
        if (!move_uploaded_file($_FILES['cake_image']['tmp_name'], $target_path)) {
            echo "<p style='color:red;'>Error uploading image!</p>";
            $image_name = ""; // reset if upload fails
        }
    }

    $stmt = $conn->prepare("INSERT INTO cake_product (cake_type_id, price, weight, descr, image_name) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("iddss", $cake_type_id, $price, $weight, $descr, $image_name);
    $stmt->execute();
    $stmt->close();
}

// ---------------- Update Product ----------------
if (isset($_POST['update_product'])) {
    $cake_id      = $_POST['cake_id'];
    $cake_type_id = $_POST['cake_type_id'];
    $price        = $_POST['price'];
    $weight       = $_POST['weight']."kg";
    $descr        = $_POST['descr'];

    // Handle Image Upload
    $image_name = $_POST['old_image'] ?? "";
    if (isset($_FILES['cake_image']) && $_FILES['cake_image']['name'] != "") {
        $image_name = time() . "_" . basename($_FILES['cake_image']['name']);
        $target_path = $upload_dir . $image_name;
        move_uploaded_file($_FILES['cake_image']['tmp_name'], $target_path);
    }

    $stmt = $conn->prepare("UPDATE cake_product SET cake_type_id=?, price=?, weight=?, descr=?, image_name=? WHERE cake_id=?");
    $stmt->bind_param("iddssi", $cake_type_id, $price, $weight, $descr, $image_name, $cake_id);
    $stmt->execute();
    $stmt->close();
}

// ---------------- Delete Product ----------------
if (isset($_GET['delete'])) {
    $cake_id = $_GET['delete'];
    
    // Delete image from server
    $res = $conn->query("SELECT image_name FROM cake_product WHERE cake_id=$cake_id");
    $row = $res->fetch_assoc();
    if ($row && $row['image_name'] != "" && file_exists($upload_dir . $row['image_name'])) {
        unlink($upload_dir . $row['image_name']);
    }

    $stmt = $conn->prepare("DELETE FROM cake_product WHERE cake_id=?");
    $stmt->bind_param("i", $cake_id);
    $stmt->execute();
    $stmt->close();
}

// ---------------- Edit Product ----------------
$editData = null;
if (isset($_GET['edit'])) {
    $cake_id = $_GET['edit'];
    $stmt = $conn->prepare("SELECT * FROM cake_product WHERE cake_id=?");
    $stmt->bind_param("i", $cake_id);
    $stmt->execute();
    $result_edit = $stmt->get_result();
    $editData = $result_edit->fetch_assoc();
    $stmt->close();
}

// ---------------- Fetch All Products ----------------
$result = $conn->query("SELECT * FROM cake_product ORDER BY cake_id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cake Shop Management</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; background: #fff0f6; }
        h2 { text-align: center; color: #d6336c; margin-bottom: 20px; }
        form { background: #fff; padding: 20px; border-radius: 10px; width: 400px; margin: auto; }
        label { display: block; margin-top: 10px; }
        input[type="text"], input[type="number"], input[type="file"] { width: 100%; padding: 8px; margin-top: 5px; }
        button { margin-top: 15px; padding: 10px; background: #e91e63; color: #fff; border: none; cursor: pointer; width: 100%; }
        table { width: 90%; margin: 30px auto; border-collapse: collapse; }
        th, td { border: 1px solid #ccc; padding: 10px; text-align: center; }
        th { background: #e91e63; color: #fff; }
        img { width: 100px; }
        a { text-decoration: none; padding: 5px 10px; border-radius: 5px; color: #fff; }
        .edit { background: #6c63ff; }
        .delete { background: #ff4757;}
    </style>
</head>
<body>

<h2><?php echo $editData ? "Edit Cake Product" : "Add Cake Product"; ?></h2>

<form method="POST" enctype="multipart/form-data">
    <input type="hidden" name="cake_id" value="<?php echo $editData['cake_id'] ?? ''; ?>">
    <input type="hidden" name="old_image" value="<?php echo $editData['image_name'] ?? ''; ?>">

    <label>Cake Type ID:</label>
    <input type="number" name="cake_type_id" value="<?php echo $editData['cake_type_id'] ?? ''; ?>" required>

    <label>Price:</label>
    <input type="number" step="0.01" name="price" value="<?php echo $editData['price'] ?? ''; ?>" required>

    <label>Weight:</label>
    <input type="varchar(50)" step="0.01" name="weight" value="<?php echo $editData['weight'] ?? ''; ?>" required>

    <label>Description:</label>
    <input type="text" name="descr" value="<?php echo $editData['descr'] ?? ''; ?>" required>

    <label>Image:</label>
    <input type="file" name="cake_image">

    <button type="submit" name="<?php echo $editData ? 'update_product' : 'add_product'; ?>">
        <?php echo $editData ? 'Update Product' : 'Add Product'; ?>
    </button>
</form>

<h2>Cake Product List</h2>
<table>
    <tr>
        <th>ID</th>
        <th>Type ID</th>
        <th>Price</th>
        <th>Weight</th>
        <th>Description</th>
        <th>Image</th>
        <th>Actions</th>
    </tr>
    <?php while($row = $result->fetch_assoc()) { ?>
    <tr>
        <td><?php echo $row['cake_id']; ?></td>
        <td><?php echo $row['cake_type_id']; ?></td>
        <td>₹<?php echo $row['price']; ?></td>
        <td><?php echo formatWeight($row['weight']); ?></td>
        <td><?php echo $row['descr']; ?></td>
        <td>
            <?php if($row['image_name']) { ?>
                <img src="<?php echo $upload_dir . $row['image_name']; ?>" alt="Cake Image">
            <?php } ?>
        </td>
        <td>
            <a class="edit" href="?edit=<?php echo $row['cake_id']; ?>">Edit</a><br><br>
            <a class="delete" href="?delete=<?php echo $row['cake_id']; ?>" onclick="return confirm('Are you sure?')">Delete</a>
        </td>
    </tr>
    <?php } ?>
</table>

</body>
</html>
