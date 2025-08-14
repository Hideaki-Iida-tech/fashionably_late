<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Http\Requests\ContactRequest;

class ContactController extends Controller
{
    //
    public function index()
    {
        $categories = Category::all();
        return view('contact', compact('categories'));
    }
    public function confirm(ContactRequest $request)
    {
        $tel = $request->input('tel1') .             $request->input('tel2') . $request->input('tel3');

        /*$category = Category::find($request->input('category_id'));

        if ($category) {
            $category_content = $category->content;
        } else {
            $category_content = "カテゴリー不明";
        }*/
        $categoryContent = Category::whereKey($request->input('category_id'))
            ->value('content') ?? 'カテゴリー不明';

        $genderLabels = [1 => '男性', 2 => '女性', 3 => 'その他'];
        $contact = [
            'first_name' => $request->input('first_name'),
            'last_name' => $request->input('last_name'),
            'gender' => (int)$request->input('gender'),
            'email' => $request->input('email'),
            'tel' => $tel,
            'address' => $request->input('address'),
            'building' => $request->input('building'),
            'category_id' => (int)$request->input('category_id'),
            'category_content' => $categoryContent,
            'detail' => $request->input('detail'),
        ];
        $contact['gender_label'] = $genderLabels[$contact['gender']] ?? '不明';

        return view('confirm', compact('contact'));
    }
}
