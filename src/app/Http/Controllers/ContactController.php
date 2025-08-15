<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Http\Requests\ContactRequest;
use App\Models\Contact;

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


        $validated = $request->validated();

        /*入力画面用のsessionを作成*/
        session(['inputValue' => $validated]);

        $tel = $validated['tel1'] . $validated['tel2'] . $validated['tel3'];

        /*$sessionContactの作成 */

        $sessionContact = [
            'category_id' => (int)$validated['category_id'],
            'first_name' => $validated['first_name'],
            'last_name' => $validated['last_name'],
            'gender' => (int)$validated['gender'],
            'email' => $validated['email'],
            'tel' => $tel,
            'address' => $validated['address'],
            'building' => $validated['building'],
            'detail' => $validated['detail'],
        ];
        session(['sessionContact' => $sessionContact]);

        /*確認画面送信用$contactの作成*/

        $categoryContent = Category::whereKey($validated['category_id'])
            ->value('content') ?? 'カテゴリー不明';

        $genderLabels = [1 => '男性', 2 => '女性', 3 => 'その他'];
        $contact = [
            'first_name' => $validated['first_name'],
            'last_name' => $validated['last_name'],
            'gender' => (int)$validated['gender'],
            'email' => $validated['email'],
            'tel' => $tel,
            'address' => $validated['address'],
            'building' => $validated['building'],
            'category_id' => (int)$validated['category_id'],
            'category_content' => $categoryContent,
            'detail' => $validated['detail'],
        ];
        $contact['gender_label'] = $genderLabels[$contact['gender']] ?? '不明';

        return view('confirm', compact('contact'));
    }

    public function store(Request $request)
    {
        $contact = session('sessionContact');
        $inputValue = session('inputValue');
        abort_unless($contact, 419);
        abort_unless($inputValue, 419);
        session()->forget('sessionContact');
        session()->forget('inputValue');

        if ($request->input('action') === 'back') {

            return redirect('contact')->withInput($inputValue);
        }

        Contact::create($contact);
        return redirect('thanks');
    }
}
