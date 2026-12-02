<?php

declare(strict_types=1);

namespace Core\Config;

use RuntimeException;

/**
 * Repositório centralizado e tipado de configurações da aplicação.
 */
final class Config
{
    /**
     * @param array<string, array<string, mixed>> $items
     */
    private function __construct(private readonly array $items)
    {
    }

    /**
     * Constrói e valida a configuração inicial a partir do ambiente carregado.
     */
    public static function fromEnvironment(Environment $env): self
    {
        return new self([
            'app' => [
                'name' => $env->requireString('APP_NAME'),
                'env' => $env->requireString('APP_ENV'),
                'debug' => $env->getBool('APP_DEBUG', false),
                'url' => $env->getString('APP_URL', 'http://localhost:8000'),
                'timezone' => $env->getString('APP_TIMEZONE', 'UTC'),
            ],
            'database' => [
                'connection' => $env->getString('DB_CONNECTION', 'mysql'),
                'host' => $env->getString('DB_HOST', '127.0.0.1'),
                'port' => $env->getInt('DB_PORT', 3306),
                'database' => $env->getString('DB_DATABASE', ''),
                'username' => $env->getString('DB_USERNAME', ''),
                'password' => $env->getString('DB_PASSWORD', ''),
            ],
        ]);
    }

    public function getString(string $section, string $key): string
    {
        $value = $this->getRaw($section, $key);

        if (!is_string($value)) {
            throw new RuntimeException(sprintf('Configuração "%s.%s" não é uma string válida.', $section, $key));
        }

        return $value;
    }

    public function getInt(string $section, string $key): int
    {
        $value = $this->getRaw($section, $key);

        if (!is_int($value)) {
            throw new RuntimeException(sprintf('Configuração "%s.%s" não é um inteiro válido.', $section, $key));
        }

        return $value;
    }

    public function getBool(string $section, string $key): bool
    {
        $value = $this->getRaw($section, $key);

        if (!is_bool($value)) {
            throw new RuntimeException(sprintf('Configuração "%s.%s" não é um booleano válido.', $section, $key));
        }

        return $value;
    }

    public function isDebug(): bool
    {
        return $this->getBool('app', 'debug');
    }

    public function isProduction(): bool
    {
        return strtolower($this->getString('app', 'env')) === 'production';
    }

    private function getRaw(string $section, string $key): string|int|bool
    {
        if (!array_key_exists($section, $this->items) || !array_key_exists($key, $this->items[$section])) {
            throw new RuntimeException(sprintf('Configuração não encontrada: "%s.%s".', $section, $key));
        }

        $value = $this->items[$section][$key];

        if (!is_string($value) && !is_int($value) && !is_bool($value)) {
            throw new RuntimeException(sprintf('Tipo inválido para configuração "%s.%s".', $section, $key));
        }

        return $value;
    }
}
