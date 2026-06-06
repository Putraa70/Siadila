<?php

namespace App\Modules\ArsipVital\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreRecoveryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('arsipvital.recover') || $this->user()->can('arsipvital.request');
    }

    public function rules(): array
    {
        return ['alasan' => ['required', 'string', 'max:2000']];
    }
}
