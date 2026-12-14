
@extends('layouts.app')

@section('title', 'Add Instructor')

@section('content')

<div class="container-fluid">

    <div class="row">
        <div class="col-md-8">

            <div class="card card-primary">

                <div class="card-header">
                    <h3 class="card-title">Register New Instructor</h3>
                </div>

                <form action="{{ route('instructors.store') }}" method="POST">

                    @csrf

                    <div class="card-body">

                        @include('instructors._form')

                    </div>

                    <div class="card-footer">

                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Save Instructor
                        </button>

                        <a href="{{ route('instructors.index') }}"
                           class="btn btn-secondary">
                            Cancel
                        </a>

                    </div>

                </form>

            </div>

        </div>
    </div>

</div>

@endsection
