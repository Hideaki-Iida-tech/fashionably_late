<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Contact;

class AuthController extends Controller
{
    //
    public function index()
    {
        $categories = Category::all();
        $contacts = Contact::with('category')->paginate(7);

        return view('admin', compact('categories', 'contacts'));
    }

    // 検索（GET /search）
    public function search(Request $request)
    {
        $q = Contact::query()->with('category');

        // 1) 名前 or メールのキーワード
        // フォーム名が "name-email"（ハイフン）なので input(...) 必須
        $keyword = trim((string) $request->input('name-email', ''));
        if ($keyword !== '') {
            $like = '%' . $keyword . '%';
            // フルネーム用に空白を除去（半角/全角）
            $kwNoSpace = preg_replace('/[ 　]+/u', '', $keyword);

            $q->where(function ($qq) use ($like, $kwNoSpace) {
                $qq->where('last_name', 'LIKE', $like)
                    ->orWhere('first_name', 'LIKE', $like)
                    ->orWhere('email', 'LIKE', $like)
                    // フルネーム（姓+名 / 名+姓）との部分一致
                    ->orWhereRaw(
                        "REPLACE(REPLACE(CONCAT(last_name, first_name), ' ', ''), '　', '') LIKE ?",
                        ['%' . $kwNoSpace . '%']
                    )
                    ->orWhereRaw(
                        "REPLACE(REPLACE(CONCAT(first_name, last_name), ' ', ''), '　', '') LIKE ?",
                        ['%' . $kwNoSpace . '%']
                    );
            });
        }

        // 2) 性別（0は未選択として無視）
        $gender = $request->input('gender');
        if ($gender !== null && $gender !== '' && (int) $gender !== 0) {
            $q->where('gender', (int) $gender);
        }

        // 3) お問い合わせ種類（0は未選択）
        $categoryId = $request->input('category_id');
        if ($categoryId !== null && $categoryId !== '' && (int) $categoryId !== 0) {
            $q->where('category_id', (int) $categoryId);
        }

        // 4) 日付（単日一致）
        if ($request->filled('date')) {
            $q->whereDate('created_at', $request->input('date')); // 'YYYY-MM-DD'
        }

        // 5) 結果取得＋クエリ引き継ぎ
        $categories = Category::all();
        $contacts   = $q->paginate(7)->appends($request->query());

        return view('admin', compact('categories', 'contacts'));
    }
    public function delete(Request $request)
    {
        $id = $request->item_id;

        /*dd([
            'all'       => $request->all(),
            'item_id'   => $request->input('item_id'),
            'item_id_t' => gettype($request->input('item_id')),
        ]);*/

        if ($id !== '' && $id !== null && $id !== 0) {
            Contact::find($id)->delete();
        }
        $categories = Category::all();
        $contacts = Contact::with('category')->paginate(7);

        return view('admin', compact('categories', 'contacts'));
    }
}
