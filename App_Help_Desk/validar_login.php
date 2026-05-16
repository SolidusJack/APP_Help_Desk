<?php

    session_start();


    $perfis = array(1 => 'Administrativo', 2 => 'Usuário');

//Simulação base de dados de usuários do sistema
    $usuarios_app = array(
        array('id'=> 1,'email'=> 'adm@teste.com','senha'=> '123','perfil_id' => 1 ),
        array('id'=> 2,'email'=> 'user@teste.com','senha'=> '123','perfil_id' => 1 ),
        array('id'=> 3,'email'=> 'jack@teste.com','senha'=> '123','perfil_id' => 2 ),
        array('id'=> 4,'email'=> 'may@teste.com','senha'=> '123','perfil_id' => 2 )
    );

//Captura os dados enviados pelo formulário de login
    $email = $_POST['email'];
    $senha = $_POST['senha'];
    $usuario_autenticado = false;
    $usuario_id = null;
    $usuario_perfil_id = null;

//Percorre a lista de usuários para validar as credenciais
    foreach($usuarios_app as $user){
        if($email == $user['email'] && $senha == $user['senha']){
            $usuario_autenticado = true;
            $usuario_id = $user['id'];
            $usuario_perfil_id = $user['perfil_id'];
        }
    }

//Gerencia a sessão e redireciona o usuário com base no resultado da autenticação
    if($usuario_autenticado){
        $_SESSION['autenticado'] = 'SIM';
        $_SESSION['id'] = $usuario_id;
        $_SESSION['perfil_id'] = $usuario_perfil_id;
        header('location: home.php');
        exit;
    }else{
        $_SESSION['autenticado'] = 'NAO';
        header('location: index.php?login=erro');
        exit;
    }


