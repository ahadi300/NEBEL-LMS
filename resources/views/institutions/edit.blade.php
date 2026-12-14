
@extends('layouts.app')

@section('title', 'Edit Institution | NEBEL LMS')
@section('page_title', 'Edit Institution')

@section('content')

<div class="card card-warning">

    <div class="card-header">
        <h3 class="card-title">Update Institution Information</h3>
    </div>

    <form action="{{ route('institutions.update', $institution->id) }}"
          method="POST">

        @csrf
        @method('PUT')

        <div class="card-body">

            @if($errors->any())
                <div class="alert alert-danger">
                    Tafadhali rekebisha taarifa zenye makosa.
                </div>
            @endif

            @include('institutions._form')

        </div>

    </form>

</div>

@endsection
