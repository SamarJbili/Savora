@extends('layouts.admin')
@section('title', 'Edit restaurant')
@section('content')
<x-admin.page-header :title="'Edit '.$restaurant['name']" subtitle="Update the restaurant information."><a href="{{ route('admin.restaurants.index') }}" class="btn btn-outline-green"><i class="fa-solid fa-arrow-left me-1"></i> Back</a></x-admin.page-header>
@include('admin.restaurants._form', ['restaurant' => $restaurant])
@endsection
