<?php
declare(strict_types=1);

namespace App\Core;

use RuntimeException;

final readonly class View
{
    public function __construct(
        private string $basePath,
        private ?Session $session = null
    )
    {
    }

    /**
     * @param array<string, mixed> $data
     */
    public function render(string $template, array $data = []): string
    {
        $content = $this->renderFile($template, $data);

        return $this->renderFile('layout', [
            'content' => $content,
            'pageTitle' => $data['pageTitle'] ?? 'Aprender logica de programacion con PHP',
            'flashMessages' => $this->session?->consumeFlash() ?? [],
        ]);
    }

    /**
     * @param array<string, mixed> $data
     */
    public function partial(string $template, array $data = []): string
    {
        return $this->renderFile($template, $data);
    }

    /**
     * @param array<string, mixed> $data
     */
    private function renderFile(string $template, array $data): string
    {
        $file = $this->resolvePath($template);

        extract($data, EXTR_SKIP);

        ob_start();
        require $file;

        return (string) ob_get_clean();
    }

    private function resolvePath(string $template): string
    {
        $cleanTemplate = str_replace(['/', '\\'], DIRECTORY_SEPARATOR, $template);
        $file = $this->basePath . DIRECTORY_SEPARATOR . $cleanTemplate . '.php';

        if (! is_file($file)) {
            throw new RuntimeException("View {$template} was not found.");
        }

        return $file;
    }
}
