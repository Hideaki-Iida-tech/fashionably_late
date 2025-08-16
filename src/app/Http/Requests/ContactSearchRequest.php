<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ContactSearchRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * GETクエリでも適用されます。
     * ここで初期値の"0"や空文字をnullに正規化します。
     */
    protected function prepareForValidation(): void
    {
        // 値のトリム
        $nameEmail  = trim((string) $this->input('name-email', ''));
        $gender     = $this->input('gender');
        $categoryId = $this->input('category_id');
        $date       = trim((string) $this->input('date', ''));
        $action     = trim((string) $this->input('action', ''));

        // "0" は未選択扱い → null に
        $gender     = ($gender === '0' || $gender === 0 || $gender === '') ? null : $gender;
        $categoryId = ($categoryId === '0' || $categoryId === 0 || $categoryId === '') ? null : $categoryId;

        // 空文字は null
        $nameEmail = ($nameEmail === '') ? null : $nameEmail;
        $date      = ($date === '') ? null : $date;
        $action    = ($action === '') ? null : $action;

        $this->merge([
            'name-email'  => $nameEmail,
            'gender'      => $gender,
            'category_id' => $categoryId,
            'date'        => $date,
            'action'      => $action,
        ]);
    }
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'name-email'  => ['nullable', 'string', 'max:255'],
            'gender'      => ['nullable', 'integer', 'in:1,2,3'], // 0は未選択→prepareでnull化
            'category_id' => ['nullable', 'integer', 'exists:categories,id'],
            'date'        => ['nullable', 'date_format:Y-m-d'],
            'action'      => ['nullable', 'in:export'], // ほかのアクションを増やすなら追記
            'page'      => ['nullable', 'integer', 'min:1'], // ページングを厳密にするなら
        ];
    }
}
