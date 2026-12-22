<?php

namespace App\Http\Requests\Api\V1;

// use Illuminate\Foundation\Http\FormRequest;
use App\Permissions\V1\Abilities;
use Illuminate\Foundation\Http\FormRequest;

class UpdateWordRequest extends FormRequest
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
        $rules = [
            'data.attributes.de' => 'sometimes|string',
            'data.attributes.ru' => 'sometimes|string',
            'data.attributes.words_capital' => 'sometimes|integer|min:1|max:14',
            'data.attributes.level_id' => 'sometimes|integer|min:1|max:5',
        ];

        return $rules;
    }
    
    public function mappedAttributes(array $otherAttributes = [])
    {
        $attributeMap = array_merge([
            'data.attributes.de' => 'DE',
            'data.attributes.ru' => 'RU',
            'data.attributes.level_id' => 'level_id',
            'data.attributes.words_capital' => 'words_capital',
        ], $otherAttributes);

        $attributesToUpdate = [];
        foreach ($attributeMap as $key => $attribute) {
            if ($this->has($key)) {
                $attributesToUpdate[$attribute] = $this->input($key);
            }
        }
        
        return $attributesToUpdate;
    }
}
