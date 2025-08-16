<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\ContactSearchRequest;
use App\Models\Category;
use App\Models\Contact;
use Symfony\Component\Httpfoundation\StreamedResponse;
use Illuminate\Support\Facades\Schema;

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
    public function search(ContactSearchRequest $request)
    {

        // 5) 結果取得＋クエリ引き継ぎ
        $categories = Category::all();
        $contacts   = $this->buildQuery($request)->paginate(7)->appends($request->query());


        if ($request->input('action') === 'export') {

            return $this->export($request);
        }

        return view('admin', compact('categories', 'contacts'));
    }

    private function buildQuery(Request $request)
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
        return $q->orderBy('id');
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

    // CSVエクスポート（検索なし=全件、検索あり=絞り込み全件）
    public function export(Request $request): StreamedResponse
    {
        $q = $this->buildQuery($request)->with('category');

        $filename = 'contacts_' . now()->format('Ymd_His') . '.csv';
        $headers  = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        // contactsテーブルの全カラムを動的取得
        $table   = (new Contact)->getTable();
        $columns = Schema::getColumnListing($table);

        // 追加で載せたい擬似項目（関連やラベル）
        $extraHeaders = ['category_content', 'gender_content'];

        return response()->streamDownload(function () use ($q, $columns, $extraHeaders) {
            $out = fopen('php://output', 'w');

            // Excel対策: UTF-8 BOM
            fwrite($out, "\xEF\xBB\xBF");

            // ヘッダ
            fputcsv($out, array_merge($columns, $extraHeaders));

            // 件数が多くてもOKなように分割して書き出し
            $q->chunkById(500, function ($rows) use ($out, $columns) {
                foreach ($rows as $c) {
                    // アクセサがあれば使う
                    if (method_exists($c, 'getGenderContentAttribute')) {
                        $c->append('gender_content');
                    }
                    // 行データ（全カラム）
                    $line = [];
                    foreach ($columns as $col) {
                        $val = data_get($c, $col);
                        if ($val instanceof \Carbon\Carbon) {
                            $val = $val->toDateTimeString();
                        }
                        $line[] = $val;
                    }
                    // 追加列
                    $line[] = optional($c->category)->content;
                    $line[] = $c->gender_content ?? match ((int)$c->gender) {
                        1 => '男性',
                        2 => '女性',
                        3 => 'その他',
                        default => '',
                    };

                    fputcsv($out, $line);
                }
            });

            fclose($out);
        }, $filename, $headers);
    }
}
