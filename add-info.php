// salvar.php
function gerarNumeroRA() {
    $min = 4442000;
    $max = 4442999;
    return rand($min, $max);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Defina o caminho do arquivo de template
    $caminhoDoTemplate = 'template.html';

    // Leia o conteúdo do template
    $templateContent = file_get_contents($caminhoDoTemplate);

    // Obtenha os dados do POST
    $ra = $_POST['ra'] ?? gerarNumeroRA();
    $nome = $_POST['nome'] ?? '';
    $sexo = $_POST['sexo'] ?? '';
    $data = $_POST['data'] ?? '';
    $pai = $_POST['pai'] ?? '';
    $mae = $_POST['mae'] ?? '';
    $single = $_POST['single'] ?? '';
    // ... outros campos

    // Substitua os marcadores no template pelos dados reais
    $conteudoHtml = str_replace(['{{RA}}', '{{NOME}}', '{{SEXO}}', '{{DATA}}', '{{PAI}}', '{{MAE}}', {{SINGLE}}], [$ra, $nome, $sexo, $data, $pai, $mae, $single], $templateContent);

    // Defina o caminho e o nome do novo arquivo
    $novoArquivo = 'new_create' . time() . '.html';

    // Salve o novo arquivo
    file_put_contents($novoArquivo, $conteudoHtml);

    echo 'Informações salvas com sucesso no arquivo: ' . $novoArquivo;
}
