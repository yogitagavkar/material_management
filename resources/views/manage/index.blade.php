@extends('layouts.app')

@section('content')

<div class="card">

    <div class="card-header d-flex justify-content-between">

        <h4>Manage Materials</h4>

        <a href="{{ route('materials.create') }}"
           class="btn btn-primary">

            <i class="bi bi-plus-circle"></i>

            Add Material

        </a>

    </div>

    <div class="card-body">

        <table class="table table-bordered table-striped table-hover">

            <thead class="table-dark">

            <tr>

                <th>#</th>

                <th>Category</th>

                <th>Material</th>

                <th class="text-end">Opening Balance</th>

                <th class="text-end">Current Balance</th>

                <th width="180">Action</th>

            </tr>

            </thead>

            <tbody>

            @forelse($materials as $material)

                <tr>

                    <td>{{ $loop->iteration }}</td>

                    <td>{{ $material->category->name }}</td>

                    <td>{{ $material->material_name }}</td>

                    <td class="text-end">

                        {{ number_format($material->opening_balance,2) }}

                    </td>

                    <td class="text-end">

                        {{ number_format($material->current_balance,2) }}

                    </td>

                    <td>

                        <a href="{{ route('materials.edit',$material->id) }}"
                           class="btn btn-warning btn-sm">

                            Edit

                        </a>

                        <form
                            action="{{ route('materials.destroy',$material->id) }}"
                            method="POST"
                            class="d-inline">

                            @csrf
                            @method('DELETE')

                            <button
                                onclick="return confirm('Are you sure?')"
                                class="btn btn-danger btn-sm">

                                Delete

                            </button>

                        </form>

                    </td>

                </tr>

            @empty

                <tr>

                    <td colspan="6" class="text-center">

                        No Materials Found

                    </td>

                </tr>

            @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection