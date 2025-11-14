<?php

namespace App\Http\Controllers;

use App\Models\Note;
use Illuminate\Http\Request;

class NoteController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        // گرفتن همه یاداشت ها
        $notes = Note::latest()->get(); 

        return view('notes.index' , compact("notes"));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    // نمایش فرم ایجاد یادداشت
    public function create()
    {
        return view('notes.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    // ذخیره داده ها
    public function store(Request $request)
    {
        // اعتبارسنجی داده ها
        $request->validate([
            'title'=> 'required|max:255',
            'content'=> 'required',
        ]);

        //ذخیره در دیتابیس با Eloquent
        Note::create([
            'title'=> $request->title,
            'content' => $request->input('content'),
        ]);

        //بازگشت به صفحه نمایش لیست یادداشت ها
        return redirect()->route('notes.index')->with('success' , 'یادداشت ذخیره شد');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Note  $note
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        // یادداشت مورد نظر رو بر اساس id پیدا کن
        $note = Note::findOrFail($id);

        // ویو مربوط به نمایش یادداشت رو نمایش بده
        return view('notes.show' ,compact('note'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Note  $note
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        // یادداشت مورد نظر رو پیدا کن
        $note = Note::findOrFail($id);

        // ویو فرم ویرایش رو نشون بده
        return view('notes.edit' , compact('note'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Note  $note
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        // اعتبارسنجی داده‌ها
        $request -> validate([
            'title' => 'required|max:255',
            'content' => 'required',
        ]);

        // یادداشت مورد نظر رو پیدا کن
        $note = Note::findOrFail($id);

        // بروزرسانی فیلدها
        $note->update([
            'title' => $request->title,
            'content' => $request->input('content'),
        ]);

        // برگشت به صفحه لیست با پیام موفقیت
        return redirect()->route('notes.index')->with('success' , 'با موفقیت تغییر یافت');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Note  $note
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
        $note = Note::findOrFail($id);

        $note->delete();

        return redirect()->route('notes.index')->with('success' . 'با موفقیت حذف شد');
    }
}
