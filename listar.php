<?php
header("Content-Type: text/html; charset=UTF-8");

$arquivo = __DIR__ . "/alunos.txt";

if (!file_exists($arquivo) || filesize($arquivo) === 0) {
    echo '<p class="vazio">Nenhum aluno cadastrado até o momento.</p>';
    exit;
}

$linhas = file($arquivo, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

if ($linhas === false || count($linhas) === 0) {
    echo '<p class="vazio">Nenhum aluno cadastrado até o momento.</p>';
    exit;
}

echo "<table>";
echo "<thead>";
echo "<tr>";
echo "<th>Matrícula</th>";
echo "<th>Nome</th>";
echo "<th>E-mail</th>";
echo "<th>Curso</th>";
echo "<th>Período</th>";
echo "</tr>";
echo "</thead>";
echo "<tbody>";

foreach ($linhas as $linha) {
    $campos = explode("|", $linha);

    if (count($campos) < 5) {
        continue;
    }

    $matricula = htmlspecialchars($campos[0], ENT_QUOTES, "UTF-8");
    $nome = htmlspecialchars($campos[1], ENT_QUOTES, "UTF-8");
    $email = htmlspecialchars($campos[2], ENT_QUOTES, "UTF-8");
    $curso = htmlspecialchars($campos[3], ENT_QUOTES, "UTF-8");
    $periodo = htmlspecialchars($campos[4], ENT_QUOTES, "UTF-8");

    echo "<tr>";
    echo "<td>{$matricula}</td>";
    echo "<td>{$nome}</td>";
    echo "<td>{$email}</td>";
    echo "<td>{$curso}</td>";
    echo "<td>{$periodo}</td>";
    echo "</tr>";
}

echo "</tbody>";
echo "</table>";
