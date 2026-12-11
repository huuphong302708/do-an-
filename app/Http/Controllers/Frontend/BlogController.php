<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Blog;
use Illuminate\Support\Facades\Auth;
use App\Models\Rate;
use App\Models\Cmt;

class BlogController extends Controller
{
    public function index()
    {
        $blogs = Blog::orderBy('id', 'desc')->paginate(3);
        return view('frontend.blog.list', compact('blogs'));
    }

    public function detail($id)
    {
        $blog = Blog::findOrFail($id);
        $prev = Blog::where('id', '<', $blog->id)->orderBy('id', 'desc')->first();
        $next = Blog::where('id', '>', $blog->id)->orderBy('id', 'asc')->first();
        $comments = Cmt::where('id_blog', $id)->orderBy('id', 'asc')->get();
        $avgRate = round(Rate::where('id_blog', $id)->avg('rate'));

        return view('frontend.blog.detail', compact('blog', 'prev', 'next', 'avgRate', 'comments'));
    }
    public function rate(Request $request)
    {
        if (!Auth::check() || Auth::user()->level != 0) {
            return response()->json([
                'status' => false,
                'message' => 'Vui lòng đăng nhập để đánh giá!',
            ]);
        }

        Rate::updateOrCreate(
            ['id_blog' => $request->id_blog, 'id_user' => Auth::id()],
            ['rate' => $request->rate]
        );

        $avgRate = round(Rate::where('id_blog', $request->id_blog)->avg('rate'));

        return response()->json([
            'status' => true,
            'message' => 'Đánh giá thành công!',
            'avgRate' => $avgRate,
        ]);
    }

    public function comment(Request $request)
    {
        if (!Auth::check() || Auth::user()->level != 0) {
            return response()->json([
                'status' => false,
                'message' => 'Vui lòng đăng nhập để bình luận!',
            ]);
        }

        if (!$request->cmt) {
            return response()->json([
                'status' => false,
                'message' => 'Vui lòng nhập nội dung bình luận!',
            ]);
        }

        if ($request->level) {
            $level = $request->level;
        } else {
            $level = 0;
        }

        $cmt = Cmt::create([
            'cmt' => $request->cmt,
            'id_user' => Auth::id(),
            'id_blog' => $request->id_blog,
            'avatar_user' => Auth::user()->avatar,
            'name_user' => Auth::user()->name,
            'level' => $level,
        ]);

        if ($cmt->avatar_user) {
            $avatarUrl = asset('upload/user/avatar/' . $cmt->avatar_user);
        } else {
            if ($level == 0) {
                $avatarUrl = asset('frontend/images/blog/man-two.jpg');
            } else {
                $avatarUrl = asset('frontend/images/blog/man-three.jpg');
            }
        }

        return response()->json([
            'status' => true,
            'data' => [
                'id' => $cmt->id,
                'cmt' => $cmt->cmt,
                'name_user' => $cmt->name_user,
                'avatar_url' => $avatarUrl,
                'level' => $cmt->level,
                'time' => $cmt->created_at->format('H:i'),
                'date' => $cmt->created_at->format('d/m/Y'),
            ],
        ]);
    }
}