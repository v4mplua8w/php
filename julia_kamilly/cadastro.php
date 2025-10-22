<?php
    include "config.php";
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $nome = htmlspecialchars($_POST['nome']);
        $sobrenome = htmlspecialchars($_POST['sobrenome']);
        $telefone = htmlspecialchars($_POST['telefone']);
        $data_nascimento = $_POST['data_nascimento'];
        $email = htmlspecialchars($_POST['email']);
        $senha = htmlspecialchars($_POST['senha']);
        $sql = "INSERT INTO cadastro (nome, sobrenome, telefone, data_nascimento, email, senha)
                VALUES ('$nome', '$sobrenome', '$telefone', '$data_nascimento', '$email','$senha')";
        if (mysqli_query($conn, $sql)) {
            echo "Cadastro realizado com sucesso!";
            echo "<a href='login.html'>Login";
        } else {
            echo "Erro ao cadastrar: " . mysqli_error($conn);
        }
        mysqli_close($conn);
    }
?>
