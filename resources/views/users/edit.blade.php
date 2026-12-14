
@extends('layouts.app')

@section('title', 'Edit User')

@section('content')

<div class="row">
    <div class="col-md-10 mx-auto">

        <div class="card card-warning">

            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-user-edit"></i>
                    Edit User: {{ $user->name }}
                </h3>
            </div>

            <form action="{{ route('users.update', $user->id) }}"
                  method="POST">

                @csrf
                @method('PUT')

                @include('users._form')

            </form>

        </div>

    </div>
</div>

@endsection
