<?php

declare(strict_types=1);

namespace Core\Config;

use Dotenv\Dotenv;
use RuntimeException;

/**
 * Carrega variáveis de ambiente via phpdotenv e fornece leitura tipada e validada.
 */
final class Environment
{
    private function __construct()
    {
    }

    /**
     * Carrega o arquivo .env a partir do diretório raiz informado.
     */
    public static function load(string $basePath): self
    {
        if (!is_dir($basePath)) {
            throw new RuntimeException(sprintf('Diretório base de configuração inválido: "%s".', $basePath));
        }

        Dotenv::createImmutable($basePath)->safeLoad();

        return new self();
    }

    /**
     * Obtém uma variável obrigatória como string não vazia.
     */
    public function requireString(string $key): string
    {
        $value = $this->readRaw($key);

        if ($value === null || trim($value) === '') {
            throw new RuntimeException(sprintf('Variável de ambiente obrigatória ausente ou vazia: "%s".', $key));
        }

        return $value;
    }

    /**
     * Obtém uma variável opcional como string, aplicando valor padrão quando ausente.
     */
    public function getString(string $key, string $default = ''): string
    {
        $value = $this->readRaw($key);

        return $value !== null ? $value : $default;
    }

    /**
     * Obtém uma variável convertida explicitamente para inteiro.
     */
    public function getInt(string $key, ?int $default = null): int
    {
        $value = $this->readRaw($key);

        if ($value === null || trim($value) === '') {
            if ($default !== null) {
                return $default;
            }

            throw new RuntimeException(sprintf('Variável de ambiente inteira obrigatória ausente: "%s".', $key));
        }

        $filtered = filter_var($value, FILTER_VALIDATE_INT);

        if ($filtered === false) {
            throw new RuntimeException(sprintf('Variável de ambiente "%s" deve ser um número inteiro válido.', $key));
        }

        return $filtered;
    }

    /**
     * Obtém uma variável convertida explicitamente para booleano.
     */
    public function getBool(string $key, ?bool $default = null): bool
    {
        $value = $this->readRaw($key);

        if ($value === null || trim($value) === '') {
            if ($default !== null) {
                return $default;
            }

            throw new RuntimeException(sprintf('Variável de ambiente booleana obrigatória ausente: "%s".', $key));
        }

        $normalized = strtolower(trim($value));

        return match ($normalized) {
            '1', 'true', 'yes', 'on' => true,
            '0', 'false', 'no', 'off' => false,
            default => throw new RuntimeException(
                sprintf('Variável de ambiente "%s" possui valor booleano inválido.', $key)
            ),
        };
    }

    /**
     * Obtém uma variável como lista de strings separadas por delimitador.
     *
     * @param list<string> $default
     * @return list<string>
     */
    public function getList(string $key, array $default = [], string $separator = ','): array
    {
        $value = $this->readRaw($key);

        if ($value === null || trim($value) === '') {
            return $default;
        }

        $items = array_map('trim', explode($separator, $value));

        return array_values(array_filter($items, static fn (string $item): bool => $item !== ''));
    }

    private function readRaw(string $key): ?string
    {
        if (array_key_exists($key, $_ENV)) {
            return (string) $_ENV[$key];
        }

        if (array_key_exists($key, $_SERVER)) {
            return (string) $_SERVER[$key];
        }

        return null;
    }
}
