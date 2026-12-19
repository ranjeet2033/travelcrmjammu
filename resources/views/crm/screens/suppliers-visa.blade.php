@extends('layouts.travelcrm')

@section('title', 'Visa Suppliers')

@section('content')
  @include('crm.partials.suppliers-workspace', ['category' => $category ?? 'visa', 'pageTitle' => $pageTitle ?? 'Visa Suppliers'])
@endsection
