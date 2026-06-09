<?php
require_once 'db.php';

function verificarLogin($email, $senha) {
    global $conexao;
    $sql = "SELECT id, nome, email, senha, tipo FROM usuarios WHERE email = ?";
    $stmt = $conexao->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 1) {
        $usuario = $result->fetch_assoc();
        if ($usuario['senha'] === $senha) {
            unset($usuario['senha']);
            return $usuario;
        }
    }
    return false;
}


function adicionarFofoca($titulo, $categoria, $descricao, $autor) {
    global $conexao;
    $sql = "INSERT INTO fofocas (titulo, categoria, descricao, autor) VALUES (?, ?, ?, ?)";
    $stmt = $conexao->prepare($sql);
    $stmt->bind_param("ssss", $titulo, $categoria, $descricao, $autor);
    return $stmt->execute();
}


function listarFofocas() {
    global $conexao;
    $sql = "SELECT * FROM fofocas ORDER BY id DESC";
    $result = $conexao->query($sql);
    if ($result) {
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    return [];
}


function excluirFofoca($id) {
    global $conexao;
    $sql = "DELETE FROM fofocas WHERE id = ?";
    $stmt = $conexao->prepare($sql);
    $stmt->bind_param("i", $id);
    return $stmt->execute();
}


function validarFormularioFofoca($dados) {
    $erros = [];
    if (empty($dados['titulo'])) $erros[] = 'Título é obrigatório.';
    if (empty($dados['categoria'])) $erros[] = 'Categoria é obrigatória.';
    if (empty($dados['descricao'])) $erros[] = 'Descrição é obrigatória.';
    return $erros;
}
?>