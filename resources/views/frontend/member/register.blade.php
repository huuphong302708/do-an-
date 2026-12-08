@extends('frontend.layouts.app')

@section('title', 'Register | E-Shopper')

@section('content')
<section id="form"><
    <div class="container">
        <div class="row">
            <div class="col-sm-6 col-sm-offset-3">
                <div class="signup-form">
                    <h2>New User Signup!</h2>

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

                    <form action="{{ url('/member/register') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <input type="text" name="name" placeholder="Full Name" value="{{ old('name') }}" required />
                        <input type="email" name="email" placeholder="Email Address" value="{{ old('email') }}" required />
                        <input type="password" name="password" placeholder="Password" required />
                        <input type="text" name="phone" placeholder="Phone Number" value="{{ old('phone') }}" />
                        <input type="text" name="address" placeholder="Address" value="{{ old('address') }}" />

                        {{-- Chọn Country lấy từ DB --}}
                        <select name="id_country" style="margin-bottom: 10px; height: 40px;">
                            <option value="">-- Select Country --</option>
                            @foreach($countries as $country)
                                <option value="{{ $country->id }}">{{ $country->name }}</option>
                            @endforeach
                        </select>

                        {{-- Upload Avatar --}}
                        <input type="file" name="avatar" accept="image/*" style="padding-top: 8px;" />

                        <button type="submit" class="btn btn-default">Sign up</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section><!--/form-->
@endsection