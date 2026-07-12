<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class RussianTitle implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        // Убираем пробелы и считаем только буквенные символы
        $letters = preg_replace('/[^a-zA-Zа-яА-ЯёЁ]/u', '', $value);
        $totalLetters = mb_strlen($letters);

        if ($totalLetters === 0) {
            $fail('Название должно содержать буквы.');
            return;
        }

        // Считаем русские буквы
        $russianLetters = preg_replace('/[^а-яА-ЯёЁ]/u', '', $letters);
        $russianCount = mb_strlen($russianLetters);

        $percentage = ($russianCount / $totalLetters) * 100;

        if ($percentage < 70) {
            $fail('Название должно состоять минимум на 70% из русских символов.');
        }
    }
}