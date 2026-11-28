<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $matriculaAlterar = $_POST["matricula"];
    $novoNome = $_POST["nome"];
    $novoCpf = $_POST["cpf"];
    $novoEndereco = $_POST["endereco"];
    $msg = "";

    if (file_exists("professores.txt")) {
        $linhas = file("professores.txt", FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        $novasLinhas = [];
        $encontrado = false;

        foreach ($linhas as $indice => $linha) {
            if ($indice === 0) {
                $novasLinhas[] = $linha;
                continue;
            }

            $dados = explode(";", $linha);
            // Assume que o arquivo segue a ordem: matricula;nome;cpf;endereco
            if ($dados[0] == $matriculaAlterar) {
                $encontrado = true;
                $novasLinhas[] = $matriculaAlterar . ";" . $novoNome . ";" . $novoCpf . ";" . $novoEndereco;
            } else {
                $novasLinhas[] = $linha;
            }
        }

        if ($encontrado) {
            $arqProf = fopen("professores.txt", "w") or die("erro ao abrir arquivo");
            foreach ($novasLinhas as $l) {
                fwrite($arqProf, $l . "\n");
            }
            fclose($arqProf);
            $msg = "Professor alterado com sucesso!";
        } else {
            $msg = "Professor não encontrado.";
        }
    } else {
        $msg = "Arquivo de professores não existe.";
    }
}
?>
