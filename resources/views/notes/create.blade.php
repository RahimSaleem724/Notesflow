@extends('layouts.app')

@section('title', 'Create Note')
@section('page_title', 'Create Note')

@section('content')
    <x-note-form
        :action="route('notes.store')"
        method="POST"
        :categories="$categories"
        :tags="$tags"
        :colors="$colors"
        submitLabel="Create Note"
    />
@endsection
