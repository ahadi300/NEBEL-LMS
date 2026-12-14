@extends('layouts.app')

@section('title', 'Create Lesson')
@section('page_title', 'Create New Lesson')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-10">

            <div class="card card-primary">
                <div class="card-header">
                    <h3 class="card-title">Lesson Information</h3>
                </div>

                <form action="{{ route('lessons.store') }}" method="POST">
                    @csrf

                    <div class="card-body">

                        @include('lessons._form')

                    </div>

                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Save Lesson
                        </button>

                        <a href="{{ route('lessons.index') }}"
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
