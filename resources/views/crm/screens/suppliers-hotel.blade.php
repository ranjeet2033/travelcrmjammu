@extends('layouts.travelcrm')

@section('title', 'Hotel Suppliers')

@section('content')
  @include('crm.partials.suppliers-workspace', ['category' => $category ?? 'hotel', 'pageTitle' => $pageTitle ?? 'Hotel Suppliers'])
@endsection
