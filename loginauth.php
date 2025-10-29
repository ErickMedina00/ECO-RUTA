<?php
session_start();
if(isset($_POST['btnLogin'])){
    
    $txtemail    = $_POST['email'];
    $txtpassword = MD5($_POST['password']);
    
    include("modelo/conexion.php");
    
    $sql = "SELECT * FROM users WHERE email='".$txtemail."' AND password='".$txtpassword."'"; 
    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0){
        $user = $result->fetch_assoc();
        
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['role_id'] = $user['id_rol'];
        
        if ($user['id_rol'] == 1) {
            $_SESSION['user_type'] = 'admin';
            header("location: admin.php");
        } else {
            $_SESSION['user_type'] = 'usuario';
            header("location: usuario.php");
        }
        exit();
    } else {
        header("location: loginform.php?error=1");
        exit();
    }
}
?>