@extends('layouts.app')

@section('content')

<div class="card">

    <div class="card-header">

        <h4>

            Material Inward / Outward

        </h4>

    </div>

    <div class="card-body">

        @if ($errors->any())

            <div class="alert alert-danger">

                <ul class="mb-0">

                    @foreach($errors->all() as $error)

                        <li>{{ $error }}</li>

                    @endforeach

                </ul>

            </div>

        @endif

        <form
            action="{{ route('transactions.store') }}"
            method="POST">

            @csrf

            <div class="mb-3">

                <label class="form-label">

                    Material Category

                </label>

                <select
                    id="category"
                    class="form-select"
                    required>

                    <option value="">

                        Select Category

                    </option>

                    @foreach($categories as $category)

                        <option value="{{ $category->id }}">

                            {{ $category->name }}

                        </option>

                    @endforeach

                </select>

            </div>

            <div class="mb-3">

                <label class="form-label">

                    Material Name

                </label>

                <select
                    name="material_id"
                    id="material"
                    class="form-select"
                    required>

                    <option value="">

                        Select Material

                    </option>

                </select>

            </div>

            <div class="mb-3">

                <label class="form-label">

                    Transaction Date

                </label>

                <input
                    type="date"
                    name="transaction_date"
                    class="form-control"
                    value="{{ old('transaction_date',date('Y-m-d')) }}"
                    required>

            </div>
            <div class="mb-3">
                <label class="form-label">
                    Transaction Type
                </label>

                <select
                    name="transaction_type"
                    class="form-select"
                    required>

                    <option value="">Select Transaction Type</option>
                    <option value="INWARD">Inward</option>
                    <option value="OUTWARD">Outward</option>

                </select>
            </div>

            <div class="mb-3">

                <label class="form-label">
                    Quantity
                </label>

                <input
                    type="number"
                    step="0.01"
                    min="0.01"
                    name="quantity"
                    class="form-control"
                    placeholder="Enter Quantity"
                    required>

            </div>

            <button
                class="btn btn-success">

                Save Transaction

            </button>

        </form>

    </div>

</div>

@endsection

@push('scripts')
<script>

const materialUrl =
"{{ url('/materials-by-category') }}";

</script>

<script>

$(document).ready(function(){

    $('#category').change(function(){

        let categoryId = $(this).val();

        $('#material').html(
            '<option>Loading...</option>'
        );

        $.ajax({

            url: materialUrl + '/' + categoryId,

            type:'GET',

            success:function(response){

                let option='<option value="">Select Material</option>';

                $.each(response,function(index,item){

                    option +=
                        '<option value="'+item.id+'">'+
                        item.material_name+
                        '</option>';

                });

                $('#material').html(option);

            }

        });

    });

});

</script>

@endpush