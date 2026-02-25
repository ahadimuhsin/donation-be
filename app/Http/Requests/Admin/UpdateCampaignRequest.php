<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCampaignRequest extends FormRequest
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
           'title'  => ['required', 'unique:campaigns,title,'.$this->campaign->id],
           'image' => ['nullable', 'image','mimes:jpeg,jpg,png','max:2000'],
           'category_id' => ["required", "exists:categories,id"],
            'target_donation' => ["required", "numeric"],
            'max_date' => ["required", "date"],
            'description' => ["required"],
        ];
    }
}
