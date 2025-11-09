<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Article as ArticleModel;
use App\Models\Category as CategoryModel;
use App\Models\Writer as WriterModel;

class ArticleController extends Controller
{
    //
    public function show_all(){
        $articles = ArticleModel::with(['categories', 'writers'])->get();
        return view('home', compact('articles'));
    }

    public function show($id){
        $article = ArticleModel::with(['categories', 'writers'])->where('id', $id)->firstOrFail();
        return view('show', compact('article'));
    }

    public function show_by_category($cat){
        $articles = ArticleModel::with(['categories', 'writers'])->where('category_id', $cat)->get();
        return view('category', compact('articles'));
    }

    public function show_writers(){
        $writers = WriterModel::all(); // ambil semua writer
        return view('writers', compact('writers'));
    }

    public function show_articles($id){
        $writer = WriterModel::with('articles')->findOrFail($id);
        return view('show.writers', compact('writer'));
    }
}
