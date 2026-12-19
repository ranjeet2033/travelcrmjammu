@extends('layouts.travelcrm')

@section('title', 'Tour Package Suppliers')

@section('content')
  @include('crm.partials.suppliers-workspace', ['category' => $category ?? 'tour_package', 'pageTitle' => $pageTitle ?? 'Tour Package Suppliers'])
@endsection
