@extends('frontend.layouts.app')

@section('title', 'Blog | E-Shopper')

@section('content')
<div class="blog-post-area">
    <h2 class="title text-center">Latest From our Blog</h2>

    @foreach($blogs as $blog)
        <div class="single-blog-post">
            <h3>{{ $blog->title }}</h3>
            <div class="post-meta">
                <ul>
                    <li><i class="fa fa-user"></i> Admin</li>
                    @if($blog->created_at)
                        <li><i class="fa fa-clock-o"></i> {{ $blog->created_at->format('H:i') }}</li>
                        <li><i class="fa fa-calendar"></i> {{ $blog->created_at->format('d/m/Y') }}</li>
                    @endif
                </ul>
            </div>

            @if($blog->image)
                <a href="{{ url('/blog/detail/' . $blog->id) }}">
                    <img src="{{ asset('upload/blog/' . $blog->image) }}" alt="{{ $blog->title }}">
                </a>
            @endif

            <p>{{ $blog->description }}</p>
            <a class="btn btn-primary" href="{{ url('/blog/detail/' . $blog->id) }}">Read More</a>
        </div>
    @endforeach

    <div class="pagination-area">
        {!! $blogs->links('pagination::bootstrap-4') !!}
    </div>
</div>
@endsection