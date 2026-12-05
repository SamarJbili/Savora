@extends('layouts.admin')
@section('title', 'Add meal')
@section('content')
<x-admin.page-header title="Add a meal" subtitle="Create a new dish for a restaurant menu."><a href="{{ route('admin.meals.index') }}" class="btn btn-outline-green"><i class="fa-solid fa-arrow-left me-1"></i> Back</a></x-admin.page-header>
@include('admin.meals._form')
@endsection
