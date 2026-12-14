@extends('layouts.app')

@section('title', 'Create Course')
@section('page_title', 'Create New Course')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-10">

            <div class="card card-primary">
                <div class="card-header">
                    <h3 class="card-title">Course Information</h3>
                </div>

                <form action="{{ route('courses.store') }}"
                      method="POST"
                      enctype="multipart/form-data">

                    @csrf

                    <div class="card-body">

                        @include('courses._form')

                    </div>

                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Save Course
                        </button>

                        <a href="{{ route('courses.index') }}"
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