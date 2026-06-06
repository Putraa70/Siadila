<?php

namespace App\Modules\Pemusnahan\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ApprovePemusnahanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('pemusnahan.approve');
    }

    public function rules(): array
    {
        return [
            'nomor_berita_acara' => ['nullable', 'string', 'max:255'],
        ];
    }
}
