<?php

namespace App\Http\Requests;

use App\Enums\OfferContinent;
use App\Enums\OfferMediaType;
use App\Enums\OfferScope;
use App\Enums\OfferStatus;
use App\Support\YouTubeVideo;
use Closure;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SaveOfferRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        $offer = $this->route('offer');

        return [
            'title' => ['required', 'string', 'max:150'],
            'description' => ['required', 'string', 'max:350'],

            'media_type' => [
                'required', 'string',
                Rule::in(array_column(OfferMediaType::cases(), 'value')),
            ],

            'scope' => [
                'required', 'string',
                Rule::in(array_column(OfferScope::cases(), 'value')),
            ],

            'continent' => [
                'exclude_unless:scope,international',
                'required', 'string',
                Rule::in(array_column(OfferContinent::cases(), 'value')),
            ],

            'image' => [
                'exclude_unless:media_type,image',
                $offer?->image_path ? 'nullable' : 'required',
                'image', 'mimes:jpg,jpeg,png,webp', 'max:5120',
            ],

            'youtube_url' => [
                'exclude_unless:media_type,youtube',
                'bail', 'required', 'string', 'max:2048',
                function (string $attribute, mixed $value, Closure $fail): void {
                    if (YouTubeVideo::idFromUrl($value) === null) {
                        $fail('Pega un enlace HTTPS válido a un video de YouTube.');
                    }
                },
            ],

            'expires_on' => ['required', 'date_format:Y-m-d'],

            'status' => [
                'required', 'string',
                Rule::in(array_column(OfferStatus::cases(), 'value')),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'required' => 'El campo :attribute es obligatorio.',
            'string' => 'El campo :attribute debe ser texto.',
            'max.string' => 'El campo :attribute no debe superar los :max caracteres.',
            'in' => 'Selecciona un valor válido para :attribute.',
            'image.required' => 'Sube una imagen para esta oferta.',
            'image.image' => 'El archivo debe ser una imagen válida.',
            'image.mimes' => 'La imagen debe ser JPG, PNG o WebP.',
            'image.max' => 'La imagen no debe pesar más de 5 MB.',
            'image.uploaded' => 'No se pudo cargar la imagen. Revisa su tamaño.',
            'expires_on.date_format' => 'Selecciona una fecha de vigencia válida.',
        ];
    }

    public function attributes(): array
    {
        return [
            'title' => 'título',
            'description' => 'descripción',
            'media_type' => 'tipo de contenido',
            'scope' => 'alcance',
            'continent' => 'continente',
            'image' => 'imagen',
            'youtube_url' => 'enlace de YouTube',
            'expires_on' => 'fecha de vigencia',
            'status' => 'estado de publicación',
        ];
    }
}