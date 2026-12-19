@extends('layouts.travelcrm')

@section('title', 'Latest Release Notes')

@push('styles')
    <link rel="stylesheet" href="{{ asset('travelcrm/assets/screens.css') }}">
@endpush

@section('content')
    <div class="replica">
        <main class="ui-0">
            <div class="ui-55">
                <div class="ui-510">
                    <div class="ui-511">
                        <h3 class="ui-3">What's New
                        </h3>
                        <p class="ui-138">Here are the release notes from latest update.
                        </p>
                    </div>
                </div>
                <div class="ui-512">
                    <div class="ui-358">
                        <div class="ui-483">
                            <div class="ui-0">
                                <div class="ui-64"><a class="ui-513" href="#preview" role="button">
                                    <svg class="ui-33" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path class="ui-34" d="M5 13l4 4L19 7">
                                        </path>
                                    </svg> Mark as Read</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
@endsection
