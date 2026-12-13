<?php

namespace App\Http\Requests\Frontend;

use Illuminate\Foundation\Http\FormRequest;

class MemberUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'     => 'required|string|max:255',
            'password' => 'nullable|min:6',
            'avatar'   => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Vui lòng nhập họ và tên.',
            'password.min'  => 'Mật khẩu phải có ít nhất :min ký tự.',
            'avatar.image'  => 'Avatar phải đúng định dạng ảnh.',
            'avatar.mimes'  => 'Avatar chỉ chấp nhận đuôi jpeg, png, jpg, gif.',
            'avatar.max'    => 'Avatar không được lớn hơn 2MB.',
        ];
    }
}
