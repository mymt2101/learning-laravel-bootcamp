<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Chirp; 

class ChirpController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $chirps = Chirp::with('user')
            ->latest()
            ->take(50)
            ->get();
        
        return view('home', ['chirps' => $chirps]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // ① 入力チェック
        $validated = $request->validate([
            'message' => 'required|string|max:255',
        ], [
            'message.required' => '何か書いてから投稿してください',
            'message.max' => '投稿は255文字以内にしてください',
    ]);

        // ② 保存
        Chirp::create([
            'message' => $validated['message'],
        ]);

        // ③ トップページに戻る（成功メッセージ付き）
        return redirect('/')->with('success', '投稿しました！');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Chirp $chirp)
    {
        return view('chirps.edit', compact('chirp'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Chirp $chirp)
    {
        // ① 入力チェック
        $validated = $request->validate([
            'message' => 'required|string|max:255',
        ], [
            'message.required' => '何か書いてから投稿してください',
            'message.max' => '投稿は255文字以内にしてください',
        ]);

        // ② 保存
        $chirp->update($validated);

        // ③ トップページに戻る（成功メッセージ付き）
        return redirect('/')->with('success', '更新しました！');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Chirp $chirp)
    {
        $chirp->delete();
        return redirect('/')->with('success', '削除しました！');
    }
}
