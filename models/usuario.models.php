<?php

class Usuario {

    private $id;
    private $nome;
    private $email;
    private $senha;

    public function getId() { return $this->id; }
    public function getNome() { return $this->nome; }
    public function getEmail() { return $this->email; }
    public function getSenha() { return $this->senha; }

    public static function buscarUsuarioPorEmail(string $email) {
        $bd = BD::conectar();
        $consulta = BD::usaBancoDaApi()
            ? "SELECT id, name AS nome, email, password AS senha FROM users WHERE email = :email"
            : "SELECT * FROM usuario WHERE email = :email";
        $sql = $bd->prepare($consulta);
        $sql->bindParam(':email', $email);
        $sql->execute();
        

        $sql->setFetchMode(PDO::FETCH_CLASS, 'Usuario');
        $usuario = $sql->fetch();
        
        return $usuario ? $usuario : null;
    }

    public static function cadastrarUsuario(string $nome, string $email, string $senha) {
        if (self::buscarUsuarioPorEmail($email) !== null) {
            throw new Exception('Já existe uma conta com este e-mail.');
        }
        $bd = BD::conectar();
        $comando = "INSERT INTO usuario (nome, email, senha) VALUES (:nome, :email, :senha)";
        if (BD::usaBancoDaApi()) {
            // tabela de usuários da API: a senha é salva com hash
            $comando = "INSERT INTO users (name, email, password, created_at, updated_at) VALUES (:nome, :email, :senha, NOW(), NOW())";
            $senha = password_hash($senha, PASSWORD_BCRYPT, ['cost' => 12]);
        }
        $sql = $bd->prepare($comando);
        $sql->bindParam(':nome', $nome);
        $sql->bindParam(':email', $email);
        $sql->bindParam(':senha', $senha);
        $sql->execute();
    }

    public static function autenticarUsuario(string $email, string $senha) {
        $usuario = self::buscarUsuarioPorEmail($email);
        
        if ($usuario === null) {
            return null;
        }

        $senhaCorreta = BD::usaBancoDaApi()
            ? password_verify($senha, $usuario->getSenha())
            : $senha === $usuario->getSenha();

        if ($senhaCorreta) {
            return $usuario;
        }
        return null;
    }
}