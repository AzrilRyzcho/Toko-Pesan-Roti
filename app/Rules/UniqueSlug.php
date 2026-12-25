<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

// Slug dibuat dari nama, jadi "Donat Gula" dan "donat-gula" tetap bentrok walau namanya beda
class UniqueSlug implements ValidationRule
{
    public function __construct(private string $table, private ?int $ignoreId = null)
    {
    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $slug = Str::slug((string) $value);

        if ($slug === '') {
            $fail('Nama harus mengandung huruf atau angka.');
        } elseif (DB::table($this->table)->where('slug', $slug)->where('id', '!=', $this->ignoreId ?? 0)->exists()) {
            $fail('Nama ini sudah dipakai. Gunakan nama lain.');
        }
    }
}
