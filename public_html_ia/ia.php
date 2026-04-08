<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

header("Content-Type: application/json");

// 🔒 GARANTE POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(["resultado" => "Requisição inválida"]);
    exit;
}

// 📥 RECEBE DADOS
$n1 = $_POST['n1'] ?? 0;
$n2 = $_POST['n2'] ?? 0;
$n3 = $_POST['n3'] ?? 0;
$n4 = $_POST['n4'] ?? 0;

$f1 = $_POST['f1'] ?? 0;
$f2 = $_POST['f2'] ?? 0;
$f3 = $_POST['f3'] ?? 0;
$f4 = $_POST['f4'] ?? 0;

$media = $_POST['media'] ?? 0;

// 📊 TOTAL DE FALTAS
$totalFaltas = $f1 + $f2 + $f3 + $f4;

// 🔐 SUA API KEY (OBRIGATÓRIO)
$apiKey = "hf_fjOqbfyLzSwqvSxBHIEKdzp";

// 🌐 ENDPOINT CORRETO
$url = "https://router.huggingface.co/v1/chat/completions";

// 🧠 PROMPT INTELIGENTE
$prompt = "
Você é um conselho de classe escolar (COC).

Analise o aluno com base em:
- Notas
- Frequência
- Evolução

Notas:
1º bim: $n1
2º bim: $n2
3º bim: $n3
4º bim: $n4

Faltas:
1º bim: $f1
2º bim: $f2
3º bim: $f3
4º bim: $f4

Total de faltas: $totalFaltas
Média final: $media

Regras:
- Média ideal: 7
- Muitas faltas prejudicam
- O COC pode aprovar por esforço/evolução

Responda EXATAMENTE assim:

STATUS: APROVADO ou REPROVADO

JUSTIFICATIVA:
Texto curto explicando a decisão.
";

// 📦 PAYLOAD
$payload = [
    "model" => "google/gemma-4-31B-it",
    "messages" => [
        [
            "role" => "user",
            "content" => $prompt
        ]
    ],
    "max_tokens" => 200,
    "temperature" => 0.7
];

// 🚀 CURL
$ch = curl_init($url);

curl_setopt_array($ch, [
    CURLOPT_POST => true,
    CURLOPT_POSTFIELDS => json_encode($payload),
    CURLOPT_HTTPHEADER => [
        "Authorization: Bearer $apiKey",
        "Content-Type: application/json"
    ],
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_TIMEOUT => 60
]);

$response = curl_exec($ch);

// ❌ ERRO CURL
if ($response === false) {
    echo json_encode([
        "resultado" => "Erro CURL: " . curl_error($ch)
    ]);
    curl_close($ch);
    exit;
}

curl_close($ch);

// 📦 DECODIFICA
$data = json_decode($response, true);

// ❌ ERRO IA
if (isset($data['error'])) {
    echo json_encode([
        "resultado" => "Erro IA: " . $data['error']
    ]);
    exit;
}

// 🧠 RESULTADO
$texto = $data['choices'][0]['message']['content'] ?? "IA não respondeu";

// 🖥️ FORMATA
$texto = nl2br($texto);

// 📤 RETORNO
echo json_encode([
    "resultado" => "<strong>Resultado do Conselho de Classe:</strong><br><br>" . $texto
]);

exit;
?>