<?php

namespace PhoneValidator;

class PhoneValidator
{
    protected string $phone;
    protected array $errors = [];

    public function __construct(string $phone)
    {
        $this->phone = trim($phone);
        $this->validate();
    }

    protected function validate(): void
    {
        // Разрешаем только цифры, +, -, и пробелы
        if (!preg_match('/^[0-9+\-\s]+$/', $this->phone)) {
            $this->errors[] = 'Телефон может содержать только цифры, "+", "-", и пробелы.';
        }

        // Минимальная длина — 10 символов
        if (strlen(preg_replace('/\D/', '', $this->phone)) < 10) {
            $this->errors[] = 'Телефон должен содержать не менее 10 цифр.';
        }
    }

    public function fails(): bool
    {
        return !empty($this->errors);
    }

    public function errors(): array
    {
        return $this->errors;
    }
}
