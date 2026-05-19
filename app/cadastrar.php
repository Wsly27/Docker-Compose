<?php
$host = 'db';
$user = 'usuario';
$pass = 'senha123';
$dbname = 'cadastro_db';

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Erro de conexão: " . $conn->connect_error);
}

$nome = $_POST['nome'];
$sobrenome = $_POST['sobrenome'];
$endereco = $_POST['endereco'];

$sql = "INSERT INTO pessoas (nome, sobrenome, endereco) VALUES ('$nome', '$sobrenome', '$endereco')";

if ($conn->query($sql) === TRUE) {
    header("Location: index.php?sucesso=1");
} else {
    echo "Erro ao cadastrar: " . $conn->error;
}

$conn->close();
?>

