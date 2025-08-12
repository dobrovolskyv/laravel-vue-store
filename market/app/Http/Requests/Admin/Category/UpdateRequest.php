<?php

namespace App\Http\Requests\Admin\Category;

use Illuminate\Foundation\Http\FormRequest;

class UpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        //в models/user метод делаем на проверку админа и добавляем сюда
        return auth()->user()->getIsAdminAttribute();

        //return auth()->check(); // разрешает редактировать только авторизованным пользователям 
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => 'required|string',
            'parent_id' => 'nullable|integer|exists:categories,id',
        ];
    }
}
