@extends('layouts.app')

@section('content')

<div class="card">

    <div class="card-header">

        <h4>Add Material</h4>

    </div>

    <div class="card-body">

        <form
            action="{{ route('materials.store') }}"
            method="POST">

            @include('material.form')

        </form>

    </div>

</div>

@endsection