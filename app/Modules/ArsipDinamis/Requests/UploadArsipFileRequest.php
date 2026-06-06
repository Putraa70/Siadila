<?php

namespace App\Modules\ArsipDinamis\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UploadArsipFileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('arsip.update');
    }

    public function rules(): array
    {
        return [
            'file' => ['required', 'file', 'mimes:pdf,doc,docx,xls,xlsx,pptx,jpg,jpeg,png', 'max:51200'],
            'change_note' => ['nullable', 'string', 'max:255'],
            'is_primary' => ['nullable', 'boolean'],
        ];
    }
}
