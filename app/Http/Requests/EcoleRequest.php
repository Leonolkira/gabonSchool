<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class EcoleRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; // Ajustez selon vos besoins d'autorisation
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        // récupère l’ID de l’école s’il existe (cas update)
        $ecoleId = $this->route('ecole'); 

        return [
            'nom_ecole' => [
                'required',
                'string',
                'max:255',
                Rule::unique('ecoles', 'nom_ecole')->ignore($ecoleId),
            ],
            'nom_principal' => 'required|string|max:255',
            'email_ecole' => [
                'required',
                'email',
                'max:255',
                Rule::unique('ecoles', 'email_ecole')->ignore($ecoleId),
            ],
            'telephone' => 'required|string|max:20',
            'adresse' => 'required|string|max:255',
            'code_postal' => 'required|string|max:10',
            'ville' => 'required|string|max:100',
            'type_ecole' => 'required|in:publique,privee,internationale,mixte',
            'status' => 'required|in:active,inactive,en_attente,suspendue',
            // ⚠️ Confirmation utile pour création mais pas toujours pour update
            'confirmation' => $this->isMethod('post') 
                ? 'required|accepted' 
                : 'sometimes|accepted',
        ];
    }

    /**
     * Get the error messages for the defined validation rules.
     */
    public function messages(): array
    {
        return [
            'nom_ecole.required' => 'Le nom de l\'école est obligatoire.',
            'nom_ecole.unique' => 'Ce nom d\'école existe déjà.',
            'nom_ecole.max' => 'Le nom de l\'école ne peut pas dépasser 255 caractères.',
            
            'nom_principal.required' => 'Le nom du principal est obligatoire.',
            'nom_principal.max' => 'Le nom du principal ne peut pas dépasser 255 caractères.',
            
            'email_ecole.required' => 'L\'email de l\'école est obligatoire.',
            'email_ecole.email' => 'Le format de l\'email est invalide.',
            'email_ecole.unique' => 'Cet email est déjà utilisé par une autre école.',
            'email_ecole.max' => 'L\'email ne peut pas dépasser 255 caractères.',
            
            'telephone.required' => 'Le téléphone est obligatoire.',
            'telephone.max' => 'Le téléphone ne peut pas dépasser 20 caractères.',
            
            'adresse.required' => 'L\'adresse est obligatoire.',
            'adresse.max' => 'L\'adresse ne peut pas dépasser 255 caractères.',
            
            'code_postal.required' => 'Le code postal est obligatoire.',
            'code_postal.max' => 'Le code postal ne peut pas dépasser 10 caractères.',
            
            'ville.required' => 'La ville est obligatoire.',
            'ville.max' => 'La ville ne peut pas dépasser 100 caractères.',
            
            'type_ecole.required' => 'Le type d\'école est obligatoire.',
            'type_ecole.in' => 'Le type d\'école sélectionné est invalide.',
            
            'status.required' => 'Le status est obligatoire.',
            'status.in' => 'Le status sélectionné est invalide.',
            
            'confirmation.required' => 'Vous devez confirmer que les informations sont exactes.',
            'confirmation.accepted' => 'Vous devez accepter la confirmation.',
        ];
    }

    /**
     * Get custom attributes for validator errors.
     */
    public function attributes(): array
    {
        return [
            'nom_ecole' => 'nom de l\'école',
            'nom_principal' => 'nom du principal',
            'email_ecole' => 'email de l\'école',
            'telephone' => 'téléphone',
            'adresse' => 'adresse',
            'code_postal' => 'code postal',
            'ville' => 'ville',
            'type_ecole' => 'type d\'école',
            'status' => 'status',
        ];
    }
}
