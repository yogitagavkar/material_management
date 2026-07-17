@extends('layouts.app')

@section('content')

<div class="card">

    <div class="card-header">

        <h4>Edit Material</h4>

    </div>

    <div class="card-body">

        <form
            action="{{ route('materials.update',$material->id) }}"
            method="POST">

            @csrf

            @method('PUT')

            @include('material.form')

        </form>

    </div>

</div>

@endsection