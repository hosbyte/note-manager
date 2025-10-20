@extends('layout')

@section('title' , 'ایجاد یادداشت')

@section('content')

  <h1>ایجاد یادداشت جدید</h1>

  <form action="{{route('notes.store')}}" method="POST">
    @csrf
    <label for="title">عنوان:</label>
    <input type="text" id="title" name="title" required>

    <label for="content">محتوا:</label>
    <textarea id="content" name="content" required></textarea>

    <button type="submit">ذخیره</button>
  </form>
  <br>

  <a href="{{route('notes.index')}}">بازگشت به لیست یادداشت ها</a>

@endsection