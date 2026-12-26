<?php

namespace App\Http\Requests;

class UpdateCarRequest extends StoreCarRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('update', $this->route('car')) ?? false;
    }
}