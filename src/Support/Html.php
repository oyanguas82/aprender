<?php
declare(strict_types=1);

namespace App\Support;

final class Html
{
    public static function escape(string|int|float|null $value): string
    {
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    }

    /**
     * @param array<string, string|int|float|bool|null> $params
     */
    public static function route(string $route, array $params = []): string
    {
        $query = http_build_query(array_merge(['route' => $route], $params));

        return 'index.php?' . $query;
    }
}
