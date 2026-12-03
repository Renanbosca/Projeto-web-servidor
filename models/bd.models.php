<?php

class BD {

    // quando existe DATABASE_URL (site publicado), usa o mesmo banco PostgreSQL da API
    public static function usaBancoDaApi() {
        return !empty(getenv('DATABASE_URL'));
    }

    public static function conectar() {
        try {
            if (self::usaBancoDaApi()) {
                $url = parse_url(getenv('DATABASE_URL_UNPOOLED') ?: getenv('DATABASE_URL'));
                parse_str($url['query'] ?? '', $opcoes);
                $dsn = 'pgsql:host=' . $url['host'] . ';port=' . ($url['port'] ?? 5432)
                     . ';dbname=' . ltrim($url['path'], '/') . ';sslmode=' . ($opcoes['sslmode'] ?? 'prefer');
                $bd = new PDO($dsn, urldecode($url['user']), urldecode($url['pass']));
                $bd->exec("SET TIME ZONE 'America/Sao_Paulo'");
            } else {
                $bd = new PDO('mysql:host=localhost;dbname=bibliotecaphp;charset=utf8mb4', 'root', '');
            }

            $bd->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            
            return $bd;
            
        } catch (PDOException $e) {
            
            throw new Exception("Erro na conexão à base de dados: " . $e->getMessage());
        }
    }
}