<?php
session_start();
include("modelo/conexion.php");

if(isset($_POST['btnRegisterAdmin'])){
    
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $role = $_POST['role'];
    
    // Validaciones
    if(empty($name) || empty($email) || empty($password) || empty($confirm_password)) {
        header("location: admin_registro.php?error=empty_fields");
        exit();
    }
    
    if($password !== $confirm_password) {
        header("location: admin_registro.php?error=password_mismatch");
        exit();
    }
    
    if(strlen($password) < 6) {
        header("location: admin_registro.php?error=password_short");
        exit();
    }
    
    // Verificar si el email ya existe
    $check_email = "SELECT id FROM users WHERE email = ?";
    $stmt = $conn->prepare($check_email);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if($result->num_rows > 0) {
        header("location: admin_registro.php?error=email_exists");
        exit();
    }
    
    // Insertar nuevo usuario
    $hashed_password = MD5($password);
    
    $sql = "INSERT INTO users (name, email, password, id_rol) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssi", $name, $email, $hashed_password, $role);
    
    if($stmt->execute()) {
        header("location: admin_registro.php?success=1");
    } else {
        header("location: admin_registro.php?error=db_error");
    }
    
    $stmt->close();
    $conn->close();
    exit();
}
?>