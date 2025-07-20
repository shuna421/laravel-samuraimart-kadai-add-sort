<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Faq;

class FaqController extends Controller
{
    public function index(Request $request){
        $keyword = $request->input('keyword');

        if($keyword){
            $faqs = Faq::whehe('question','like',"%{$keyword}%")->qaginate(5);
        }else{
            $faqs = Faq::paginate(5);
        }

        return view('faqs.index',compact('keyword','faqs'));

        }
    
}
