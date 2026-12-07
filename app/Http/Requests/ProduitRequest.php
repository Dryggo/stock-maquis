<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class ProduitRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'nom' => 'required|string|max:150',
            'prix' => 'required|integer|min:0',
            'description' => 'nullable|string',
            'stock' => 'required|integer|min:0',
            'stock_alerte' => 'required|integer|min:0',
            'categorie_id' => 'required|exists:categories,id',
        ];
    }
    public function messages(): array
    {
        return [
            'nom.required' => 'Le nom est obligatoire',
            'nom.max' => 'Le nom ne doit pas dépasser 100 caractères.',
            'prix.required' => 'Le prix est obligatoire',
            'prix.min' => 'Le prix ne peut pas être négatif.',
            'stock.required' => 'Le stock est obligatoire',
            'stock.min' => 'Le stock ne peut pas être négatif.',
            'stock_alerte.required' => 'Le stock d\'alerte est obligatoire',
            'stock_alerte.min' => 'Le stock d\'alerte ne peut pas être négatif.',
            'categorie_id.exists' => 'Cette catégorie n\'existe pas.',
        ];
    }
}
