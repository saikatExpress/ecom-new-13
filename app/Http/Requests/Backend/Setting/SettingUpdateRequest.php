<?php

namespace App\Http\Requests\Backend\Setting;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SettingUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $id = $this->route('id');

        return [
            'group_name'      => ['required', 'string', 'max:100'],
            'setting_key'     => ['required', 'string', 'max:150', Rule::unique('settings', 'setting_key')->ignore($id)],
            'label'           => ['required', 'string', 'max:255', Rule::unique('settings', 'label')->ignore($id)],
            'value'           => ['nullable'],
            'type'            => ['required', 'string', 'in:string,number,boolean,email,textarea,image,color,select,dropdown,url'],
            'description'     => ['nullable', 'string'],
            'options'         => [
                'nullable',
                'array',
                function ($attribute, $value, $fail) {
                    if ($this->has('options') && in_array($this->input('type'), ['dropdown', 'select'], true) && empty($value)) {
                        $fail('Please add at least one dropdown option.');
                    }
                },
            ],
            'options.*.label' => ['required_with:options', 'string', 'max:255'],
            'options.*.value' => ['required_with:options', 'string', 'max:255'],
            'autoload'        => ['nullable', 'boolean'],
        ];
    }
}
