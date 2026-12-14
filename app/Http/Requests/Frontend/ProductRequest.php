<?php

namespace App\Http\Requests\Frontend;

use Illuminate\Foundation\Http\FormRequest;

class ProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'        => 'required|string|max:255',
            'price'       => 'required|numeric',
            'id_category' => 'required',
            'id_brand'    => 'required',
            'image'   => 'nullable|array|max:3',
            'image.*' => 'image|mimes:jpeg,png,jpg,gif|max:1024',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'        => 'Vui lòng nhập tên sản phẩm.',
            'price.required'       => 'Vui lòng nhập giá sản phẩm.',
            'price.numeric'        => 'Giá sản phẩm phải là số.',
            'id_category.required' => 'Vui lòng chọn danh mục.',
            'id_brand.required'    => 'Vui lòng chọn thương hiệu.',
            'image.max'     => 'Chỉ được chọn tối đa 3 hình ảnh.',
            'image.*.image' => 'File tải lên phải là hình ảnh.',
            'image.*.mimes' => 'Ảnh chỉ chấp nhận đuôi jpeg, png, jpg, gif.',
            'image.*.max'   => 'Mỗi hình ảnh không được lớn hơn 1MB.',
        ];
    }
}
