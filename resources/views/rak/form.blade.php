@php
    $isEditing = isset($rack) && $rack !== null;
@endphp

<form
    method="POST"
    action="{{ $isEditing
        ? route('gudang.rak.update', $rack)
        : route('gudang.rak.store') }}"
>

    @csrf

    @if($isEditing)
        @method('PUT')
    @endif


    <div class="rack-form-grid">

        {{-- KODE RAK --}}
        <div class="rack-form-field">

            <label for="rack_code">
                Kode Rak *
            </label>

            <input
                type="text"
                id="rack_code"
                name="code"
                value="{{ old('code', $rack->code ?? '') }}"
                placeholder="Contoh: A1 atau RH12"
                maxlength="50"
                required
            >

            @error('code')
                <div class="rack-field-error">
                    {{ $message }}
                </div>
            @enderror

        </div>


        {{-- NAMA RAK --}}
        <div class="rack-form-field">

            <label for="rack_name">
                Nama Rak *
            </label>

            <input
                type="text"
                id="rack_name"
                name="name"
                value="{{ old('name', $rack->name ?? '') }}"
                placeholder="Contoh: Rak A1"
                maxlength="100"
                required
            >

            @error('name')
                <div class="rack-field-error">
                    {{ $message }}
                </div>
            @enderror

        </div>


        {{-- AREA --}}
        <div class="rack-form-field">

            <label for="rack_location">
                Area Penyimpanan *
            </label>

            <select
                id="rack_location"
                name="location_id"
                required
            >

                <option value="">
                    -- Pilih Area --
                </option>

                @foreach($locations as $location)

                    <option
                        value="{{ $location->id }}"
                        @selected(
                            old('location_id', $rack->location_id ?? '') == $location->id
                        )
                    >

                        {{ $location->name }}

                    </option>

                @endforeach

            </select>

            @error('location_id')
                <div class="rack-field-error">
                    {{ $message }}
                </div>
            @enderror

        </div>


        {{-- KETERANGAN --}}
        <div class="rack-form-field">

            <label for="rack_description">
                Keterangan
            </label>

            <input
                type="text"
                id="rack_description"
                name="description"
                value="{{ old('description', $rack->description ?? '') }}"
                placeholder="Keterangan rak (opsional)"
            >

            @error('description')
                <div class="rack-field-error">
                    {{ $message }}
                </div>
            @enderror

        </div>

    </div>


    {{-- TOMBOL --}}
    <div class="rack-modal-footer">

        <button
            type="button"
            class="rack-btn-cancel"
            data-close-rack-modal
        >
            Batal
        </button>

        <button
            type="submit"
            class="rack-btn-save"
        >

            {{ $isEditing ? 'Simpan Perubahan' : 'Simpan' }}

        </button>

    </div>

</form>
