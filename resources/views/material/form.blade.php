@csrf

<div class="mb-3">

    <label class="form-label">

        Material Category

    </label>

    <select
        name="category_id"
        class="form-select @error('category_id') is-invalid @enderror">

        <option value="">Select Category</option>

        @foreach($categories as $category)

            <option
                value="{{ $category->id }}"
                {{ old('category_id',$material->category_id ?? '') == $category->id ? 'selected' : '' }}>

                {{ $category->name }}

            </option>

        @endforeach

    </select>

    @error('category_id')

    <div class="invalid-feedback">

        {{ $message }}

    </div>

    @enderror

</div>

<div class="mb-3">

    <label class="form-label">

        Material Name

    </label>

    <input
        type="text"
        name="material_name"
        class="form-control @error('material_name') is-invalid @enderror"
        value="{{ old('material_name',$material->material_name ?? '') }}">

    @error('material_name')

    <div class="invalid-feedback">

        {{ $message }}

    </div>

    @enderror

</div>

<div class="mb-3">

    <label class="form-label">

        Opening Balance

    </label>

    <input
        type="number"
        step="0.01"
        name="opening_balance"
        class="form-control @error('opening_balance') is-invalid @enderror"
        value="{{ old('opening_balance',$material->opening_balance ?? '') }}">

    @error('opening_balance')

    <div class="invalid-feedback">

        {{ $message }}

    </div>

    @enderror

</div>

<button class="btn btn-success">

    Save

</button>

<a href="{{ route('materials.index') }}"
   class="btn btn-secondary">

    Cancel

</a>