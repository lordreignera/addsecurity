<?php

namespace App\Services;

use App\Models\District;
use Illuminate\Validation\Rule;

class HomeDeliveryService
{
    public function activeDistricts()
    {
        return District::query()->active()->orderBy('name')->get();
    }

    public function validationRules(): array
    {
        return [
            'district_id' => ['required', Rule::exists('districts', 'id')->where('is_active', true)],
            'delivery_location' => ['required', 'string', 'max:255'],
            'delivery_preference' => ['required', 'in:home'],
        ];
    }

    public function applyTo(array $data): array
    {
        $data['school_id'] = null;
        $data['school_name'] = null;
        $data['learner_name'] = null;
        $data['class_level'] = null;
        $data['delivery_preference'] = 'home';

        // AddSecurity delivery rates are not configured yet, so checkout currently charges UGX 0.
        // Supplier-direct fees remain calculated separately by the checkout.
        $data['delivery_fee'] = 0;

        return $data;
    }
}
