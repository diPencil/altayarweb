<?php

namespace App\Http\Requests;

use App\Rules\FileTypeValidate;
use App\Support\CurrencyCatalog;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ListingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $requiresOfferValues = fn () => in_array($this->input('offer_type'), ['stay_pay', 'day_bundle'], true);

        return [
            'title' => ['required', 'string', 'max:255'],
            'title_ar' => ['nullable', 'string', 'max:255'],
            'listing_type_id' => ['required', 'exists:listing_types,id,status,1'],
            'summary' => ['nullable', 'string', 'max:255'],
            'summary_ar' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'description_ar' => ['nullable', 'string'],
            'city' => ['nullable', 'string', 'max:120'],
            'country' => ['nullable', 'string', 'max:120'],
            'address' => ['nullable', 'string', 'max:255'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'available_times' => ['nullable', 'string'],
            'facilities' => ['nullable', 'string'],
            'facilities_ar' => ['nullable', 'string'],
            'includes' => ['nullable', 'string'],
            'includes_ar' => ['nullable', 'string'],
            'excludes' => ['nullable', 'string'],
            'excludes_ar' => ['nullable', 'string'],
            'price' => ['nullable', 'numeric', 'min:0'],
            'currency' => ['required', Rule::in(CurrencyCatalog::codes())],
            'discount' => ['nullable', 'numeric', 'min:0', 'lte:price'],
            'offer_type' => ['nullable', Rule::in(['stay_pay', 'day_bundle', 'custom'])],
            'offer_first_value' => [Rule::requiredIf($requiresOfferValues), 'nullable', 'integer', 'min:1'],
            'offer_second_value' => [Rule::requiredIf($requiresOfferValues), 'nullable', 'integer', 'min:1'],
            'offer_text' => [Rule::requiredIf(fn () => $this->input('offer_type') === 'custom'), 'nullable', 'string', 'max:255'],
            'status' => ['nullable', Rule::in([0, 1, '0', '1'])],
            'image' => ['nullable', 'image', new FileTypeValidate(['jpg', 'jpeg', 'png', 'webp'])],
            'image_url' => [
                'nullable',
                'url',
                'max:2048',
                function ($attribute, $value, $fail) {
                    if (strtolower((string) parse_url($value, PHP_URL_SCHEME)) !== 'https') {
                        $fail(__('The image link must use HTTPS.'));
                    }
                },
            ],
        ];
    }
}
