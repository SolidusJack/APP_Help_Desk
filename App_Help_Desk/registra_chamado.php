<?php 
    session_start();
    require_once ('validador_acesso.php');

//Sanitiza os dados (evita que o '#' digitado pelo usuário quebre o arquivo)
    $titulo = str_replace('#', '-', $_POST['titulo']);
    $categoria = str_replace('#', '-', $_POST['categoria']);
    $descricao = str_replace('#', '-', $_POST['descricao']);

    $texto_chamado = array(
        'id' => $_SESSION['id'],
        'titulo' => $titulo,
        'categoria' => $categoria,
        'descricao' => $descricao
    );

//Transforma o array em string usando o '#' como separador e adiciona uma quebra de linha (PHP_EOL)
    $texto = implode('#', $texto_chamado).PHP_EOL;

//Abre Grava no arquivo e fecha
    $arquivo = fopen('arquivo.hd', 'a');
    fwrite($arquivo, $texto);
    fclose($arquivo);

    header('Location: abrir_chamado.php?1=sucesso');
    