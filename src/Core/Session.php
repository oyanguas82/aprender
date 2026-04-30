<?php
declare(strict_types=1);

namespace App\Core;

final class Session
{
    public function put(string $key, mixed $value): void
    {
        $_SESSION[$key] = $value;
    }

    public function get(string $key, mixed $default = null): mixed
    {
        return $_SESSION[$key] ?? $default;
    }

    public function forget(string $key): void
    {
        unset($_SESSION[$key]);
    }

    public function flash(string $type, string $message): void
    {
        $_SESSION['flash'][] = [
            'type' => $type,
            'message' => $message,
        ];
    }

    /**
     * @return list<array{type: string, message: string}>
     */
    public function consumeFlash(): array
    {
        $messages = $_SESSION['flash'] ?? [];
        unset($_SESSION['flash']);

        return is_array($messages) ? $messages : [];
    }

    public function learnerDocument(): ?string
    {
        $document = $this->get('learner_document');

        return is_string($document) && $document !== '' ? $document : null;
    }

    public function isInstructor(): bool
    {
        return $this->get('instructor_logged') === true;
    }
}
