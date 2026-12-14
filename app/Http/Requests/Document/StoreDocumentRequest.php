<?php

namespace App\Http\Requests\Document;

use App\Models\Author;
use App\Models\Document;
use App\Models\DocumentAuthor;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreDocumentRequest extends FormRequest
{
    /**
     * Menentukan apakah pengguna boleh mengirim formulir.
     */
    public function authorize(): bool
    {
        return $this->user()?->can(
            'create',
            Document::class
        ) ?? false;
    }

    /**
     * Aturan validasi.
     */
    public function rules(): array
    {
        return [
            // INFORMASI UTAMA

            'judul' => [
                'required',
                'string',
                'max:500',
            ],

            'abstrak' => [
                'nullable',
                'string',
            ],

            'kata_kunci' => [
                'nullable',
                'string',
                'max:500',
            ],

            'category_id' => [
                'required',
                'integer',
                Rule::exists('categories', 'id')
                    ->where('is_active', true),
            ],

            'program_studi_id' => [
                'required',
                'integer',
                Rule::exists('program_studis', 'id')
                    ->where('is_active', true),
            ],

            'tahun_terbit' => [
                'required',
                'integer',
                'between:1900,'.now()->year,
            ],

            'bahasa' => [
                'required',
                'string',
                Rule::in(Document::BAHASA_VALUES),
            ],

            'halaman' => [
                'nullable',
                'integer',
                'min:1',
                'max:65535',
            ],

            // INFORMASI PUBLIKASI

            'isbn_issn' => [
                'nullable',
                'string',
                'max:30',
            ],

            'penerbit' => [
                'nullable',
                'string',
                'max:200',
            ],

            'volume' => [
                'nullable',
                'string',
                'max:20',
            ],

            'nomor' => [
                'nullable',
                'string',
                'max:20',
            ],

            'doi' => [
                'nullable',
                'string',
                'max:200',
            ],

            // MULTIPLE AUTHORS

            'authors' => [
                'required',
                'array',
                'min:1',
                'max:20',
            ],

            'authors.*' => [
                'required',
                'array:nama,email,nim_nip,jenis,program_studi_id,instansi,peran',
            ],

            'authors.*.nama' => [
                'required',
                'string',
                'max:200',
            ],

            'authors.*.email' => [
                'nullable',
                'email',
                'max:255',
            ],

            'authors.*.nim_nip' => [
                'nullable',
                'string',
                'max:30',
            ],

            'authors.*.jenis' => [
                'required',
                'string',
                Rule::in(Author::JENIS_VALUES),
            ],

            'authors.*.program_studi_id' => [
                'nullable',
                'integer',
                Rule::exists('program_studis', 'id')
                    ->where('is_active', true),
            ],

            'authors.*.instansi' => [
                'nullable',
                'string',
                'max:200',
            ],

            'authors.*.peran' => [
                'required',
                'string',
                Rule::in(DocumentAuthor::PERAN_VALUES),
            ],

            // FILE PDF

            'file' => [
                'required',
                'file',
                'mimes:pdf',
                'mimetypes:application/pdf',
                'extensions:pdf',
                'max:20480',
            ],
        ];
    }

    /**
     * Pesan validasi khusus.
     */
    public function messages(): array
    {
        return [
            'judul.required' => 'Judul dokumen wajib diisi.',

            'judul.max' => 'Judul maksimal 500 karakter.',

            'category_id.required' => 'Kategori wajib dipilih.',

            'category_id.exists' => 'Kategori tidak tersedia atau tidak aktif.',

            'program_studi_id.required' => 'Program studi wajib dipilih.',

            'program_studi_id.exists' => 'Program studi tidak tersedia atau tidak aktif.',

            'tahun_terbit.required' => 'Tahun terbit wajib diisi.',

            'tahun_terbit.between' => 'Tahun terbit tidak valid.',

            'bahasa.required' => 'Bahasa dokumen wajib dipilih.',

            'bahasa.in' => 'Pilihan bahasa tidak valid.',

            'halaman.min' => 'Jumlah halaman minimal 1.',

            'halaman.max' => 'Jumlah halaman melebihi batas.',

            // Validasi penulis

            'authors.required' => 'Minimal harus ada satu penulis.',

            'authors.min' => 'Minimal harus ada satu penulis.',

            'authors.max' => 'Maksimal hanya 20 penulis.',

            'authors.*.nama.required' => 'Nama penulis wajib diisi.',

            'authors.*.nama.max' => 'Nama penulis maksimal 200 karakter.',

            'authors.*.email.email' => 'Format email penulis tidak valid.',

            'authors.*.jenis.required' => 'Jenis penulis wajib dipilih.',

            'authors.*.jenis.in' => 'Jenis penulis tidak valid.',

            'authors.*.program_studi_id.exists' => 'Program studi penulis tidak tersedia.',

            'authors.*.peran.required' => 'Peran penulis wajib dipilih.',

            'authors.*.peran.in' => 'Peran penulis tidak valid.',

            // Validasi PDF

            'file.required' => 'File PDF wajib diunggah.',

            'file.file' => 'Berkas yang diunggah tidak valid.',

            'file.mimes' => 'Dokumen harus menggunakan format PDF.',

            'file.mimetypes' => 'Isi file harus terdeteksi sebagai PDF.',

            'file.extensions' => 'Ekstensi file harus .pdf.',

            'file.max' => 'Ukuran PDF maksimal 20 MB.',
        ];
    }

    /**
     * Nama atribut validasi.
     */
    public function attributes(): array
    {
        return [
            'judul' => 'judul dokumen',
            'abstrak' => 'abstrak',
            'kata_kunci' => 'kata kunci',
            'category_id' => 'kategori',
            'program_studi_id' => 'program studi',
            'tahun_terbit' => 'tahun terbit',
            'bahasa' => 'bahasa',
            'halaman' => 'jumlah halaman',
            'isbn_issn' => 'ISBN/ISSN',
            'penerbit' => 'penerbit',
            'volume' => 'volume',
            'nomor' => 'nomor',
            'doi' => 'DOI',
            'authors' => 'data penulis',
            'authors.*.nama' => 'nama penulis',
            'authors.*.email' => 'email penulis',
            'authors.*.nim_nip' => 'NIM/NIP penulis',
            'authors.*.jenis' => 'jenis penulis',
            'authors.*.program_studi_id' => 'program studi penulis',
            'authors.*.instansi' => 'instansi penulis',
            'authors.*.peran' => 'peran penulis',
            'file' => 'file PDF',
        ];
    }
}
