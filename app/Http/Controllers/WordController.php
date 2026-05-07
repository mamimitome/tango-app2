<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Word;

class WordController extends Controller
{
    /**
     * 一覧
     */
    public function index()
    {
        $words = Word::all();
        return view('words.index', compact('words'));
    }

    /**
     * 登録フォームの表示
     */
    public function create()
    {
        return view('words.create');
    }

    /**
     * DBの保存
     */
    public function store(Request $request)
    {
        $request->validate([
            'english' => 'required',
            'japanese' => 'required',
            'example_sentence' => 'nullable',
            'difficulty' => 'required|in:easy,medium,hard',
        ]);
        Word::create($request->only([
            'english',
            'japanese',
            'example_sentence',
            'difficulty'
        ]));
        return redirect()->route('words.index');
    }

    /**
     * 詳細
     */
    public function show(string $id)
    {
        $word = Word::findOrFail($id);
        return view('words.show', compact('word'));
    }

    /**
     * 編集フォーム表示
     */
    public function edit(string $id)
    {
        $word = Word::findOrFail($id);
        return view('words.edit', compact('word'));
    }

    /**
     * DB更新　
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'english'          => 'required',
            'japanese'         => 'required',
            'example_sentence' => 'nullable',
            'difficulty'       => 'required|in:easy,medium,hard',
        ]);
        $word = Word::findOrFail($id);
        $word->update($request->only([
            'english',
            'japanese',
            'example_sentence',
            'difficulty'
        ]));
        return redirect()->route('words.index');
    }

    /**
     * 削除
     */
    public function destroy(string $id)
    {
        $word = Word::findOrFail($id);
        $word->delete();
        return redirect()->route('words.index');
    }
}
