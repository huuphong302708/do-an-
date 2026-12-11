@extends('frontend.layouts.app')

@section('title', $blog->title . ' | E-Shopper')

@section('content')
<div class="blog-post-area">
    <h2 class="title text-center">Latest From our Blog</h2>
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
            <a href="">
                <img src="{{ asset('upload/blog/' . $blog->image) }}" alt="{{ $blog->title }}">
            </a>
        @endif

        {!! $blog->content !!}

        <div class="pager-area">
            <ul class="pager pull-right">
                @if($prev)
                    <li><a href="{{ url('/blog/detail/' . $prev->id) }}">Pre</a></li>
                @endif
                @if($next)
                    <li><a href="{{ url('/blog/detail/' . $next->id) }}">Next</a></li>
                @endif
            </ul>
        </div>
    </div>
</div>
<div class="rating-area">
    <ul class="ratings">
        <li class="rate-this">Rate this item:</li>
        <li>
            <div class="rate">
                 <div class="vote">
                     @for($i = 1; $i <= 5; $i++)
                         <div class="star_{{ $i }} ratings_stars @if($i <= $avgRate) ratings_over @endif">
                             <input value="{{ $i }}" type="hidden">
                         </div>
                         @endfor
                         <span class="rate-np">{{ $avgRate }}</span>
                </div>
            </div>
        </li>
     </ul>
</div>
<div class="response-area">
    <h2><span id="cmt-count">{{ $comments->count() }}</span> RESPONSES</h2>
    <ul class="media-list" id="cmt-list">
        @foreach($comments as $cmt)
            @if($cmt->level == 0)
                <li class="media" id="cmt-{{ $cmt->id }}">
                    <a class="pull-left" href="#">
                        @if($cmt->avatar_user)
                            <img class="media-object" src="{{ asset('upload/user/avatar/' . $cmt->avatar_user) }}" alt="" style="width: 70px; height: 70px; object-fit: cover;">
                        @else
                            <img class="media-object" src="{{ asset('frontend/images/blog/man-two.jpg') }}" alt="">
                        @endif
                    </a>
                    <div class="media-body">
                        <ul class="sinlge-post-meta">
                            <li><i class="fa fa-user"></i>{{ $cmt->name_user }}</li>
                            @if($cmt->created_at)
                                <li><i class="fa fa-clock-o"></i> {{ $cmt->created_at->format('H:i') }}</li>
                                <li><i class="fa fa-calendar"></i> {{ $cmt->created_at->format('d/m/Y') }}</li>
                            @endif
                        </ul>
                        <p>{{ $cmt->cmt }}</p>
                        <a class="btn btn-primary btn-reply" href="javascript:void(0)" data-id="{{ $cmt->id }}"><i class="fa fa-reply"></i>Replay</a>

                        <div class="reply-form-box" id="reply-box-{{ $cmt->id }}" style="display: none; margin-top: 15px;">
                            <form action="{{ url('/blog/cmt') }}" method="POST" class="form-cmt">
                                @csrf
                                <input type="hidden" name="id_blog" value="{{ $blog->id }}">
                                <input type="hidden" name="level" value="{{ $cmt->id }}">
                                <textarea name="cmt" rows="3" placeholder="Nhập trả lời..." required></textarea>
                                <button type="submit" class="btn btn-primary" style="margin-top: 8px;">Gửi trả lời</button>
                            </form>
                        </div>
                    </div>
                </li>

                @foreach($comments as $child)
                    @if($child->level == $cmt->id)
                        <li class="media second-media">
                            <a class="pull-left" href="#">
                                @if($child->avatar_user)
                                    <img class="media-object" src="{{ asset('upload/user/avatar/' . $child->avatar_user) }}" alt="" style="width: 70px; height: 70px; object-fit: cover;">
                                @else
                                    <img class="media-object" src="{{ asset('frontend/images/blog/man-three.jpg') }}" alt="">
                                @endif
                            </a>
                            <div class="media-body">
                                <ul class="sinlge-post-meta">
                                    <li><i class="fa fa-user"></i>{{ $child->name_user }}</li>
                                    @if($child->created_at)
                                        <li><i class="fa fa-clock-o"></i> {{ $child->created_at->format('H:i') }}</li>
                                        <li><i class="fa fa-calendar"></i> {{ $child->created_at->format('d/m/Y') }}</li>
                                    @endif
                                </ul>
                                <p>{{ $child->cmt }}</p>
                            </div>
                        </li>
                    @endif
                @endforeach
            @endif
        @endforeach
    </ul>
</div>

<div class="replay-box">
    <div class="row">
        <div class="col-sm-12">
            <h2>Leave a replay</h2>

            <form action="{{ url('/blog/cmt') }}" method="POST" class="form-cmt">
                @csrf
                <input type="hidden" name="id_blog" value="{{ $blog->id }}">
                <input type="hidden" name="level" value="0">
                <div class="text-area">
                    <div class="blank-arrow">
                        <label>Your Comment</label>
                    </div>
                    <span>*</span>
                    <textarea name="cmt" rows="11" required></textarea>
                    <button type="submit" class="btn btn-primary">post comment</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('js')
