<?php

header('Content-Type: application/json');

require_once '../config/database.php';

$data = json_decode(
    file_get_contents("php://input"),
    true
);

$email = $data['email'];
$password = $data['password'];

$stmt = $conn->prepare("
SELECT *
FROM utilizador
WHERE email = ?
");

$stmt->bind_param("s",$email);

$stmt->execute();

$result = $stmt->get_result();

$user = $result->fetch_assoc();

if(
    $user &&
    password_verify(
        $password,
        $user['password']
    )
){
    unset($user['password']);

    echo json_encode([
        "success" => true,
        "user" => $user
    ]);
}
else{
    echo json_encode([
        "success" => false,
        "message" => "Credenciais inválidas"
    ]);
}