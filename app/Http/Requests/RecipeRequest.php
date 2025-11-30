<?php

namespace App\Http\Requests;

use App\Models\Recipe;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RecipeRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        $user = $this->user();

        if (! $user) {
            return false;
        }

        if ($this->isMethod('post')) {
            return $user->can('create', Recipe::class);
        }

        $recipe = $this->route('recipe');

        return $recipe ? $user->can('update', $recipe) : false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $recipe = $this->route('recipe');

        return [
            'title' => ['required', 'string', 'max:150'],
            'slug' => [
                'nullable',
                'string',
                'max:180',
                Rule::unique('recipes', 'slug')->ignore($recipe?->id),
            ],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'summary' => ['nullable', 'string'],
            'difficulty' => ['required', Rule::in(['easy', 'medium', 'hard'])],
            'prep_time_minutes' => ['nullable', 'integer', 'min:0', 'max:720'],
            'cook_time_minutes' => ['nullable', 'integer', 'min:0', 'max:720'],
            'additional_time_minutes' => ['nullable', 'integer', 'min:0', 'max:720'],
            'servings' => ['required', 'integer', 'min:1', 'max:24'],
            'calories_per_serving' => ['nullable', 'integer', 'min:1', 'max:5000'],
            'cover_image' => [
                $this->isMethod('post') ? 'required' : 'nullable',
                'image',
                'max:2048',
            ],
            'ingredients' => ['required', 'string', 'min:10'],
            'instructions' => ['required', 'string', 'min:10'],
            'tips' => ['nullable', 'string'],
            'is_published' => ['nullable', 'boolean'],
            'published_at' => [
                Rule::requiredIf(fn () => (bool) $this->boolean('is_published')),
                'nullable',
                'date',
            ],
            'category_ids' => ['required', 'array', 'min:1'],
            'category_ids.*' => ['integer', Rule::exists('categories', 'id')],
        ];
    }
}
