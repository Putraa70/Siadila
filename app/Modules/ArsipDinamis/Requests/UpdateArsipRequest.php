<?php

namespace App\Modules\ArsipDinamis\Requests;

class UpdateArsipRequest extends StoreArsipRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('arsip.update');
    }
}
