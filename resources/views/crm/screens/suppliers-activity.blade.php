@extends('layouts.travelcrm')

@section('title', 'Activity Suppliers')

@section('content')
  @include('crm.partials.suppliers-workspace', ['category' => $category ?? 'activity', 'pageTitle' => $pageTitle ?? 'Activity Suppliers'])
@endsection
