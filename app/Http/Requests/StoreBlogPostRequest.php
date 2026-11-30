<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreBlogPostRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => [
                'required',
                'string',
                'max:255',
            ],

            'excerpt' => [
                'nullable',
                'string',
                'max:500',
            ],
            'content' => [
                'required',
                'string',
                'min:20',
            ],
            'featured_image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],
            'featured_image_alt' => [
                'nullable',
                'string',
                'max:255',
            ],
            'status' => [
                'required',
                Rule::in([
                    'draft',
                    'published'
                ]),
            ],
            'seo_title' => [
                'nullable',
                'string',
                'max:60',
            ],
            'seo_description' => [
                'nullable',
                'string',
                'max:60',
            ],
        ];
    }

    public function attributes(): array 
    {
        return [
            'title' => 'titulo',
            'excerpt' => 'extracto',
            'content' => 'contenido',
            'featured_image' => 'imagen destacada',
            'featured_image_alt' => 'texto alternativo',
            'status' => 'estado',
            'seo_title' => 'título SEO',
            'seo_description' => 'descripción SEO',
        ];
    }
}
