<?php 

//Tratar erro
    if(isset($_GET['login']) && $_GET['login'] == 'erro') { ?>
        <div class="text-danger">
            Usuário ou senha inválido(s).
        </div> 
        <?php 
    } 
?>

<?php 

    if(isset($_GET['login']) && $_GET['login'] == 'erro2') { ?>
        <div class="text-danger">
            Faça login para acessar essa página.
        </div> 
        <?php 
    } 
?>

<?php 

    if(isset($_GET['1']) && $_GET['1'] == 'sucesso') { ?>
        <div class="alert alert-success">
            Chamado realizado com sucesso!
        </div>
        <?php 
    } 
?>


