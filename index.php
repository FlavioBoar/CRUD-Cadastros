<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

define('ROOT_PATH', __DIR__);
define('MODEL_PATH', ROOT_PATH . '/app/Model');
define('CONTROLLER_PATH', ROOT_PATH . '/app/Controller');
define('VIEW_PATH', ROOT_PATH . '/app/View');
define('UTILS_PATH', ROOT_PATH . '/utils');

require_once UTILS_PATH . '/utils_frontend.php';
require_once MODEL_PATH . '/conexao.php';
global $conn;

$pagina = $_GET['p'] ?? 'home';

if (!$conn && $pagina !== 'erro_conexao') {
    $pagina = 'erro_conexao';
}

switch ($pagina) {
    case 'login':
        require VIEW_PATH . '/login.php'; 
        break;

    case 'login_processar':
        require CONTROLLER_PATH . '/LoginController.php'; 
        break;
        
    case 'novo_login':
        require VIEW_PATH . '/novo_login.php'; 
        break;
        
    case 'novo_login_salvar':
        require CONTROLLER_PATH . '/NovoLoginController.php'; 
        break;

    case 'logout':
        require CONTROLLER_PATH . '/LogoutController.php'; 
        break;

    case 'cadastro':
        require UTILS_PATH . '/verifica_autenticacao.php';
        require VIEW_PATH . '/cadastro.php'; 
        break;
    
    case 'cadastro_salvar':
        require UTILS_PATH . '/verifica_autenticacao.php';
        require CONTROLLER_PATH . '/CadastroController.php'; 
        break;

    case 'pesquisa':
        require UTILS_PATH . '/verifica_autenticacao.php';
        require VIEW_PATH . '/pesquisa.php';
        break;
        
    case 'cadastro_edit':
        require UTILS_PATH . '/verifica_autenticacao.php';
        require VIEW_PATH . '/cadastro_edit.php';
        break;
        
    case 'edit_script':
        require UTILS_PATH . '/verifica_autenticacao.php';
        require CONTROLLER_PATH . '/EditController.php'; 
        break;
        
    case 'excluir_script':
        require UTILS_PATH . '/verifica_autenticacao.php';
        require CONTROLLER_PATH . '/ExcluirController.php'; 
        break;
        
    case 'historico':
        require UTILS_PATH . '/verifica_autenticacao.php';
        require VIEW_PATH . '/historico.php';
        break;
        
    case 'home':
        require UTILS_PATH . '/verifica_autenticacao.php'; 
        require VIEW_PATH . '/home.php'; 
        break;
        
    case 'erro_conexao':
        echo "<h1>Erro Crítico de Conexão</h1><p>Não foi possível conectar ao banco de dados. Por favor, verifique o arquivo conexao.php.</p>";
        break;

    default:
        header("HTTP/1.0 404 Not Found");
        echo "<h1>404</h1><p>Página não encontrada.</p>";
        break;
}
?>