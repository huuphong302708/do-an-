@extends('frontend.layouts.app')

@section('title', 'Edit Product | E-Shopper')

@section('content')
<div class="blog-post-area">
    <h2 class="title text-center">Edit Product</h2>
    <div class="signup-form">
        <h2>Edit product!</h2>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ url('/account/edit-product/' . $product->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            <input type="text" name="name" placeholder="Name" value="{{ old('name', $product->name) }}" />
            <input type="number" name="price" placeholder="Price" value="{{ old('price', $product->price) }}" />

            <select name="id_category" style="margin-bottom: 10px; height: 40px;">
                <option value="">Please choose category</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" @if(old('id_category', $product->id_category) == $category->id) selected @endif>{{ $category->name }}</option>
                @endforeach
            </select>

            <select name="id_brand" style="margin-bottom: 10px; height: 40px;">
                <option value="">Please choose brand</option>
                @foreach($brands as $brand)
                    <option value="{{ $brand->id }}" @if(old('id_brand', $product->id_brand) == $brand->id) selected @endif>{{ $brand->name }}</option>
                @endforeach
            </select>

            <select name="status" id="status" style="margin-bottom: 10px; height: 40px;">
                <option value="0" @if(old('status', $product->status) == 0) selected @endif>New</option>
                <option value="1" @if(old('status', $product->status) == 1) selected @endif>Sale</option>
            </select>

            <div id="sale-box" style="display: none; margin-bottom: 10px;">
                <input type="number" name="sale" value="{{ old('sale', $product->sale) }}" style="width: 200px; display: inline-block;" /> %
            </div>

            <input type="text" name="company" placeholder="Company profile" value="{{ old('company', $product->company) }}" />
            <input type="file" name="image[]" multiple accept="image/*" style="padding-top: 8px;" />

            @if(!empty($images))
                <div style="display: flex; gap: 15px; margin-bottom: 15px;">
                    @foreach($images as $img)
                        <div style="text-align: center;">
                            <img src="{{ asset('upload/product/hinh85_' . $img) }}" alt="" width="85" height="84" />
                            <div style="margin-top: 5px;">
                                <input type="checkbox" name="hinhxoa[]" value="{{ $img }}" style="width: auto; height: auto; display: inline-block; margin: 0;" /> Xóa
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif

            <textarea name="detail" rows="5" placeholder="Detail" style="margin-bottom: 15px;">{{ old('detail', $product->detail) }}</textarea>

            <button type="submit" class="btn btn-default">Update</button>
        </form>
    </div>
</div>
@endsection

@section('js')
<script>
    $(document).ready(function () {
        if ($('#status').val() == 1) {
            $('#sale-box').show();
        }

        $('#status').change(function () {
            if ($(this).val() == 1) {
                $('#sale-box').show();
            } else {
                $('#sale-box').hide();
            }
        });
    });
</script>
@endsection
