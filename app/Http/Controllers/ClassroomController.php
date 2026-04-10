<?php

namespace App\Http\Controllers;

use App\Models\Classroom;
use Illuminate\Http\Request;

class ClassroomController extends Controller
{
    public function index()
    {
        $classrooms = Classroom::paginate(10);
        return view('classrooms.index', compact('classrooms'));
    }

    public function create()
    {
        return view('classrooms.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:255|unique:classrooms',
            'description' => 'nullable|string',
            'status' => 'boolean',
        ]);

        Classroom::create($validated);

        return redirect()->route('classrooms.index')->with('success', 'Lớp học đã được tạo thành công!');
    }

    public function show(Classroom $classroom)
    {
        return view('classrooms.show', compact('classroom'));
    }

    public function edit(Classroom $classroom)
    {
        return view('classrooms.edit', compact('classroom'));
    }

    public function update(Request $request, Classroom $classroom)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:255|unique:classrooms,code,' . $classroom->id,
            'description' => 'nullable|string',
            'status' => 'boolean',
        ]);

        $classroom->update($validated);

        return redirect()->route('classrooms.index')->with('success', 'Thông tin lớp học đã được cập nhật!');
    }

    public function destroy(Classroom $classroom)
    {
        $classroom->delete();
        return redirect()->route('classrooms.index')->with('success', 'Lớp học đã được xóa!');
    }
}