<script>
    $(document).ready(function () {
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        @if(Auth::check() && Auth::user()->level == 0)
            var checkLogin = 1;
        @else
            var checkLogin = 0;
        @endif

        $('.ratings_stars').hover(
            function () {
                $(this).prevAll().andSelf().addClass('ratings_hover');
            },
            function () {
                $(this).prevAll().andSelf().removeClass('ratings_hover');
            }
        );

        $('.ratings_stars').click(function () {
            if (checkLogin == 0) {
                alert('Vui lòng đăng nhập để đánh giá!');
                return false;
            }

            var Values = $(this).find("input").val();
            if ($(this).hasClass('ratings_over')) {
                $('.ratings_stars').removeClass('ratings_over');
                $(this).prevAll().andSelf().addClass('ratings_over');
            } else {
                $(this).prevAll().andSelf().addClass('ratings_over');
            }

            $.ajax({
                type: 'POST',
                url: "{{ url('/blog/rate') }}",
                data: {
                    rate: Values,
                    id_blog: "{{ $blog->id }}"
                },
                success: function (res) {
                    if (res.status) {
                        $('.rate-np').text(res.avgRate);
                        alert(res.message);
                    } else {
                        alert(res.message);
                    }
                }
            });
        });

        $(document).on('click', '.btn-reply', function () {
            if (checkLogin == 0) {
                alert('Vui lòng đăng nhập để bình luận!');
                return false;
            }
            var id = $(this).data('id');
            $('#reply-box-' + id).toggle();
        });

        $(document).on('submit', '.form-cmt', function (e) {
            e.preventDefault();

            if (checkLogin == 0) {
                alert('Vui lòng đăng nhập để bình luận!');
                return false;
            }

            var form = $(this);
            var cmtText = form.find('textarea[name="cmt"]').val();
            var idBlog = form.find('input[name="id_blog"]').val();
            var level = form.find('input[name="level"]').val();

            $.ajax({
                type: 'POST',
                url: "{{ url('/blog/cmt') }}",
                data: {
                    cmt: cmtText,
                    id_blog: idBlog,
                    level: level
                },
                success: function (res) {
                    if (res.status) {
                        var data = res.data;
                        var safeCmt = $('<div/>').text(data.cmt).html();
                        var safeName = $('<div/>').text(data.name_user).html();

                        if (data.level == 0) {
                            var html = '<li class="media" id="cmt-' + data.id + '">' +
                                '<a class="pull-left" href="#">' +
                                    '<img class="media-object" src="' + data.avatar_url + '" alt="" style="width: 70px; height: 70px; object-fit: cover;">' +
                                '</a>' +
                                '<div class="media-body">' +
                                    '<ul class="sinlge-post-meta">' +
                                        '<li><i class="fa fa-user"></i>' + safeName + '</li>' +
                                        '<li><i class="fa fa-clock-o"></i> ' + data.time + '</li>' +
                                        '<li><i class="fa fa-calendar"></i> ' + data.date + '</li>' +
                                    '</ul>' +
                                    '<p>' + safeCmt + '</p>' +
                                    '<a class="btn btn-primary btn-reply" href="javascript:void(0)" data-id="' + data.id + '"><i class="fa fa-reply"></i>Replay</a>' +
                                    '<div class="reply-form-box" id="reply-box-' + data.id + '" style="display: none; margin-top: 15px;">' +
                                        '<form action="{{ url("/blog/cmt") }}" method="POST" class="form-cmt">' +
                                            '<input type="hidden" name="id_blog" value="' + idBlog + '">' +
                                            '<input type="hidden" name="level" value="' + data.id + '">' +
                                            '<textarea name="cmt" rows="3" placeholder="Nhập trả lời..." required></textarea>' +
                                            '<button type="submit" class="btn btn-primary" style="margin-top: 8px;">Gửi trả lời</button>' +
                                        '</form>' +
                                    '</div>' +
                                '</div>' +
                            '</li>';

                            $('#cmt-list').append(html);
                        } else {
                            var html = '<li class="media second-media">' +
                                '<a class="pull-left" href="#">' +
                                    '<img class="media-object" src="' + data.avatar_url + '" alt="" style="width: 70px; height: 70px; object-fit: cover;">' +
                                '</a>' +
                                '<div class="media-body">' +
                                    '<ul class="sinlge-post-meta">' +
                                        '<li><i class="fa fa-user"></i>' + safeName + '</li>' +
                                        '<li><i class="fa fa-clock-o"></i> ' + data.time + '</li>' +
                                        '<li><i class="fa fa-calendar"></i> ' + data.date + '</li>' +
                                    '</ul>' +
                                    '<p>' + safeCmt + '</p>' +
                                '</div>' +
                            '</li>';

                            $('#cmt-' + data.level).after(html);
                            $('#reply-box-' + data.level).hide();
                        }

                        form.find('textarea[name="cmt"]').val('');
                        var count = parseInt($('#cmt-count').text()) + 1;
                        $('#cmt-count').text(count);
                    } else {
                        alert(res.message);
                    }
                }
            });
        });
    });
</script>
@endsection