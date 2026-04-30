<?php
declare(strict_types=1);

namespace App\Core;

final class Redirect
{
    /**
     * @param array<string, string|int|float|bool|null> $params
     */
    public static function to(string $route, array $params = []): never
    {
        $query = http_build_query(array_merge(['route' => $route], $params));

        header('Location: index.php?' . $query);
        exit;
    }
}
