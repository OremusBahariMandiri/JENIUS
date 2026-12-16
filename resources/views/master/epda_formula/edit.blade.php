@extends('layouts.app')
@section('title', 'Edit Formula Template')

@section('content')
@include('master.epda_formula._form', ['mode' => 'edit', 'template' => $template])
@endsection
