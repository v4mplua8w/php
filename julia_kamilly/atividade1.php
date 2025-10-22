<?php
include 'config.php';
if($_SERVER["REQUEST_METHOD"] == "POST") {
   if(isset($_POST['nome']) && isset($_POST['sobrenome']) && isset($_POST['telefone']) && isset($_POST['data_nascimento']) && isset($_POST['email']) && isset($_POST['senha'])) {
       $nome = htmlspecialchars($_POST['nome']);
       $sobrenome = htmlspecialchars($_POST['sobrenome']);
       $telefone = htmlspecialchars($_POST['telefone']);
       $data_nascimento = htmlspecialchars($_POST['data_nascimento']);
       $email = htmlspecialchars($_POST['email']);
       $senha = htmlspecialchars($_POST['senha']);

       if(empty($nome) || empty($sobrenome) || empty($data_nascimento) || empty($email)){
           echo "Todos os campos são obrigatórios!";
       }else{
        $sql = "INSERT INTO cadastro (nome, sobrenome, data_nascimento, email, telefone, senha) 
       VALUES ('$nome', '$sobrenome', '$telefone', '$data_nascimento', '$email', '$senha')";
       if (mysqli_query($conn, $sql)) {
           echo "Cadastro realizado com sucesso!";
           echo "<a href = 'atividade.html'>Login";
       } else {
        echo "Erro ao cadastrar: " . mysqli_error($conn);
       }
       mysqli_close($conn);
       }
   }else{
       echo "Por favor, preencha todos os campos do formulário.";
   }
}
?>