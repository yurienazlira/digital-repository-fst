<?php

namespace App\Http\Requests\Document;

use App\Models\Document;

class UpdateDocumentRequest extends StoreDocumentRequest
{
    /**
     * Menentukan apakah pengguna boleh memperbarui dokumen.
     */
    public function authorize(): bool
    {
        $document = $this->route('document');

        return $document instanceof Document
            && ($this->user()?->can('update', $document) ?? false);
    }

    /**
     * Aturan validasi.
     *
     * File PDF bersifat opsional: jika tidak diunggah,
     * file lama tetap digunakan.
     */
    public function rules(): array
    {
        $rules = parent::rules();

        $rules['file'] = [
            'nullable',
            'file',
            'mimes:pdf',
            'mimetypes:application/pdf',
            'extensions:pdf',
            'max:20480',
        ];

        return $rules;
    }
}
