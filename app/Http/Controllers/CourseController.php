<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Course;
use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CourseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
   public function index()
{
    if (auth()->user()->hasRole('owner')) {

        $courses = Course::with([
            'teacher.user',
            'category',
            'videos',
            'students'
        ])->latest()->get();

    } else {

        $teacher = Teacher::where('user_id', auth()->id())->first();

        if (!$teacher) {
            $courses = collect();
        } else {
            $courses = Course::with([
                'teacher.user',
                'category',
                'videos',
                'students'
            ])
            ->where('teacher_id', $teacher->id)
            ->latest()
            ->get();
        }
    }

    return view('admin.courses.index', compact('courses'));
}

    /**
     * Show the form for creating a new resource.
     */
    public function create()
{
    $categories = Category::all();

    if (auth()->user()->hasRole('owner')) {
        $teachers = Teacher::with('user')->get();
    } else {
        $teachers = Teacher::where('user_id', auth()->id())
            ->with('user')
            ->get();
    }

    return view('admin.courses.create', compact(
        'categories',
        'teachers'
    ));
}
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        $request->validate([
            'teacher_id' => 'required',
            'category_id' => 'required',
            'name' => 'required|max:255',
            'thumbnail' => 'required|image|mimes:jpg,jpeg,png|max:2048',
            'about' => 'required',
            'difficulty' => 'required'
        ]);

        $thumbnail = $request
            ->file('thumbnail')
            ->store('thumbnails','public');

        Course::create([
            'teacher_id' => $request->teacher_id,
            'category_id' => $request->category_id,
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'thumbnail' => $thumbnail,
            'about' => $request->about,
            'difficulty' => $request->difficulty,
        ]);

        return redirect()
            ->route('admin.courses.index')
            ->with('success','Course berhasil ditambahkan.');
    }

        /**
     * Display the specified resource.
     */
    public function show(Course $course)
    {
        return view('admin.courses.show', compact('course'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Course $course)
    {
        $categories = Category::all();

        if(auth()->user()->hasRole('owner')){
            $teachers = Teacher::with('user')->get();
        }else{
            $teachers = Teacher::where('user_id', auth()->id())
                ->with('user')
                ->get();
        }

        return view('admin.courses.edit', compact(
            'course',
            'categories',
            'teachers'
        ));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Course $course)
    {

        $request->validate([
            'teacher_id'=>'required',
            'category_id'=>'required',
            'name'=>'required|max:255',
            'thumbnail'=>'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'about'=>'required',
            'difficulty'=>'required'
        ]);

        $thumbnail = $course->thumbnail;

        if($request->hasFile('thumbnail')){

            if(Storage::disk('public')->exists($course->thumbnail)){
                Storage::disk('public')->delete($course->thumbnail);
            }

            $thumbnail = $request
                ->file('thumbnail')
                ->store('thumbnails','public');
        }

        $course->update([
            'teacher_id'=>$request->teacher_id,
            'category_id'=>$request->category_id,
            'name'=>$request->name,
            'slug'=>Str::slug($request->name),
            'thumbnail'=>$thumbnail,
            'about'=>$request->about,
            'difficulty'=>$request->difficulty,
        ]);

        return redirect()
            ->route('admin.courses.index')
            ->with('success','Course berhasil diupdate.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Course $course)
    {

        if(Storage::disk('public')->exists($course->thumbnail)){
            Storage::disk('public')->delete($course->thumbnail);
        }

        $course->delete();

        return redirect()
            ->route('admin.courses.index')
            ->with('success','Course berhasil dihapus.');
    }
}