@extends('layouts.app')

@section('content')

<div class="card">

    <div class="card-header">

        <h4>Add Category</h4>

    </div>

    <div class="card-body">

        <form
            action="{{ route('categories.store') }}"
            method="POST">

            @include('category.form')

        </form>

    </div>

</div>

@endsection