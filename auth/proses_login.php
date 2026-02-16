<?php
session_start();
require_once "../config/koneksi.php";

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password']; // Jangan escape password sebelum verifikasi
    
    // Query untuk cek user
    $query = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");
    
    if(mysqli_num_rows($query) > 0){
        $user = mysqli_fetch_assoc($query);
        
        // Cek password - support both hashed and plain text
        $password_valid = false;
        
        // Cek apakah password di-hash
        if(password_verify($password, $user['password'])){
            $password_valid = true;
        } 
        // Atau cek plain text (untuk backward compatibility)
        elseif($password == $user['password']){
            $password_valid = true;
        }
        
        if($password_valid){
            $_SESSION['login'] = true;
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['nama'] = $user['nama'];
            
            header("Location: ../dashboard.php");
            exit;
        }
    }
    
    header("Location: ../index.php?error=1");
    exit;
}
?>