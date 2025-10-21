@extends('layout')

@section('title' , 'ویرایش')

@section('content')
  <h1>ویرایش یادداشت</h1>

  <form action="{{route('notes.update' , $note->id)}}" method="POST">
    @csrf
    {{-- لاراول برای شناسایی متد PUT نیاز به این داره --}}
    @method('PUT')

    <label for="title">عنوان</label>
    <input type="text" id="title" name="title" value="{{old('title' , $note->title)}}" required>

    <label for="content">عنوان</label>
    <textarea id="content" name="content" required>{{old('content' , $note->content)}}</textarea>

    <button type="submit">ذخیره تغییرات</button>
  </form>

  <br>

  <a href="{{route('notes.index')}}">بازگشت به لیست یادداشت ها</a>
@endsection