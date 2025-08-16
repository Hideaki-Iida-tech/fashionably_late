<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DeleteContactRequest extends FormRequest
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

    protected function prepareForValidation(): void
    {
        // 空文字は null、数値文字列は int へ
        $id = $this->input('item_id');
        $id = ($id === '' || $id === null) ? null : (int) $id;

        $this->merge(['item_id' => $id]);
    }
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            // contacts.id に存在する整数、1以上
            'item_id' => ['required', 'integer', 'min:1', 'exists:contacts,id'],
        ];
    }
}
