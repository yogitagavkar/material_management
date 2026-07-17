@csrf
@if ($errors->any())

<div class="alert alert-danger">

    <ul class="mb-0">

        @foreach ($errors->all() as $error)

            <li>{{ $error }}</li>

        @endforeach

    </ul>

</div>

@endif
<div class="mb-3">

    <label class="form-label">

        Category Name

    </label>

    <input
        type="text"
        name="name"
        class="form-control @error('name') is-invalid @enderror"
        value="{{ old('name', $category->name ?? '') }}"
        placeholder="Enter Category Name">

    @error('name')

        <div class="invalid-feedback">

            {{ $message }}

        </div>

    @enderror

</div>

<button class="btn btn-success">

    Save

</button>

<a href="{{ route('categories.index') }}"
   class="btn btn-secondary">

    Cancel

</a>