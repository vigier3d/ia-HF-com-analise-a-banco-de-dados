<?php 
include("db.php");
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Sistema Escolar</title>

<style>
body { font-family: Arial; margin: 0; background: #f4f4f4; }
nav { background: #2c3e50; padding: 15px; text-align: center; }
nav button { margin: 5px; padding: 10px 20px; border: none; background: #3498db; color: white; cursor: pointer; }
.container { padding: 20px; min-height: 80vh; }
.card { background: white; padding: 20px; margin: auto; max-width: 600px; border-radius: 8px; }
footer { background: #2c3e50; color: white; text-align: center; padding: 10px; }
</style>

<script>
function mostrarTela(tela) {
    document.getElementById('cadastro').style.display = 'none';
    document.getElementById('consulta').style.display = 'none';
    document.getElementById(tela).style.display = 'block';
}
</script>

</head>
<body>

<nav>
    <button onclick="mostrarTela('cadastro')">Cadastro</button>
    <button onclick="mostrarTela('consulta')">Consulta</button>
</nav>

<div class="container">

<!-- CADASTRO -->
<div id="cadastro" class="card">
<h2>Cadastrar Aluno</h2>

<form action="salvar.php" method="POST">
Nome: <input type="text" name="nome" required><br><br>

Nota 1: <input type="number" step="0.1" name="n1">
Faltas 1: <input type="number" name="f1"><br><br>

Nota 2: <input type="number" step="0.1" name="n2">
Faltas 2: <input type="number" name="f2"><br><br>

Nota 3: <input type="number" step="0.1" name="n3">
Faltas 3: <input type="number" name="f3"><br><br>

Nota 4: <input type="number" step="0.1" name="n4">
Faltas 4: <input type="number" name="f4"><br><br>

<button type="submit">Salvar</button>
</form>
</div>

<!-- CONSULTA -->
<div id="consulta" class="card" style="display:none;">
<h2>Consultar Aluno</h2>

<form method="GET">
<select name="id_aluno" required>
<option value="">Selecione</option>

<?php
$sql_lista = "SELECT id, nome FROM ia_alunos ORDER BY nome";
$res_lista = mysqli_query($conexao, $sql_lista);

while($aluno = mysqli_fetch_assoc($res_lista)){
    echo "<option value='{$aluno['id']}'>{$aluno['nome']}</option>";
}
?>
</select>

<button type="submit">Consultar</button>
</form>

<?php
if(isset($_GET['id_aluno']) && $_GET['id_aluno'] != ''){

    $id = intval($_GET['id_aluno']);
    $sql = "SELECT * FROM ia_alunos WHERE id = $id";
    $res = mysqli_query($conexao, $sql);

    if($row = mysqli_fetch_assoc($res)){

        $media = (
            $row['nota_b1'] + 
            $row['nota_b2'] + 
            $row['nota_b3'] + 
            $row['nota_b4']
        ) / 4;

        echo "<hr>";
        echo "<strong>Nome:</strong> ".$row['nome']."<br><br>";

        echo "<table border='1' cellpadding='8'>
        <tr><th>Bim</th><th>Nota</th><th>Faltas</th></tr>";

        for($i=1;$i<=4;$i++){
            echo "<tr>
                <td>$i</td>
                <td>".$row["nota_b$i"]."</td>
                <td>".$row["falta_b$i"]."</td>
            </tr>";
        }

        echo "</table><br>";
        echo "<strong>Média:</strong> ".number_format($media,2);

        // 🚀 CHAMA IA AUTOMATICAMENTE
        echo "
        <script>
        window.onload = function(){
            analisarIA(
                {$row['nota_b1']},
                {$row['nota_b2']},
                {$row['nota_b3']},
                {$row['nota_b4']},
                {$row['falta_b1']},
                {$row['falta_b2']},
                {$row['falta_b3']},
                {$row['falta_b4']},
                $media
            );
        }
        </script>";
    }
}
?>

<div id="resultadoIA" style="margin-top:15px; color:green;"></div>

</div>

</div>

<footer>
Status: <span id="status">Sistema pronto</span>
</footer>

<script>
function analisarIA(n1,n2,n3,n4,f1,f2,f3,f4,media){

    let formData = new FormData();

    formData.append("n1", n1);
    formData.append("n2", n2);
    formData.append("n3", n3);
    formData.append("n4", n4);

    formData.append("f1", f1);
    formData.append("f2", f2);
    formData.append("f3", f3);
    formData.append("f4", f4);

    formData.append("media", media);

    document.getElementById("status").innerText = "IA analisando...";
    document.getElementById("resultadoIA").innerHTML = "Analisando pelo COC...";

    fetch("ia.php", {
        method: "POST",
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        document.getElementById("resultadoIA").innerHTML = data.resultado;
        document.getElementById("status").innerText = "Concluído";
    })
    .catch(() => {
        document.getElementById("resultadoIA").innerHTML = "Erro na IA";
    });
}
</script>

</body>
</html>