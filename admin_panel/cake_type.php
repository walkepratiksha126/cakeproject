<?php
// ================= Database Connection =================
$conn = new mysqli("localhost", "root", "0995", "cakeshop");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// ================= Handle Insert / Update / Delete =================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $cake_type_id   = $_POST['cake_type_id'] ?? '';
    $cake_type_name = $_POST['cake_type_name'] ?? '';
    $upload_dir     = "uploads/";
    $image_name     = null;

    // ---------- Handle File Upload ----------
    if (!empty($_FILES['cake_image']['name'])) {
        if (!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);
        $filename     = time() . "_" . basename($_FILES["cake_image"]["name"]);
        $target_file  = $upload_dir . $filename;
        if (move_uploaded_file($_FILES["cake_image"]["tmp_name"], $target_file)) {
            $image_name = $filename;
        }
    }

    // ---------- Delete ----------
    if (isset($_POST['delete']) && !empty($cake_type_id)) {
        $stmt = $conn->prepare("DELETE FROM cake_type WHERE cake_type_id=?");
        $stmt->bind_param("i", $cake_type_id);
        echo $stmt->execute() ? "deleted" : "error: " . $stmt->error;
        exit;
    }

    // ---------- Update ----------
    elseif (isset($_POST['update'])) {
        if ($image_name) {
            $stmt = $conn->prepare("UPDATE cake_type SET cake_type_name=?, image_name=? WHERE cake_type_id=?");
            $stmt->bind_param("ssi", $cake_type_name, $image_name, $cake_type_id);
        } else {
            $stmt = $conn->prepare("UPDATE cake_type SET cake_type_name=? WHERE cake_type_id=?");
            $stmt->bind_param("si", $cake_type_name, $cake_type_id);
        }
        echo $stmt->execute() ? "updated" : "error: " . $stmt->error;
        exit;
    }

    // ---------- Insert ----------
    else {
        if (!empty($cake_type_id) && !empty($cake_type_name)) {
            $stmt = $conn->prepare("INSERT INTO cake_type (cake_type_id, cake_type_name, image_name) VALUES (?, ?, ?)");
            $stmt->bind_param("iss", $cake_type_id, $cake_type_name, $image_name);
            echo $stmt->execute() ? "success" : "error: " . $stmt->error;
        } else {
            echo "missing";
        }
        exit;
    }
}   // ✅ POST block बंद

