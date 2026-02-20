<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Symfony\Component\DomCrawler\Crawler;
use Illuminate\Support\Facades\Http;
use App\Models\Url;

class UrlController extends Controller
{
    public function show(){
        $urls=Url::orderBy('created_at','desc')->get();

        return view('url.dashboard',['urls'=>$urls]);
    }

    public function showCreate(){
        return view('url.create');
    }

    public function showUrl(){
        return view('url.show');
    }

    public function store(Request $request){
        $validated=$request->validate([
            'name'=>'required|string|max:255',
            'url'=>'required|url',
            'user_id'=>'required|exists:users,id'
        ]);
        $response = Http::withHeaders([
            'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/121.0.0.0 Safari/537.36',
            'Accept' => 'text/html,application/xhtml+xml,application/xml;q=0.9,image/avif,image/webp,*/*;q=0.8',
            'Accept-Language' => 'en-US,en;q=0.5',
        ])->get($validated['url']);

        $crawler=new Crawler($response->body());
        $priceString=$crawler->filter('.amount--3NTpl')->text();

        $validated['price']=(float) filter_var($priceString, FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
        $validated['previous_price']=$validated['price'];

        Url::create($validated);

        return redirect()->route('url.dashboard')->with('success','Url added successfully');

    }

}
