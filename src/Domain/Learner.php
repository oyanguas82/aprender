<?php
declare(strict_types=1);

namespace App\Domain;

final readonly class Learner
{
    /**
     * @param array<string, string> $extraData
     */
    public function __construct(
        private string $document,
        private string $firstName,
        private string $lastName,
        private string $status,
        private string $birthDate,
        private string $phone,
        private string $email,
        private string $address,
        private string $eps,
        private string $populationType,
        private string $vulnerabilityType,
        private string $disability,
        private array $extraData = []
    ) {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            (string) ($data['document'] ?? ''),
            (string) ($data['first_name'] ?? ''),
            (string) ($data['last_name'] ?? ''),
            (string) ($data['status'] ?? ''),
            (string) ($data['birth_date'] ?? ''),
            (string) ($data['phone'] ?? ''),
            (string) ($data['email'] ?? ''),
            (string) ($data['address'] ?? ''),
            (string) ($data['eps'] ?? ''),
            (string) ($data['population_type'] ?? ''),
            (string) ($data['vulnerability_type'] ?? ''),
            (string) ($data['disability'] ?? ''),
            is_array($data['extra_data'] ?? null) ? $data['extra_data'] : []
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'document' => $this->document,
            'first_name' => $this->firstName,
            'last_name' => $this->lastName,
            'status' => $this->status,
            'birth_date' => $this->birthDate,
            'phone' => $this->phone,
            'email' => $this->email,
            'address' => $this->address,
            'eps' => $this->eps,
            'population_type' => $this->populationType,
            'vulnerability_type' => $this->vulnerabilityType,
            'disability' => $this->disability,
            'extra_data' => $this->extraData,
        ];
    }

    public function document(): string
    {
        return $this->document;
    }

    public function firstName(): string
    {
        return $this->firstName;
    }

    public function lastName(): string
    {
        return $this->lastName;
    }

    public function fullName(): string
    {
        return trim($this->firstName . ' ' . $this->lastName);
    }

    public function status(): string
    {
        return $this->status;
    }

    public function birthDate(): string
    {
        return $this->birthDate;
    }

    public function phone(): string
    {
        return $this->phone;
    }

    public function email(): string
    {
        return $this->email;
    }

    public function address(): string
    {
        return $this->address;
    }

    public function eps(): string
    {
        return $this->eps;
    }

    public function populationType(): string
    {
        return $this->populationType;
    }

    public function vulnerabilityType(): string
    {
        return $this->vulnerabilityType;
    }

    public function disability(): string
    {
        return $this->disability;
    }
}
