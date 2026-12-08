@extends('frontend.layouts.app')

@section('title', 'Login | E-Shopper')

@section('content')
<section id="form"><!--form-->
    <div class="container">
        <div class="row">
            <div class="col-sm-4 col-sm-offset-4">
                <div class="login-form">
                    <h2>Login to your account</h2>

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

                    <form action="{{ url('/member/login') }}" method="POST">
                        @csrf
                        <input type="email" name="email" placeholder="Email Address" value="{{ old('email') }}" required />
                        <input type="password" name="password" placeholder="Password" required />
                        <span>
                            <input type="checkbox" name="remember_me" class="checkbox">
                            Keep me signed in
                        </span>
                        <button type="submit" class="btn btn-default">Login</button>
                    </form>
                </div><!--/login form-->
            </div>
        </div>
    </div>
</section>
@endsection