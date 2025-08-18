<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Http\Requests\ContactRequest;
use App\Models\Contact;

class ContactController extends Controller
{
    // contact入力ページ表示用メソッド
    public function index()
    {
        // categoriesテーブルから全レコードを取得
        $categories = Category::all();
        // 取得したcategoriesの情報を送信して、contact入力ページを表示
        return view('contact', compact('categories'));
    }
    // contact入力ページから入力送信された情報をconfirm画面に送信して、確認画面を表示させるための処理
    public function confirm(ContactRequest $request)
    {

        // contact入力ページから送信された入力情報を取り出す。
        $validated = $request->validated();

        /*入力画面用のsessionを作成*/
        session(['inputValue' => $validated]);

        // 三つのテキストボックスに分けて入力されていた電話番号を一つの文字列として結合
        $tel = $validated['tel1'] . $validated['tel2'] . $validated['tel3'];

        /*$sessionContactの作成 */
        /* contactsテーブルに保存するためのデータの組み立て
        電話番号を一つの文字列に組みたたものを保存するために必要 */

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
        /* 一時sessionに保存 */
        session(['sessionContact' => $sessionContact]);

        /*確認画面送信用$contactの作成*/
        // 確認画面に表示するお問い合わせの種類（content）をcategory_idを元にcategoriesテーブルから取得
        $categoryContent = Category::whereKey($validated['category_id'])
            ->value('content') ?? 'カテゴリー不明';
        // contactsテーブルのgenderカラムに入っているコード値に対応した性別名に変換用の連想配列を作成
        $genderLabels = [1 => '男性', 2 => '女性', 3 => 'その他'];
        // 一つの文字列に組み立てた電話番号と、お問い合わせの種類を（コードではなく）日本語に変換したものを表示させるために必要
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
        // 選択された性別コードを元に性別の名前に変換して、確認ページへ送信する連想配列に追加
        $contact['gender_label'] = $genderLabels[$contact['gender']] ?? '不明';
        // 確認ページへ表示情報を送信して、画面表示
        return view('confirm', compact('contact'));
    }
    // 確認画面で、送信ボタンか修正ボタンが押された時に、呼び出されるメソッド
    public function store(Request $request)
    {
        // contactsテーブルに保存用のsessionの値を読み込み
        $contact = session('sessionContact');
        // 修正時、contactページに差し戻し用のsessionの値を読み込み
        $inputValue = session('inputValue');

        abort_unless($contact, 419);
        abort_unless($inputValue, 419);
        // 両方のsessionを破棄
        session()->forget('sessionContact');
        session()->forget('inputValue');

        // confirmページで修正ボタンが押されている場合
        if ($request->input('action') === 'back') {
            // contactページにリダイレクトして、入力内容をもう一度contact画面に表示させるために、セッションから取得したinputValueを送信
            return redirect('/')->withInput($inputValue);
        }
        // 以下、送信ボタンが押された時に、実行される処理
        // セッションから取得したsessionContactの値をcontactsテーブルに保存
        Contact::create($contact);
        // thanksページにリダイレクト
        return redirect('thanks');
    }
}
