@extends('layout')

@section('title' , $note->title)

@section('content')

  <h1>{{ $note->title }}</h1>

  <hr>

  <p>{{ $note->content }}</p>

  {{-- <hr> --}}

  <a href="{{ route('notes.index')}}">بازگشت به لیست یادداشت ها</a>

@endsection