<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateFolderRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $folder=$this->route('folder');
        return [
           'name'=>[
            'required',
            'string',
            'max:255',
            Rule::unique('folders','name')
            ->where('user_id', $this->user()->id)
            ->where(fn($q)=>$folder->parent_id
            ? $q->where('parent_id', $folder->parent_id)
            : $q-> whereNull('parent_id'))
            ->ignore($folder->id),
           ],
        ];
    }

    public function messages() : array {
        return[
            'name.required'=> 'Qovluq adı mütləqdir',
            'name.unique'=>'Bu qovluqda həmin adlı qovluq artıq var',
        ];
    }
}
