@extends('layouts.admin')
@section('title', 'Edit meal')
@section('content')
<x-admin.page-header :title="'Edit '.$meal['name']" subtitle="Update the dish information."><a href="{{ route('admin.meals.index') }}" class="btn btn-outline-green"><i class="fa-solid fa-arrow-left me-1"></i> Back</a></x-admin.page-header>
@include('admin.meals._form', ['meal' => $meal])
@endsection
