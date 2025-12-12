<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\News;
use App\Models\Comment;
use Illuminate\Support\Facades\Auth; 
use Illuminate\Support\Facades\Storage; // Import Storage ditaruh di sini

class NewsController extends Controller
{
    // 1. Get All News (Terbaru diatas)
    public function index() {
        return response()->json(News::latest()->get());
    }

    // 2. Get Detail News
    public function show($id) {
        $news = News::with('comments.user')->find($id);
        
        if(!$news) {
            return response()->json(['message' => 'Not found'], 404);
        }
        
        return response()->json($news);
    }

    // 3. Create News (Upload Berita + Gambar)
    public function store(Request $request) {
        // Validasi input
        $request->validate([
            'title' => 'required',
            'content' => 'required',
            'image' => 'required|image|mimes:jpeg,png,jpg|max:2048', // Wajib file gambar
        ]);

        // Upload Gambar
        $imagePath = null;
        if ($request->hasFile('image')) {
            // Simpan ke folder 'storage/app/public/news_images'
            $path = $request->file('image')->store('news_images', 'public');
            
            // Generate URL lengkap (http://127.0.0.1:8000/storage/...) agar bisa dibaca Flutter
            $imagePath = asset('storage/' . $path); 
        }

        // Simpan ke Database
        $news = News::create([
            'title' => $request->title,
            'content' => $request->content,
            'image_url' => $imagePath,
        ]);

        return response()->json([
            'message' => 'Berita berhasil dibuat',
            'data' => $news
        ], 201);
    }

    // 4. Post Comment
    public function storeComment(Request $request, $id) {
        $request->validate(['body' => 'required']);

        /** @var \App\Models\User $user */
        $user = Auth::user();

        $comment = Comment::create([
            'user_id' => $user->id,
            'news_id' => $id,
            'body' => $request->body
        ]);

        return response()->json($comment->load('user'), 201);
    }
}