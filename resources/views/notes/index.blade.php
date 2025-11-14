@extends('layout')

@section('title', 'لیست یادداشت‌ها')

@section('content')
    <h1>لیست یادداشت‌ها</h1>

    @if(Auth::check())
        <p>وضعیت: 
            @if(Auth::user()->is_admin)
                <span style="color: green;">ادمین</span>
            @else
                <span style="color: red;">کاربر معمولی</span>
            @endif
        </p>
    @endif

    @if (Auth::check() && Auth::user()->is_admin)
        <a href="{{ route('notes.create') }}" class="btn btn-success mb-2">ایجاد یادداشت جدید</a>
    @endif
        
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
                        @if (Auth::check() && Auth::user()->is_admin)
                            <a href="{{ route('notes.edit', $note->id) }}" class="btn btn-primary btn-sm">ویرایش</a>
                            <form action="{{ route('notes.destroy', $note->id) }}" method="POST" style="display:inline-block;">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm" onclick="return confirm('آیا مطمئن هستید؟')">حذف</button>
                            </form>
                        @endif   
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection
