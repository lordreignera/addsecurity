@props([
    'districts',
    'inputClass' => 'mt-1 w-full rounded-md border-[#e5e5e5] text-sm focus:border-orange-600 focus:ring-orange-600',
])

<input type="hidden" name="delivery_preference" value="home">
<div>
    <label for="district_id" class="text-sm font-bold text-slate-700">District</label>
    <select id="district_id" name="district_id" required data-delivery-district class="{{ $inputClass }}">
        <option value="">Choose your district</option>
        @foreach ($districts as $district)
            <option value="{{ $district->id }}" data-district="{{ $district->name }}" @selected((string) old('district_id') === (string) $district->id)>{{ $district->name }}</option>
        @endforeach
    </select>
    @error('district_id') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
</div>
<div class="sm:col-span-2">
    <label for="delivery_location" class="text-sm font-bold text-slate-700">Home delivery address</label>
    <textarea id="delivery_location" name="delivery_location" rows="3" required maxlength="255" placeholder="Town, neighbourhood, street, house or apartment, and a nearby landmark" class="{{ $inputClass }}">{{ old('delivery_location') }}</textarea>
    <p class="mt-1 text-xs leading-5 text-slate-500">Give enough detail for our delivery team to find your home.</p>
    @error('delivery_location') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
</div>
