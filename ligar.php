<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Contato</title>
</head>
<body>

<h2>Fale Conosco</h2>

<form action="salvar_contato.php" method="POST">
    Nome:<br>
    <input type="text" name="nome" required><br><br>

    Email:<br>
    <input type="email" name="email" required><br><br>

    Mensagem:<br>
    <textarea name="mensagem" required></textarea><br><br>

    <button type="submit">Enviar</but