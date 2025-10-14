@extends('layout')

@section('title', 'لیست یادداشت‌ها')

@section('content')
<h1>لیست یادداشت‌ها</h1>

<a href="{{ route('notes.create') }}" class="btn btn-success mb-2">ایجاد یادداشت جدید</a>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>عنوان</th>
            <th>عملیات</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($notes as $note)
            <tr>
                <td>{{ $note->title }}</td>
                <td>
                    <a href="{{ route('notes.show', $note->id) }}" class="btn btn-info btn-sm">نمایش</a>
                    <a href="{{ route('notes.edit', $note->id) }}" class="btn btn-primary btn-sm">ویرایش</a>
                    <form action="{{ route('notes.destroy', $note->id) }}" method="POST" style="display:inline-block;">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm" onclick="return confirm('آیا مطمئن هستید؟')">حذف</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>
@endsection
