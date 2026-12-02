@php($value = fn ($field) => $quick ? null : old($field, $company?->{$field}))

<div class="grid items-start gap-5 {{ $quick ? '' : '2xl:grid-cols-[minmax(0,3fr)_minmax(0,2fr)]' }}">
    <x-admin.detail-card title="Company Profile" icon="building-2">
        <div class="grid gap-4">
            <x-admin.company-input name="name" label="Company name" :value="$value('name')"
                :input-id="$quick ? 'quick_company_name' : null" maxlength="255" autocomplete="organization" required />
            <div class="grid gap-4 sm:grid-cols-2">
                <x-admin.company-input name="industry_id" label="Industry" :options="$industries" :value="$value('industry_id')" />
                <x-admin.company-input name="company_size_id" label="Company size" :options="$sizes" :value="$value('company_size_id')" />
                <x-admin.company-input name="founded_year" label="Year founded" type="number"
                    :value="$value('founded_year')" min="1800" :max="now()->year" />
                <x-admin.company-input name="registration_number" label="Registration number"
                    :value="$value('registration_number')" maxlength="100" />
            </div>
            <x-admin.company-input name="description" label="About the company" :value="$value('description')"
                type="textarea" rows="4" maxlength="10000" />
        </div>
    </x-admin.detail-card>

    <div class="grid gap-5 {{ $quick ? '' : 'lg:grid-cols-2 2xl:grid-cols-1' }}">
        <x-admin.detail-card title="Contact and Website" icon="contact-round">
            <div class="grid gap-4 sm:grid-cols-2">
                <x-admin.company-input name="email" label="Company email" type="email" :value="$value('email')"
                    maxlength="255" autocomplete="email" />
                <x-admin.company-input name="phone" label="Phone number" type="tel" :value="$value('phone')"
                    maxlength="50" autocomplete="tel" />
            </div>
            <div class="mt-4">
                <x-admin.company-input name="website" label="Website" type="url" :value="$value('website')"
                    maxlength="255" placeholder="https://example.com" autocomplete="url" />
            </div>
        </x-admin.detail-card>

        <x-admin.detail-card title="Office Address" icon="map-pin">
            <div class="grid gap-4">
                <x-admin.company-input name="address" label="Business address" type="textarea" :value="$value('address')"
                    maxlength="1000" rows="3" autocomplete="street-address" />
                <x-admin.company-input name="postal_code" label="Postal code" :value="$value('postal_code')"
                    maxlength="20" autocomplete="postal-code" />
            </div>
        </x-admin.detail-card>
    </div>
</div>
