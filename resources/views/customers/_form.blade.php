<label>
    Nama *
    <input type="text" name="name" value="{{ old('name', $customer->name ?? '') }}"
           @error('name') aria-invalid="true" @enderror>
    @error('name') <small>{{ $message }}</small> @enderror
</label>

<label>
    Telepon
    <input type="text" name="phone" value="{{ old('phone', $customer->phone ?? '') }}"
           @error('phone') aria-invalid="true" @enderror>
    @error('phone') <small>{{ $message }}</small> @enderror
</label>

<label>
    Alamat
    <textarea name="address">{{ old('address', $customer->address ?? '') }}</textarea>
    @error('address') <small>{{ $message }}</small> @enderror
</label>