// ================= Fetch Cake Types =================
if (isset($_GET['fetch'])) {
    $result = $conn->query("SELECT * FROM cake_type ORDER BY cake_type_id");
    if ($result->num_rows > 0) {
        echo "<table>";
        echo "<tr>
                <th>ID</th>
                <th>Cake Type Name</th>
                <th>Image</th>
                <th>Actions</th>
              </tr>";
        $i = 0;
        while ($row = $result->fetch_assoc()) {
            $id      = htmlspecialchars($row['cake_type_id']);
            $name    = htmlspecialchars($row['cake_type_name']);
            $imgPath = !empty($row['image_name']) ? "uploads/" . $row['image_name'] : "";
            $image   = !empty($imgPath) ? "<img src='$imgPath' width='80' height='80' style='border-radius:8px;'/>" : "No Image";
            $rowClass = ($i % 2 === 0) ? "even" : "odd";
            echo "<tr class='$rowClass'>
                    <td>$id</td>
                    <td>$name</td>
                    <td>$image</td>
                    <td>
                        <button class='edit-btn' onclick='editCakeType($id, " . json_encode($name) . ", " . json_encode($imgPath) . ")'>✏ Edit</button>
                        <button class='delete-btn' onclick='deleteCakeType($id)'>🗑 Delete</button>
                    </td>
                  </tr>";
            $i++;
        }
        echo "</table>";
    } else {
        echo "<p>No cake types found.</p>";
    }
    exit;
}   // ✅ fetch block बंद
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Manage Cake Types</title>
<style>
body { font-family: "Segoe UI", sans-serif; background: linear-gradient(135deg,#ffe6f0,#e6faff); margin:0; padding:40px; }
.form-box, .list-box { border-radius:15px; padding:25px; box-shadow:0 8px 20px rgba(0,0,0,0.15); max-width:700px; margin:20px auto; }
.form-box { background: linear-gradient(135deg,#fddde6,#fcb1d1); }
.list-box { background: linear-gradient(135deg,#d4fc79,#96e6a1); max-width:900px; }
h2 { text-align:center; margin-bottom:15px; }
input { width:100%; padding:12px; margin:10px 0; border-radius:8px; border:1px solid #bbb; }
input:focus { border-color:#d63384; box-shadow:0 0 5px rgba(214,51,132,0.5); outline:none; }
button { padding:10px 18px; border:none; border-radius:8px; cursor:pointer; margin:5px; font-weight:bold; }
.form-box button { background:#d63384; color:white; }
.form-box button:hover { background:#a61e56; }
.edit-btn { background:#3498db; color:white; }
.edit-btn:hover { background:#2176b5; }
.delete-btn { background:#e74c3c; color:white; }
.delete-btn:hover { background:#c0392b; }
table { border-collapse:collapse; width:100%; margin-top:15px; background:white; border-radius:10px; overflow:hidden; }
th, td { padding:12px; border:1px solid #ddd; text-align:center; }
th { background: linear-gradient(135deg,#6a11cb,#2575fc); color:white; }
tr.even { background:#f9f9f9; }
tr.odd { background:#eef7ff; }
tr:hover { background:#ffe6f0; }
#preview { max-width:150px; margin-top:10px; display:none; border-radius:8px; }
</style>
</head>
<body>

<div class="form-box">
  <h2><span id="formTitle">Add</span> Cake Type</h2>
  <form id="cakeForm" enctype="multipart/form-data">
    <input type="number" name="cake_type_id" id="cake_type_id" placeholder="Cake Type ID" required>
    <input type="text" name="cake_type_name" id="cake_type_name" placeholder="Cake Type Name" required>
    <input type="file" name="cake_image" id="cake_image" accept="image/*" onchange="previewImage(event)">
    <img id="preview" src="">
    <button type="button" onclick="submitCakeType()">Submit</button>
    <button type="button" onclick="resetForm()">Reset</button>
  </form>
  <div id="msg"></div>
</div>

<div class="list-box">
  <h2>All Cake Types</h2>
  <div id="cakeTypesList">Loading...</div>
</div>



<script>
let isEditing = false;

function previewImage(event){
    const preview = document.getElementById('preview');
    preview.src = URL.createObjectURL(event.target.files[0]);
    preview.style.display = 'block';
}

function submitCakeType(){
    const form = document.getElementById("cakeForm");
    const formData = new FormData(form);
    if(isEditing) formData.append("update","1");
    
    fetch("cake_type.php",{method:"POST", body: formData})
    .then(res=>res.text())
    .then(text=>{
        const msg = document.getElementById("msg");
        if(text.includes("success") || text.includes("updated")){
            msg.innerHTML = isEditing ? "✅ Updated" : "✅ Added";
            msg.style.color="green";
            resetForm();
            fetchCakeTypes();
        }else{
            msg.innerHTML="❌ Error: "+text;
            msg.style.color="red";
        }
    });
}

function deleteCakeType(id){
    if(confirm("Are you sure to delete?")){
        const formData = new FormData();
        formData.append("delete","1");
        formData.append("cake_type_id",id);
        fetch("cake_type.php",{method:"POST", body: formData})
        .then(res=>res.text())
        .then(text=>{
            console.log("Delete Response:", text);
            if(text.includes("deleted")){ 
                fetchCakeTypes(); 
                alert("Deleted successfully"); 
            } else {
                alert("Delete failed: " + text);
            }
        });
    }
}

function editCakeType(id,name,image){
    document.getElementById("cake_type_id").value=id;
    document.getElementById("cake_type_name").value=name;
    document.getElementById("cake_type_id").readOnly=true;
    document.getElementById("formTitle").innerText="Update";
    isEditing=true;
    if(image){
        const preview = document.getElementById('preview');
        preview.src=image;
        preview.style.display='block';
    }
}

function resetForm(){
    isEditing=false;
    document.getElementById("cakeForm").reset();
    document.getElementById("cake_type_id").readOnly=false;
    document.getElementById("formTitle").innerText="Add";
    document.getElementById("msg").innerText="";
    document.getElementById("preview").style.display='none';
}

function fetchCakeTypes(){
    fetch("cake_type.php?fetch=1")
    .then(res=>res.text())
    .then(html=>{ document.getElementById("cakeTypesList").innerHTML=html; });
}

window.onload=fetchCakeTypes;
</script>
</body>
</html>
