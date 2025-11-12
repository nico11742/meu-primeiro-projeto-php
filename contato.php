<?php
include 'header.php';

// Se o formulário for enviado
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = htmlspecialchars($_POST['nome'] ?? '');
    $email = htmlspecialchars($_POST['email'] ?? '');
    $mensagem = htmlspecialchars($_POST['mensagem'] ?? '');

    // Aqui você poderia enviar por e-mail ou salvar em banco de dados
    echo "<p style='color: green; text-align: center;'>Obrigado, $nome! Sua mensagem foi enviada com sucesso.</p>";
}
?>

<div class="content">
    <h2>Fale Conosco</h2>
    <p>Preencha o formulário abaixo e entraremos em contato o mais breve possível.</p>

    <form method="POST" action="" style="max-width: 500px; margin: 20px auto; display: flex; flex-direction: column; gap: 10px;">
        <label for="nome">Nome:</label>
        <input type="text" id="nome" name="nome" required style="padding: 8px;">

        <label for="email">E-mail:</label>
        <input type="email" id="email" name="email" required style="padding: 8px;">

        <label for="mensagem">Mensagem:</label>
        <textarea id="mensagem" name="mensagem" rows="5" required style="padding: 8px;"></textarea>

        <button type="submit" style="background-color: #007bff; color: white; padding: 10px; border: none; cursor: pointer;">Enviar</button>
    </form>
</div>

<?php
include 'footer.php';
?>
