@extends('layouts.app')

@section('content')

@include('sections.hero')
@include('sections.about')
@include('sections.resume')   {{-- هنا مباشرة --}}
@include('sections.skills')
@include('sections.projects')
@include('sections.contact')

@endsection
