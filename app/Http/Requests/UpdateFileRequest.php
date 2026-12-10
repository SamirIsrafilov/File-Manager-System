<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Override;

class UpdateFileRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()->can('update', $this->route('file'));
    }

    
    public function rules(): array
    {
        return [
        'name'=>['required', 'string','max:200','not_regex:[\/\\\\]/'],
        ];
    }

  
    public function messages(): array
    {
        return [
            'name.required'=> 'Fayl adı mütləqdir.',
            'name.not_regex'=>'Fayl adında / və \\ simvolları ola bilməz.'
        ];
    }
}
