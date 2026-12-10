<?php

namespace App\Http\Requests;
use App\Models\File;
use Illuminate\Validation\Rule;

use Illuminate\Foundation\Http\FormRequest;

class FileFilterRequest extends FormRequest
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
        return [
          'search'=>['nullable','string','max:100'],
          'type'=>['nullable','string', Rule::in(File::FILTER_TYPES)],
          'sort'=>['nullable','string',Rule::in(array_keys(File::SORTS))],
        ];
    }
}
