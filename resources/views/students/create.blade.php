
@extends('layouts.app')

@section('title', 'Register Student')
@section('page_title', 'Register New Student')

@section('content')

<div class="container-fluid">

    <div class="row">
        <div class="col-md-10">

            <div class="card card-primary">

                <div class="card-header">
                    <h3 class="card-title">Student Registration Form</h3>
                </div>

                <form action="{{ route('students.store') }}" method="POST">

                    @csrf

                    @include('students._form')

                </form>

            </div>

        </div>
    </div>

</div>

@endsection
