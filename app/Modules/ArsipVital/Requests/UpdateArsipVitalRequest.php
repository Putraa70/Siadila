<?php

namespace App\Modules\ArsipVital\Requests;

class UpdateArsipVitalRequest extends StoreArsipVitalRequest
{
    public function authorize(): bool
    {
        $arsip = $this->route('arsip');

        return $arsip
            ? ($this->user()?->can('arsip-vital.update', $arsip) ?? false)
            : false;
    }
}
