<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>All Courses</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <link rel="stylesheet" href="{{ asset('public/css/style.css') }}" />
</head>

<body>
  <section>
   <h1>All Courses</h1>

    <div class="palateCourse">
        @foreach ($courses as $course)
            <div class="palateSection">
                <div class="course-title">{{ $course->title }}</div>
                <div class="feature-video">Feature : {{ $course->feature_video }}</div>

                @foreach ($course->modules as $module)
                    <div class="module-card">
                        <div class="module-title">Module: {{ $module->title }}</div>

                        @foreach ($module->contents as $content)
                            <div class="content-card">
                                <div class="content-title">{{ $content->title }}</div>
                                <div class="content-info">
                                    Video Type: {{ $content->video_type }}<br>
                                    Video URL: <a href="{{ $content->video_url }}" target="_blank">{{ $content->video_url }}</a><br>
                                    Video Length: {{ $content->video_length }}
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endforeach
            </div>
        @endforeach
    </div>
</section>
</body>

</html>
