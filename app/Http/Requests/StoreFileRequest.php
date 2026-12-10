<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Override;

class StoreFileRequest extends FormRequest
{
  
    public function authorize(): bool
    {
        return true; // route auth middleware ile qorunur
    }

   
    public function rules(): array
    {
        return [
          // yalniz istifadecinin oz qovlugu (IDOR qorumasi)

          'folder_id'=>[
            'nullable',
            'integer',
            Rule::exists('folders','id')->where('user_id', $this->user()->id),
          ],
          'files'=>['required','array','min:1','max:5'],
          'files.*'=>[
            'file',
            'mimes:pdf,doc,docx,xls,xlsx,jpg,jpeg,png,webp,txt',
            'max:10240', //KB-> 10 mb
          ],
        ];
    }



    public function messages(): array
    {
        return [
            'files.required' => 'Ən azı bir fayl seçin.',
            'files.max' => 'Eyni anda maksimum 5 fayl yükləyə bilərsiniz.',
            'files.*.mimes' => 'İcazə verilən formatlar: PDF, DOC, DOCX, XLS, XLSX, JPG, JPEG, PNG, WEBP, TXT.',
            'files.*.max' => 'Hər faylın ölçüsü maksimum 10 MB ola bilər.',
            'files.*.uploaded' => 'Fayl yüklənə bilmədi (ölçü serverin limitini aşa bilər).',
            'folder_id.exists' => 'Seçilmiş qovluq tapılmadı.',
        ];
    }
}
