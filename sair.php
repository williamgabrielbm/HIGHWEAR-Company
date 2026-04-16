<?php
//faz logout do sistema

//Destroi variaveis da sessão 
session_start();
session_unset();
session_destroy();

//redireciona para o login
header("location: site.php");

?>