<?php

namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
class StorePhotoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }
    public function rules(): array
    {
        return [
            'photos' => 'required|array|max:10', // максимум 10 фото
            'photos.*' => 'image|mimes:jpeg,png,jpg,gif',
        ];
    }
}
