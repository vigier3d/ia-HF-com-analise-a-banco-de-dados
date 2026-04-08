<?php
include("db.php");

// ATIVAR ERROS (IMPORTANTE PRA DEBUG)
ini_set('display_errors', 1);
error_reporting(E_ALL);

// RECEBER DADOS
$nome = $_POST['nome'] ?? '';

$n1 = $_POST['n1'] ?? 0;
$f1 = $_POST['f1'] ?? 0;
$n2 = $_POST['n2'] ?? 0;
$f2 = $_POST['f2'] ?? 0;
$n3 = $_POST['n3'] ?? 0;
$f3 = $_POST['f3'] ?? 0;
$n4 = $_POST['n4'] ?? 0;
$f4 = $_POST['f4'] ?? 0;

// GARANTIR QUE SÃO NÚMEROS
$n1 = floatval($n1);
$n2 = floatval($n2);
$n3 = floatval($n3);
$n4 = floatval($n4);

$f1 = intval($f1);
$f2 = intval($f2);
$f3 = intval($f3);
$f4 = intval($f4);

// SQL CORRIGIDO
$sql = "INSERT INTO ia_alunos 
( `nome`, `nota_b1`, `falta_b1`, `nota_b2`, `falta_b2`, `nota_b3`, `falta_b3`, `nota_b4`, `falta_b4`)
VALUES
('$nome',$n1,$f1,$n2,$f2,$n3,$f3,$n4,$f4)";

// EXECUTAR
if(mysqli_query($conexao, $sql)){
    header("Location: index.php");
    exit;
}else{
    echo "Erro ao salvar: " . mysqli_error($conexao);
}
?>