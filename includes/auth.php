<?php
/**
 * Utilitários de Autenticação e Sessão
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Verifica se o usuário está logado no Painel Administrativo
 */
function isLoggedIn() {
    return isset($_SESSION['user_id']) && $_SESSION['is_admin'] === true;
}

/**
 * Restringe acesso de páginas administrativas apenas para usuários logados
 */
function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: /intranet/admin/login.php');
        exit;
    }
}

/**
 * Efetua login do usuário validando as credenciais no banco de dados
 * @param PDO $pdo
 * @param string $login
 * @param string $password
 * @return bool|string Retorna true em caso de sucesso, ou uma mensagem de erro em string
 */
function login($pdo, $login, $password) {
    try {
        $stmt = $pdo->prepare("SELECT * FROM `TB_USUARIO` WHERE `LOGIN` = ? AND `SITUACAO` = 1");
        $stmt->execute([$login]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['SENHA'])) {
            $_SESSION['user_id'] = $user['ID_USUARIO'];
            $_SESSION['user_login'] = $user['LOGIN'];
            $_SESSION['user_name'] = $user['NOME'];
            $_SESSION['user_email'] = $user['EMAIL'];
            $_SESSION['is_admin'] = true;
            return true;
        }
        
        return "Usuário ou senha inválidos, ou conta desativada.";
    } catch (PDOException $e) {
        return "Erro de banco de dados: " . $e->getMessage();
    }
}

/**
 * Efetua logout destruindo a sessão
 */
function logout() {
    $_SESSION = [];
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params["path"], $params["domain"],
            $params["secure"], $params["httponly"]
        );
    }
    session_destroy();
}
