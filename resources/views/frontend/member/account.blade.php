@extends('frontend.layouts.app')

@section('title', 'Account | E-Shopper')

@section('content')
<section id="form">
    <div class="container">
        <div class="row">
            <div class="col-sm-6 col-sm-offset-3">
                <div class="signup-form">
                    <h2>User Update!</h2>

                    @if(session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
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

                    @if($user->avatar)
                        <div style="margin-bottom: 15px; text-align: center;">
                            <img src="{{ asset('upload/user/avatar/' . $user->avatar) }}" alt="Avatar" style="width: 120px; height: 120px; object-fit: cover; border-radius: 50%;" />
                        </div>
                    @endif

                    <form action="{{ url('/account/update') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <input type="text" name="name" placeholder="Full Name" value="{{ old('name', $user->name) }}" required />
                        <input type="email" name="email" placeholder="Email Address" value="{{ $user->email }}" readonly />
                        <input type="password" name="password" placeholder="New Password (để trống nếu không đổi)" />
                        <input type="text" name="phone" placeholder="Phone Number" value="{{ old('phone', $user->phone) }}" />
                        <input type="text" name="address" placeholder="Address" value="{{ old('address', $user->address) }}" />

                        <select name="id_country" style="margin-bottom: 10px; height: 40px;">
                            <option value="">-- Select Country --</option>
                            @foreach($countries as $country)
                                <option value="{{ $country->id }}" @if(old('id_country', $user->id_country) == $country->id) selected @endif>
                                    {{ $country->name }}
                                </option>
                            @endforeach
                        </select>

                        <input type="file" name="avatar" accept="image/*" style="padding-top: 8px;" />

                        <button type="submit" class="btn btn-default">Update</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
