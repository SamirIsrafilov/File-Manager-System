<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Override;

class StoreFolderRequest extends FormRequest
{

    public function authorize(): bool
    {
        return true;
    }


    public function rules(): array
    {

        $userId = $this->user()->id;
        $parentId = $this->input('parent_id');


        return [
            // parent yalnız istifadəçinin öz qovluğu ola bilər
            'parent_id' => [
                'nullable',
                'integer',
                Rule::exists('folders', 'id')->where('user_id', $userId),
            ],
            'name' => [
                'required',
                'string',
                'max:255',

                // eyni qovluqda eyni adlı iki qovluq olmasın

                Rule::unique('folders', 'name')
                    ->where('user_id', $userId)
                    ->where(fn($q) => $parentId
                        ? $q->where('parent_id', $parentId)
                        : $q->whereNull('parent_id'))

            ]
        ];
    }



    public function messages(): array
    {
        return [
            'name.required' => 'Qovluq adı mütləqdir.',
            'name.unique' => 'Bu qovluqda həmin adlı qovluq artıq var',
            'parent_id.exists' => 'Seçilmiş qovluq tapılmadı',
        ];
    }
}
