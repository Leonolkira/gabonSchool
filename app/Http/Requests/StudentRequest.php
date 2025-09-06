<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StudentRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        $studentId = $this->route('student') ? $this->route('student')->id : null;

        return [
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                Rule::unique('students', 'email')->ignore($studentId)
            ],
            'phone' => 'nullable|string|max:20',
            'gender' => 'required|in:Masculin,Féminin,Autre',
            'birth_date' => 'required|date|before:today',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'ecole_id' => 'required|exists:ecoles,id', // Changé de school_id vers ecole_id et référence vers ecoles
            'class_id' => 'required|exists:school_classes,id',
            'father_name' => 'nullable|string|max:255',
            'father_phone' => 'nullable|string|max:20',
            'mother_name' => 'nullable|string|max:255',
            'mother_phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:1000',
        ];
    }

    public function messages()
    {
        return [
            'first_name.required' => 'Le prénom est obligatoire.',
            'last_name.required' => 'Le nom est obligatoire.',
            'email.required' => 'L\'email est obligatoire.',
            'email.unique' => 'Cet email est déjà utilisé.',
            'gender.required' => 'Le genre est obligatoire.',
            'birth_date.required' => 'La date de naissance est obligatoire.',
            'birth_date.before' => 'La date de naissance doit être antérieure à aujourd\'hui.',
            'ecole_id.required' => 'L\'école est obligatoire.', // Mis à jour
            'ecole_id.exists' => 'L\'école sélectionnée n\'existe pas.', // Ajouté
            'class_id.required' => 'La classe est obligatoire.',
            'class_id.exists' => 'La classe sélectionnée n\'existe pas.', // Ajouté
            'photo.image' => 'Le fichier doit être une image.',
            'photo.max' => 'L\'image ne doit pas dépasser 2MB.',
        ];
    }

    protected function prepareForValidation()
    {
        // Convertir school_id en ecole_id si nécessaire (pour compatibilité avec les formulaires)
        if ($this->has('school_id') && !$this->has('ecole_id')) {
            $this->merge([
                'ecole_id' => $this->input('school_id')
            ]);
        }
        
        $this->merge([
            'full_name' => trim($this->first_name . ' ' . $this->last_name)
        ]);
    }
}