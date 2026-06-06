<?php

namespace App\Modules\ArsipStatis\Requests;

class UpdateArsipStatisRequest extends StoreArsipStatisRequest
{
    public function authorize(): bool
    {
        $arsip = $this->route('arsip');

        return $arsip
            ? ($this->user()?->can('arsip-statis.update', $arsip) ?? false)
            : false;
    }
}
