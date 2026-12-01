<?php
header("Content-Type: text/plain; charset=UTF-8");

$nome = isset($_POST["nome"]) ? trim($_POST["nome"]) : "";
$matricula = isset($_POST["matricula"]) ? trim($_POST["matricula"]) : "";
$email = isset($_POST["email"]) ? trim($_POST["email"]) : "";
$curso = isset($_POST["curso"]) ? trim($_POST["curso"]) : "";
$periodo = isset($_POST["periodo"]) ? trim($_POST["periodo"]) : "";

$erros = [];

if (strlen($nome) < 3) {
    $erros[] = "O nome deve ter no mínimo 3 caracteres.";
}

if (strlen($matricula) < 5) {
    $erros[] = "A matrícula deve ter no mínimo 5 caracteres.";
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $erros[] = "Informe um e-mail válido.";
}

if ($curso === "") {
    $erros[] = "O curso é obrigatório.";
}

if (!ctype_digit($periodo) || (int)$periodo < 1 || (int)$periodo > 10) {
    $erros[] = "O período deve ser um valor entre 1 e 10.";
}

$arquivo = __DIR__ . "/alunos.txt";

// Desafio opcional (c): impedir matrícula duplicada
if (empty($erros) && file_exists($arquivo)) {
    $linhas = file($arquivo, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($linhas as $linha) {
        $campos = explode("|", $linha);
        if (isset($campos[0]) && $campos[0] === $matricula) {
            $erros[] = "Já existe um aluno cadastrado com a matrícula informada.";
            break;
        }
    }
}

if (!empty($erros)) {
    echo "Erro: " . implode(" ", $erros);
    exit;
}

$linha = $matricula . "|" . $nome . "|" . $email . "|" . $curso . "|" . $periodo . PHP_EOL;

if (file_put_contents($arquivo, $linha, FILE_APPEND | LOCK_EX) === false) {
    echo "Erro: não foi possível gravar o aluno no arquivo.";
    exit;
}

echo "Sucesso: aluno cadastrado com sucesso!";
