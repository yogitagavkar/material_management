@extends('layouts.app')

@section('content')

<div class="card">

    <div class="card-header">

        <h4>Edit Category</h4>

    </div>

    <div class="card-body">

        <form
            action="{{ route('categories.update',$category->id) }}"
            method="POST">

            @csrf

            @method('PUT')

            @include('category.form')

        </form>

    </div>

</div>

@endsection