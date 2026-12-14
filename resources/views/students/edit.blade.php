
@extends('layouts.app')

@section('title', 'Edit Student')
@section('page_title', 'Edit Student')

@section('content')

<div class="container-fluid">

    <div class="row">
        <div class="col-md-10">

            <div class="card card-warning">

                <div class="card-header">
                    <h3 class="card-title">Update Student Information</h3>
                </div>

                <form action="{{ route('students.update', $student->id) }}" method="POST">

                    @csrf
                    @method('PUT')

                    @include('students._form')

                </form>

            </div>

        </div>
    </div>

</div>

@endsection
