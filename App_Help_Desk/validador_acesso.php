<?php
  //validar acesso
  session_start();

  if(!isset($_SESSION['autenticado']) || $_SESSION['autenticado'] == 'NAO'){
    header('Location: index.php?login=erro2');
  }else {
    $_SESSION['autenticado'];
  }
  
?>