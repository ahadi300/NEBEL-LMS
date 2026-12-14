@extends('layouts.app')

@section('title', 'Edit Lesson')
@section('page_title', 'Edit Lesson')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-10">

            <div class="card card-warning">
                <div class="card-header">
                    <h3 class="card-title">Update Lesson Information</h3>
                </div>

                <form action="{{ route('lessons.update', $lesson->id) }}"
                      method="POST">

                    @csrf
                    @method('PUT')

                    <div class="card-body">

                        @include('lessons._form')

                    </div>

                    <div class="card-footer">
                        <button type="submit" class="btn btn-warning">
                            <i class="fas fa-save"></i> Update Lesson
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
