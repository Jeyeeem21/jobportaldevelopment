@extends('layouts.employer')

@section('title', 'Company Profile')
@section('page_title', 'Company Profile')

@section('content')
<form
    action="{{ route('employer.company.save') }}"
    method="POST"
    enctype="multipart/form-data"
    x-data="{
        logoPreview: '{{ $company?->logo ? asset('storage/'.$company->logo) : '' }}',
        coverPreview: '{{ $company?->cover_image ? asset('storage/'.$company->cover_image) : '' }}',
        removeLogo: false,
        removeCover: false
    }"
>
    @csrf
    @method('PUT')

    <input type="hidden" name="remove_logo" :value="removeLogo ? 1 : 0">
    <input type="hidden" name="remove_cover_image" :value="removeCover ? 1 : 0">

    <div class="grid gap-7 xl:grid-cols-[minmax(0,1fr)_340px]">
        <div class="space-y-7">
            <section class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
                <div class="relative h-48 bg-gradient-to-br from-navy-950 to-brand-800">
                    <template x-if="coverPreview">
                        <img :src="coverPreview" class="h-full w-full object-cover">
                    </template>

                    <label class="absolute right-4 top-4 inline-flex cursor-pointer items-center gap-2 rounded-xl bg-white/90 px-4 py-2 text-sm font-bold text-slate-700 shadow-lg">
                        <i data-lucide="image-plus" class="size-4"></i> Cover Image
                        <input type="file" name="cover_image" accept="image/*" class="hidden" @change="coverPreview = URL.createObjectURL($event.target.files[0]); removeCover = false">
                    </label>

                    <button type="button" @click="coverPreview = ''; removeCover = true" class="absolute right-4 bottom-4 rounded-xl bg-rose-500 px-4 py-2 text-sm font-bold text-white">Remove Cover</button>
                </div>

                <div class="relative px-7 pb-7 pt-16">
                    <div class="absolute -top-14 left-7">
                        <div class="grid size-28 place-items-center overflow-hidden rounded-[2rem] border-4 border-white bg-brand-50 shadow-xl">
                            <template x-if="logoPreview"><img :src="logoPreview" class="h-full w-full object-cover"></template>
                            <template x-if="!logoPreview"><i data-lucide="building-2" class="size-12 text-brand-600"></i></template>
                        </div>
                    </div>

                    <div class="flex flex-wrap gap-3">
                        <label class="inline-flex cursor-pointer items-center gap-2 rounded-xl bg-brand-50 px-4 py-2 text-sm font-bold text-brand-700">
                            <i data-lucide="upload" class="size-4"></i> Upload Logo
                            <input type="file" name="logo" accept="image/*" class="hidden" @change="logoPreview = URL.createObjectURL($event.target.files[0]); removeLogo = false">
                        </label>
                        <button type="button" @click="logoPreview = ''; removeLogo = true" class="rounded-xl bg-rose-50 px-4 py-2 text-sm font-bold text-rose-600">Remove Logo</button>
                    </div>
                </div>
            </section>

            <section class="rounded-3xl border border-slate-200 bg-white p-7 shadow-sm">
                <h2 class="font-display text-2xl font-extrabold">Company Information</h2>

                <div class="mt-7 grid gap-5 sm:grid-cols-2">
                    <div class="sm:col-span-2">
                        <label class="mb-2 block text-sm font-bold">Company Name</label>
                        <input name="name" value="{{ old('name', $company?->name) }}" required class="min-h-13 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 text-sm">
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-bold">Industry</label>
                        <select name="industry_id" class="min-h-13 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 text-sm">
                            <option value="">Select industry</option>
                            @foreach ($industries as $industry)
                                <option value="{{ $industry->id }}" @selected((string) old('industry_id', $company?->industry_id) === (string) $industry->id)>{{ $industry->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-bold">Company Size</label>
                        <select name="company_size_id" class="min-h-13 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 text-sm">
                            <option value="">Select company size</option>
                            @foreach ($companySizes as $size)
                                <option value="{{ $size->id }}" @selected((string) old('company_size_id', $company?->company_size_id) === (string) $size->id)>{{ $size->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-bold">Company Email</label>
                        <input type="email" name="email" value="{{ old('email', $company?->email) }}" class="min-h-13 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 text-sm">
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-bold">Phone</label>
                        <input name="phone" value="{{ old('phone', $company?->phone) }}" class="min-h-13 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 text-sm">
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-bold">Website</label>
                        <input type="url" name="website" value="{{ old('website', $company?->website) }}" placeholder="https://example.com" class="min-h-13 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 text-sm">
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-bold">Founded Year</label>
                        <input type="number" name="founded_year" value="{{ old('founded_year', $company?->founded_year) }}" class="min-h-13 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 text-sm">
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-bold">Registration Number</label>
                        <input name="registration_number" value="{{ old('registration_number', $company?->registration_number) }}" class="min-h-13 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 text-sm">
                    </div>

                    <!-- <div>
                        <label class="mb-2 block text-sm font-bold">Country</label>
                        <select name="country_id" class="min-h-13 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 text-sm">
                            <option value="">Select country</option>
                            @foreach ($countries as $country)
                                <option value="{{ $country->id }}" @selected((string) old('country_id', $company?->country_id) === (string) $country->id)>{{ $country->name }}</option>
                            @endforeach
                        </select>
                    </div> -->

                    <!-- <div>
                        <label class="mb-2 block text-sm font-bold">City</label>
                        <select name="city_id" class="min-h-13 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 text-sm">
                            <option value="">Select city</option>
                            @foreach ($cities as $city)
                                <option value="{{ $city->id }}" @selected((string) old('city_id', $company?->city_id) === (string) $city->id)>{{ $city->name }}</option>
                            @endforeach
                        </select>
                    </div> -->

                    <div class="sm:col-span-2">
                        <label class="mb-2 block text-sm font-bold">Address</label>
                        <textarea name="address" rows="3" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm">{{ old('address', $company?->address) }}</textarea>
                    </div>

                    <div class="sm:col-span-2">
                        <label class="mb-2 block text-sm font-bold">Company Description</label>
                        <textarea name="description" rows="8" required class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm">{{ old('description', $company?->description) }}</textarea>
                    </div>
                </div>
            </section>
        </div>

        <aside>
            <div class="sticky top-28 space-y-5">
                <section class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                    <h2 class="font-display text-xl font-extrabold">Employer Information</h2>

                    <div class="mt-5 space-y-4">
                        <div>
                            <label class="mb-2 block text-sm font-bold">Your Position</label>
                            <input name="position" value="{{ old('position', $profile?->position) }}" required class="min-h-12 w-full rounded-xl border border-slate-200 bg-slate-50 px-3 text-sm">
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-bold">Department</label>
                            <input name="department" value="{{ old('department', $profile?->department) }}" class="min-h-12 w-full rounded-xl border border-slate-200 bg-slate-50 px-3 text-sm">
                        </div>
                    </div>
                </section>

                @if ($company)
                    <section class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                        <h2 class="font-display text-xl font-extrabold">Verification</h2>
                        <span class="mt-4 inline-flex rounded-full bg-brand-50 px-3 py-1 text-xs font-bold capitalize text-brand-700">{{ $company->verification_status }}</span>
                        <p class="mt-3 text-sm leading-7 text-slate-500">Company verification is reviewed by the administrator.</p>
                    </section>
                @endif

                <button class="flex min-h-14 w-full items-center justify-center gap-2 rounded-2xl bg-gradient-to-r from-brand-600 to-fuchsia-600 px-6 text-sm font-extrabold text-white shadow-xl">
                    <i data-lucide="save" class="size-5"></i>
                    Save Company Profile
                </button>
            </div>
        </aside>
    </div>
</form>
@endsection
