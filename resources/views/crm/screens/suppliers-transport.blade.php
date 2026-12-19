@extends('layouts.travelcrm')

@section('title', 'Transport Suppliers')

@section('content')
  @include('crm.partials.suppliers-workspace', ['category' => $category ?? 'transport', 'pageTitle' => $pageTitle ?? 'Transport Suppliers'])
@endsection
