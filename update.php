<?php
// update.php
require 'db.php';
function safe($v){ return htmlspecialchars($v ?? '', ENT_QUOTES, 'UTF-8'); }

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
    if ($id <= 0) { header('Location: registrations.php'); exit; }
    $stmt = $pdo->prepare("SELECT * FROM registrations WHERE id = ?");
    $stmt->execute([$id]);
    $row = $stmt->fetch();
    if (!$row) { die("Record not found."); }
    // show form
    ?>
    <!doctype html>
    <html lang="en">
    <head><meta charset="utf-8"><title>Edit Registration</title><link rel="stylesheet" href="style.css"></head>
    <body>
    <div class="container">
      <h1>Edit Registration #<?php echo safe($id); ?></h1>
      <form action="update.php" method="post" enctype="multipart/form-data">
        <input type="hidden" name="id" value="<?php echo safe($id); ?>">
        <div class="row"><label>First Name<input type="text" name="first_name" required value="<?php echo safe($row['first_name']); ?>"></label>
        <label>Last Name<input type="text" name="last_name" required value="<?php echo safe($row['last_name']); ?>"></label></div>

        <div class="row"><label>Date of Birth<input type="date" name="dob" value="<?php echo safe($row['dob']); ?>"></label>
        <label>Gender <select name="gender"><option><?php echo safe($row['gender']); ?></option><option>Female</option><option>Male</option><option>Other</option></select></label></div>

        <div class="row"><label>Email<input type="email" name="email" required value="<?php echo safe($row['email']); ?>"></label>
        <label>Phone<input type="text" name="phone" value="<?php echo safe($row['phone']); ?>"></label></div>

        <label>Address<textarea name="address" rows="2"><?php echo safe($row['address']); ?></textarea></label>

        <div class="row"><label>City<input type="text" name="city" value="<?php echo safe($row['city']); ?>"></label>
        <label>State<input type="text" name="state" value="<?php echo safe($row['state']); ?>"></label></div>

        <div class="row"><label>Country<input type="text" name="country" value="<?php echo safe($row['country']); ?>"></label>
        <label>Occupation<input type="text" name="occupation" value="<?php echo safe($row['occupation']); ?>"></label></div>

        <div class="row"><label>University<input type="text" name="university" value="<?php echo safe($row['university']); ?>"></label>
        <label>Education<input type="text" name="education" value="<?php echo safe($row['education']); ?>"></label></div>

        <div class="row"><label>Resume (leave blank to keep current)
          <input type="file" name="resume" accept="application/pdf">
        </label>
        <label>Current Resume: <?php if ($row['resume_path']){ echo '<a href="'.safe($row['resume_path']).'" target="_blank">View</a>'; } ?></label></div>

        <div class="actions"><button type="submit">Update</button><a class="button" href="registrations.php">Back</a></div>
      </form>
    </div>
    </body></html>
    <?php
    exit;
}

// POST - perform update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);
    if ($id <= 0) die("Invalid ID.");

    // fetch existing
    $stmt = $pdo->prepare("SELECT resume_path FROM registrations WHERE id = ?");
    $stmt->execute([$id]);
    $current = $stmt->fetch();
    if (!$current) die("Record not found.");

    // collect fields (some)
    $first_name = trim($_POST['first_name'] ?? '');
    $last_name = trim($_POST['last_name'] ?? '');
    $dob = $_POST['dob'] ?? null;
    $gender = $_POST['gender'] ?? '';
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $city = trim($_POST['city'] ?? '');
    $state = trim($_POST['state'] ?? '');
    $country = trim($_POST['country'] ?? '');
    $occupation = trim($_POST['occupation'] ?? '');
    $university = trim($_POST['university'] ?? '');
    $education = trim($_POST['education'] ?? '');

    $resume_path = $current['resume_path'];

    // Optionally handle new resume upload
    if (isset($_FILES['resume']) && $_FILES['resume']['error'] === UPLOAD_ERR_OK) {
        $file = $_FILES['resume'];
        if ($file['size'] > 2 * 1024 * 1024) die('New resume must be <=2MB.');
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);
        if ($mime !== 'application/pdf') die('Resume must be PDF.');

        $uploadDir = __DIR__ . '/uploads/';
        if (!is_dir($uploadDir)) mkdir($uploadDir,0755,true);
        $newFileName = preg_replace('/[^A-Za-z0-9_\-]/','_',strtolower($first_name.'_'.$last_name)).'_'.time().'.pdf';
        $destination = $uploadDir.$newFileName;
        if (!move_uploaded_file($file['tmp_name'],$destination)) die('Failed to save new resume.');
        // delete old file if exists
        if ($resume_path && file_exists(__DIR__.'/'.$resume_path)) {
            @unlink(__DIR__.'/'.$resume_path);
        }
        $resume_path = 'uploads/'.$newFileName;
    }

    $sql = "UPDATE registrations SET
      first_name=:first_name,last_name=:last_name,dob=:dob,gender=:gender,email=:email,phone=:phone,address=:address,city=:city,state=:state,country=:country,occupation=:occupation,university=:university,education=:education,resume_path=:resume_path
      WHERE id=:id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
      ':first_name'=>$first_name,':last_name'=>$last_name,':dob'=>$dob,':gender'=>$gender,':email'=>$email,':phone'=>$phone,':address'=>$address,':city'=>$city,':state'=>$state,':country'=>$country,':occupation'=>$occupation,':university'=>$university,':education'=>$education,':resume_path'=>$resume_path,':id'=>$id
    ]);

    header('Location: registrations.php');
    exit;
}
