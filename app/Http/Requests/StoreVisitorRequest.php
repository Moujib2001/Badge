<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreVisitorRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            // Informations personnelles
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'phone' => 'required|string|max:30',
            'email' => 'required|email|unique:visitors,email',
            'country' => 'required|string|max:100',
            'city' => 'required|string|max:100',
            
            // Informations professionnelles
            'visitor_type' => 'required|string|max:255',
            'position' => 'required|string|max:255',
            'company_name' => 'required|string|max:255',
            'website' => 'nullable|url|max:255',
            'company_size' => 'nullable|string|max:50',
            'sector' => 'required|string|max:255',
            
            // Intérêts et préférences
            'visit_reason' => 'required|array|min:1',
            'visit_reason.*' => 'string',
            'products_services' => 'nullable|array',
            'products_services.*' => 'string',
            'how_heard' => 'required|string|max:255',
            'terms' => 'accepted',
        ];
    }

    public function messages(): array
    {
        return [
            'first_name.required' => 'Le prénom est obligatoire.',
            'last_name.required' => 'Le nom est obligatoire.',
            'email.required' => 'L\'email est obligatoire.',
            'email.email' => 'L\'email doit être valide.',
            'email.unique' => 'Cet email est déjà enregistré.',
            'phone.required' => 'Le téléphone est obligatoire.',
            'country.required' => 'Le pays est obligatoire.',
            'city.required' => 'La ville est obligatoire.',
            'visitor_type.required' => 'Le type de visiteur est obligatoire.',
            'position.required' => 'La fonction/position est obligatoire.',
            'company_name.required' => 'Le nom de l\'entreprise est obligatoire.',
            'sector.required' => 'Le secteur d\'activité est obligatoire.',
            'visit_reason.required' => 'Veuillez sélectionner au moins une raison de visite.',
            'how_heard.required' => 'Ce champ est obligatoire.',
            'terms.accepted' => 'Vous devez accepter les termes et conditions.',
        ];
    }
}