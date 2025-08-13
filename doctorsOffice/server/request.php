<?php 
session_start();
include('../commom/db.php');
 
// patient system
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['register_btn'])) {
   $username = $_POST['username'];
   $useremail = $_POST['useremail'];
   $userpassword = $_POST['userpassword'];
   $useremobile = $_POST['useremobile'];
    

   $query = "INSERT INTO patients (name, email, password, mobile) VALUES ('$username', '$useremail', '$userpassword', '$useremobile')";
   $result = mysqli_query($conn, $query);

   if ($result) {
      echo "Registration Successfull";
      $_SESSION['success_msg'] = "Registration Successfull";
      header("Location: ../?login=true");
   } else {
      $_SESSION['error_msg'] = "Registration Failed";
      header("Location: ../?register=true");
   }

} else if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['login_btn'])) {
    $useremail = $_POST['useremail'];
    $userpassword = $_POST['userpassword'];

    $query = "SELECT * FROM patients WHERE email = '$useremail'";
    $result = mysqli_query($conn, $query);

    if ( mysqli_num_rows($result) > 0) {
      $row = mysqli_fetch_assoc($result);
      if ($row['password'] !== $userpassword) {
         $_SESSION['error_msg'] = "Password Does Not Match";
         header("Location: ../?login=true");
      }else{
         $_SESSION['success_msg'] = "Login Successfull";
         $_SESSION['isPatientLogin'] = true;
         $_SESSION['patient_name'] = $row['name'];
         $_SESSION['patient_email'] = $row['email'];
         $_SESSION['patient_mobile'] = $row['mobile'];
         $_SESSION['patient_id'] = $row['id'];
         header("Location: ../?home=true");
      }
    }else{
      $_SESSION['error_msg'] = "Patient Does Not Exist";
      header("Location: ../?login=true");
    }

    
 }


//  admin system
else if ( $_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['admin_login_btn'])) {
   $adminemail = $_POST['adminemail'];
   $adminpassword = $_POST['adminpassword'];

   $query = "SELECT * FROM admin WHERE email = '$adminemail'";
   $result = mysqli_query($conn, $query);

    if ( mysqli_num_rows($result) > 0) {
      $row = mysqli_fetch_assoc($result);
      if ($row['password'] !== $adminpassword) {
         $_SESSION['error_msg'] = "Admin Password Does Not Match";
         header("Location: ../?adminLogin=true");
      }else{
         $_SESSION['success_msg'] = "Admin Login Successfull";
         $_SESSION['isAdminLogin'] = true;
         $_SESSION['admin_name'] = $row['name'];
         $_SESSION['admin_email'] = $row['email'];
         $_SESSION['admin_id'] = $row['id'];
         header("Location: ../?home=true");
      }
    }else{
      $_SESSION['error_msg'] = "Admin Does Not Exist";
      header("Location: ../?adminLogin=true");
    }
}else if ( $_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['create_doctor_btn'])) {

   $name = $_POST['name'];
   $email = $_POST['email'];
   $password = $_POST['password'];
   $specialist = $_POST['specialist'];
   $address = $_POST['address'];
   $profile = $_FILES['profile'];

   if (empty($name) || empty($email) || empty($password) || empty($specialist) || empty($address) || empty($profile)) {
      $_SESSION['error_msg'] = "Please Fill All Fields";
      header("Location: ../?create-doctor=true");
   }else{
      $upload_dir = 'uploads/';

      $file_name = uniqid()."_".$profile['name'];
      $file_size = $profile['size'];
      $file_tmp = $profile['tmp_name'];
      $file_type = $profile['type'];
      $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
      // store the file in local server

      $file_path = $upload_dir . $file_name;
      move_uploaded_file($file_tmp, $file_path);

      $query = "INSERT INTO doctors (name, email, password, specialist, profile, address) VALUES ('$name', '$email', '$password', '$specialist', '$file_path', '$address')";
      $result = mysqli_query($conn, $query);
      
      if ($result) {
          $_SESSION['success_msg'] = "Doctor Created Successfully";
         header("Location: ../?all-doctors=true");
      }else{
         $_SESSION['error_msg'] = "Failed to Create Doctor";   
         header("Location: ../?create-doctor=true");
         exit();
      }

   }
   

} else if ( $_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['book_appintment_btn'])) {
   $time = $_POST['time'];
   $date = $_POST['date'];
   $did = $_POST['doctorid'];
   $pid = $_SESSION['patient_id'];

   if (empty($pid)){
      $_SESSION['error_msg'] = "Admin Can't Book Appointment";
      header("Location: ../?doctorid=$did");
   }
   if (empty($time) || empty($date) || empty($did)) {
      $_SESSION['error_msg'] = "Please Fill All Fields";
      header("Location: ../?doctorid=$did");
   }
   else{
      $query = 'INSERT INTO appointments (did, pid, date, time) VALUES ("'.$did.'", "'.$pid.'", "'.$date.'", "'.$time.'")';
      $result = mysqli_query($conn, $query);
      if ($result) {
         $_SESSION['success_msg'] = "Appointment Booked Successfully";
         header("Location: ../?doctorid=$did");
      }else{
         $_SESSION['error_msg'] = "Failed to Book Appointment";
         header("Location: ../?doctorid=$did");
      }
   }
} elseif ( $_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['search_btn'])) {
   $doctor_name = $_POST['doctor_name'];
   $query = "SELECT * FROM doctors WHERE name LIKE '%$doctor_name%'";
   $result = mysqli_query($conn, $query);
   if ($result) {
      $did = mysqli_fetch_assoc($result)['id'];
      header("Location: ../?doctorid=$did");
   }else{
      $_SESSION['error_msg'] = "Failed to Search Doctor";
      header("Location: ../?home=true");
   }
}

   



?>