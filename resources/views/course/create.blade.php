<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <title>Create Course</title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <link rel="stylesheet" href="{{ asset('public/css/style.css') }}" />
    
</head>

<body>
    <div class="topHeader">
        <div class="togggle"><i class="fa-solid fa-sliders"></i></div>
        <div class="darkProfile">
            <i class="fa-solid fa-moon"></i>
            <img src="{{ asset('public/image/profic.jpg') }}" alt="" />
        </div>
    </div>

    <section>
        <div class="titleView">
            <h2>Create a Course</h2>
            <button type="button" class="btn btn-primary allCourse">
                <a href="{{ route('courses.show') }}">View All Course</a>
            </button>
        </div>

        <div class="breadcamb"><a href="">< Back To Course Page</a></div>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        {{-- alert for error --}}
        @if($errors->any())
            <div class="alert alert-danger">
                @foreach($errors->all() as $error)
                    {{ $error }}<br>
                @endforeach
            </div>
        @endif

        <form action="{{ route('courses.store') }}" method="POST">
            @csrf
            <div class="courseSection">
                <div class="courseFeature">
                    <div class="courseTitle">
                        <label>Course Title</label>
                        <input type="text" name="title" class="form-control" value="{{ old('title') }}" />
                    </div>
                    <div class="featureVideo">
                        <label>Feature Video</label>
                        <input type="text" name="feature_video" class="form-control" value="{{ old('feature_video') }}" />
                    </div>
                </div>

                <button type="button" id="addModuleBtn" class="btn btn-primary">Add Module +</button>

                <div id="modulesContainer">
                    @php
                        $oldModules = old('modules', [
                            ['title'=>'', 'contents'=>[['title'=>'','video_type'=>'','video_url'=>'','video_length'=>'']]]
                        ]);
                    @endphp

                    @foreach($oldModules as $mIndex => $module)
                        <div class="cardModule module" data-index="{{ $mIndex }}">
                            <div class="module-header">
                                <span>Module {{ $mIndex + 1 }}</span>
                                <div>
                                    <i class="fa-solid fa-chevron-down chevron"></i>
                                </div>
                            </div>
                            <div class="module-body">
                                <label>Module Title</label>
                                <input type="text" name="modules[{{ $mIndex }}][title]" class="form-control" value="{{ $module['title'] }}" />

                                <button type="button" class="btn btn-primary addContentBtn">Add Content +</button>
                                <div class="contents">
                                    @foreach($module['contents'] ?? [] as $cIndex => $content)
                                        <div class="cardContent content" data-content-index="{{ $cIndex }}">
                                            <div class="content-header">
                                                <span>Content</span>
                                                <div>
                                                    <i class="fa-solid fa-chevron-down chevron"></i>
                                                    
                                                </div>
                                            </div>
                                            <div class="content-body">
                                                <label>Content Title</label>
                                                <input type="text" name="modules[{{ $mIndex }}][contents][{{ $cIndex }}][title]" value="{{ $content['title'] }}" class="form-control" />

                                                <label>Video Type</label>
                                                <select name="modules[{{ $mIndex }}][contents][{{ $cIndex }}][video_type]" class="form-control">
                                                    <option value="">Choose...</option>
                                                    <option value="youtube" {{ ($content['video_type'] ?? '') == 'youtube' ? 'selected' : '' }}>Youtube</option>
                                                </select>

                                                <label>Video URL</label>
                                                <input type="text" name="modules[{{ $mIndex }}][contents][{{ $cIndex }}][video_url]" value="{{ $content['video_url'] ?? '' }}" class="form-control" />

                                                <label>Video Length</label>
                                                <input type="text" name="modules[{{ $mIndex }}][contents][{{ $cIndex }}][video_length]" value="{{ $content['video_length'] ?? '' }}" placeholder="HH:MM:SS" class="form-control" />
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div style="margin-top: 20px">
                    <button type="submit" class="btn btn-success">Save</button>
                    <button type="button" class="btn btn-danger">Cancel</button>
                </div>
            </div>
        </form>
    </section>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        let moduleIndex = {{ count($oldModules) }};

        // Add Module
        $("#addModuleBtn").click(function () {
            let moduleHtml = `<div class="cardModule module" data-index="${moduleIndex}">
                <div class="module-header">
                    <span>Module ${moduleIndex+1}</span>
                    <div>
                        <i class="fa-solid fa-chevron-down chevron"></i>
                        <button type="button" class="remove-btn remove-module">x</button>
                    </div>
                </div>
                <div class="module-body">
                    <label>Module Title</label>
                    <input type="text" name="modules[${moduleIndex}][title]" class="form-control">
                    <button type="button" class="btn btn-primary addContentBtn">Add Content +</button>
                    <div class="contents"></div>
                </div>
            </div>`;
            $("#modulesContainer").append(moduleHtml);
            moduleIndex++;
        });

        // Add Content
        $(document).on("click", ".addContentBtn", function () {
            let moduleDiv = $(this).closest(".module");
            let moduleIdx = moduleDiv.data("index");
            let contentIndex = moduleDiv.find(".cardContent").length;

            let contentHtml = `<div class="cardContent content" data-content-index="${contentIndex}">
                <div class="content-header">
                    <span>Content</span>
                    <div>
                        <i class="fa-solid fa-chevron-down chevron"></i>
                        <button type="button" class="remove-btn remove-content">x</button>
                    </div>
                </div>
                <div class="content-body">
                    <label>Content Title</label>
                    <input type="text" name="modules[${moduleIdx}][contents][${contentIndex}][title]" class="form-control" />
                    <label>Video Type</label>
                    <select name="modules[${moduleIdx}][contents][${contentIndex}][video_type]" class="form-control">
                        <option value="">Choose...</option>
                        <option value="youtube">Youtube</option>
                    </select>
                    <label>Video URL</label>
                    <input type="text" name="modules[${moduleIdx}][contents][${contentIndex}][video_url]" class="form-control" />
                    <label>Video Length</label>
                    <input type="text" name="modules[${moduleIdx}][contents][${contentIndex}][video_length]" placeholder="HH:MM:SS" class="form-control" />
                </div>
            </div>`;
            $(this).siblings(".contents").append(contentHtml);
        });

        // Remove module/content
        $(document).on("click", ".remove-module", function() { $(this).closest(".module").remove(); });
        $(document).on("click", ".remove-content", function() { $(this).closest(".content").remove(); });

        // Toggle module/content
        $(document).on("click", ".module-header, .content-header", function(e){
            if($(e.target).hasClass('remove-btn')) return;
            let body = $(this).next();
            let chev = $(this).find(".chevron");
            body.slideToggle(200, ()=>chev.toggleClass("fa-chevron-down fa-chevron-up"));
        });
    </script>
</body>
</html>
