<?php
// register.php
require 'db.php'; // Connect to database

// Function to sanitize input
function safe($v) {
    return htmlspecialchars(trim($v ?? ''), ENT_QUOTES, 'UTF-8');
}

// Collect all form fields safely
$first_name   = safe($_POST['first_name']);
$last_name    = safe($_POST['last_name']);
$dob          = safe($_POST['dob']);
$gender       = safe($_POST['gender']);
$email        = safe($_POST['email']);
$password     = password_hash($_POST['password'], PASSWORD_DEFAULT); // hash password
$phone        = safe($_POST['phone']);
$alt_phone    = safe($_POST['alt_phone']);
$address      = safe($_POST['address']);
$city         = safe($_POST['city']);
$state        = safe($_POST['state']);
$zip          = safe($_POST['zip']);
$country      = safe($_POST['country']);
$occupation   = safe($_POST['occupation']);
$company      = safe($_POST['company']);
$website      = safe($_POST['website']);
$bio          = safe($_POST['bio']);
$hobbies      = safe($_POST['hobbies']);
$skills       = safe($_POST['skills']);
$education    = safe($_POST['education']);
$grad_year    = safe($_POST['grad_year']);
$university   = safe($_POST['university']);
$linkedin     = safe($_POST['linkedin']);
$twitter      = safe($_POST['twitter']);

// Handle resume upload
$resume_path = '';
if(isset($_FILES['resume']) && $_FILES['resume']['error'] === 0){
    $target_dir = "uploads/";
    if(!is_dir($target_dir)) mkdir($target_dir, 0777, true);
    $file_name = time().'_'.basename($_FILES['resume']['name']); // prevent name clash
    $target_file = $target_dir . $file_name;
    $file_type = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
    
    // Check PDF only
    if($file_type !== "pdf"){
        die("❌ Only PDF files are allowed.");
    }
    
    // Max 2MB
    if($_FILES['resume']['size'] > 2*1024*1024){
        die("❌ File size must be less than 2MB.");
    }

    move_uploaded_file($_FILES['resume']['tmp_name'], $target_file);
    $resume_path = $target_file;
}

// Insert data into database
$stmt = $conn->prepare("
    INSERT INTO registrations 
    (first_name, last_name, dob, gender, email, password_hash, phone, alt_phone, address, city, state, zip, country, occupation, company, website, bio, hobbies, skills, education, grad_year, university, linkedin, twitter, resume_path) 
    VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)
");
$stmt->bind_param("sssssssssssssssssssssssss",
    $first_name, $last_name, $dob, $gender, $email, $password, $phone, $alt_phone, $address, $city, $state, $zip, $country,
    $occupation, $company, $website, $bio, $hobbies, $skills, $education, $grad_year, $university, $linkedin, $twitter, $resume_path
);

if($stmt->execute()){
    echo "✅ Registration successful! <a href='registrations.php'>View all registrations</a>";
} else {
    echo "❌ Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
