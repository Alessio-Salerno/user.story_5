<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Article;

class PublicController extends Controller
{
    public function homepage()
    {
        // Recupera gli articoli più recenti, 6 per pagina
        $articles = Article::orderBy('created_at', 'desc')->paginate(6);
        
        // Passa gli articoli alla view 'welcome'
        return view('welcome', compact('articles'));
    }




    public function setLanguage($lang)
{
    session()->put('locale', $lang);
    return redirect()->back();
}



}
