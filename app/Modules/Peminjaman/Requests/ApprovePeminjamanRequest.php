<?php

namespace App\Modules\Peminjaman\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ApprovePeminjamanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('peminjaman.approve');
    }

    public function rules(): array
    {
        return [
            'catatan' => ['nullable', 'string', 'max:2000'],
        ];
    }
}
