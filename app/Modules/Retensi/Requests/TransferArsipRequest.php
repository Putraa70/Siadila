<?php

namespace App\Modules\Retensi\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TransferArsipRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('retensi.transfer');
    }

    public function rules(): array
    {
        return [
            'catatan' => ['nullable', 'string', 'max:2000'],
        ];
    }
}
