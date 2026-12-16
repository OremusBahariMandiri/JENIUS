@extends('layouts.app')
@section('title', 'Add Formula Template')

@section('content')
@include('master.epda_formula._form', ['mode' => 'create', 'template' => null])
@endsection
