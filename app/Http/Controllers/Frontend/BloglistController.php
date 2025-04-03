<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\Blog;
use App\Models\Rate;
use App\Models\Comment;
use Illuminate\Http\Request;
use PhpParser\Node\Stmt\TryCatch;

class BloglistController extends Controller
{
    public function index()
    {
        $blog = Blog::orderby('created_at', 'desc')->paginate(3);
        return view('frontend.blog.list', compact('blog'));
    }

    public function show($id)
    {
        $getBlog = Blog::find($id);
        $getCmt = Comment::where('id_blog', $id)->get();

        $pre = Blog::where('id', '<', $getBlog->id)->max('id');
        $next = Blog::where('id', '>', $getBlog->id)->min('id');

        $rate = Rate::where('id_blog', $id)->select('rate')->get();
        $sumRate = $rate->sum('rate'); 

        $blog = Rate::where('id_blog', $id)->get();
        $countBlog = $blog->count();

        $num = ($countBlog > 0) ? round($sumRate / $countBlog) : 0;

        return view('frontend.blog.single', compact('getBlog','getCmt', 'pre', 'next', 'num'));
    }
    
    public function rate(Request $request)
    {
        Rate::create([
            'rate' => $request->rate,
            'id_blog' => $request->id_blog,
            'id_user' => $request->id_user
        ]);
    }

    public function comment(Request $request)
    {
        $user = Auth::user();
     
        Comment::create([
            'cmt' => $request->comment,
            'id_blog' => $request->id_blog,
            'id_user' => $user->id,
            'avatar_user' => $user->avatar,
            'name_user' => $user->name,
            'level' => $request->level ?? 0
        ]);
        return back();
    }

    public function repComment(Request $request)
    {   
        $user = Auth::user();

        Comment::create([
            'cmt' => $request->repComment,
            'id_user' => $user->id,
            'id_blog' => $request->id_blog,
            'avatar_user' => $user->avatar,
            'name_user' => $user->name,
            'level' => $request->level,
        ]);
    }
}
