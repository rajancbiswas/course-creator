<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Course;
use App\Models\Module;
use App\Models\Content;

class CourseController extends Controller
{

    public function show() {
    $courses = Course::with('modules.contents')->get();
    return view('course.show', compact('courses'));
}

    public function create() { 
        return view('course.create'); 
    }

   public function store(Request $request)
{
    // validation
    $validated = $request->validate([
        'title' => 'required|string|max:255',
        'feature_video' => 'required|string|max:255',

        'modules' => 'required|array|min:1',
        'modules.*.title' => 'required|string|max:255',

        'modules.*.contents' => 'nullable|array',
        'modules.*.contents.*.title' => 'required|string|max:255',
        'modules.*.contents.*.video_type' => 'required|string|max:50',
        'modules.*.contents.*.video_url' => 'required|url|max:255',
        'modules.*.contents.*.video_length' => 'required|regex:/^\d{2}:\d{2}:\d{2}$/',
    ], [
        'title.required' => 'Course Title is required',
        'feature_video.required' => 'Feature Video is required',
        'modules.*.title.required' => 'Module Title is required',
        'modules.*.contents.*.title.required' => 'Content Title is required',
        'modules.*.contents.*.video_type.required' => 'Video Type is required',
        'modules.*.contents.*.video_url.required' => 'Video URL is required',
        'modules.*.contents.*.video_url.url' => 'Video URL must be valid',
        'modules.*.contents.*.video_length.required' => 'Video Length is required',
        'modules.*.contents.*.video_length.regex' => 'Video Length format must be HH:MM:SS',
    ]);

    try {
        $course = Course::create([
            'title' => $validated['title'],
            'feature_video' => $validated['feature_video'],
        ]);

        foreach ($validated['modules'] as $mod) {
            $module = Module::create([
                'course_id' => $course->id,
                'title' => $mod['title'],
            ]);

            if (!empty($mod['contents'])) {
                foreach ($mod['contents'] as $cont) {
                    Content::create([
                        'module_id' => $module->id,
                        'title' => $cont['title'],
                        'video_type' => $cont['video_type'],
                        'video_url' => $cont['video_url'],
                        'video_length' => $cont['video_length'],
                    ]);
                }
            }
        }

        return redirect()->back()->with('success', 'Course created successfully!');

    } catch (\Exception $e) {
        
        return redirect()->back()
            ->with('error', 'Failed to create course. Please check all fields.')
            ->withInput(); 
    }
}

}
