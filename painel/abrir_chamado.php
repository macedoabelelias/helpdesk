<?php
require_once "../conexao.php";
session_start();

if(!isset($_SESSION['usuario_id'])){
    header("Location: ../login.php");
    exit;
}
?>

<h2>Abrir Novo Chamado</h2>

<form action="salvar_chamado.php" method="POST">

    <label>Título</label><br>
    <input type="text" name="titulo" required><br><br>

    <label>Categoria</label><br>
    <select name="categoria">
        <option>Suporte</option>
        <option>Financeiro</option>
        <option>Técnico</option>
    </select><br><br>

    <label>Prioridade</label><br>
    <select name="prioridade">
        <option value="baixa">Baixa</option>
        <option value="media">Média</option>
        <option value="alta">Alta</option>
    </select><br><br>

    <label>Descrição</label><br>
    <textarea name="mensagem" rows="6" required></textarea><br><br>

    <button type="submit">Abrir Chamado</button>
</form>
