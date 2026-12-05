@extends('layouts.admin')
@section('title', 'Add restaurant')
@section('content')
<x-admin.page-header title="Add a restaurant" subtitle="Fill in the information below."><a href="{{ route('admin.restaurants.index') }}" class="btn btn-outline-green"><i class="fa-solid fa-arrow-left me-1"></i> Back</a></x-admin.page-header>
@include('admin.restaurants._form')
@endsection
